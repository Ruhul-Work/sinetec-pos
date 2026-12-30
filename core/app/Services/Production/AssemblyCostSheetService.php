<?php

namespace App\Services\Production;

use App\Enums\Production\CostSheetGroup;
use App\Models\Production\ProductAssemblyBatch;
use App\Models\Production\ProductionExpenseCategory;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class AssemblyCostSheetService
{
    public function __construct(private readonly ProductAssemblyService $assemblies) {}

    public function build(ProductAssemblyBatch $batch): array
    {
        $batch->loadMissing([
            'bom.finishedProduct.baseUnit', 'consumptions.part.baseUnit', 'consumptions.rawMaterial.baseUnit', 'expenses.category',
        ]);

        $sections = [];
        foreach (CostSheetGroup::cases() as $group) {
            $sections[$group->value] = ['label' => $group->label(), 'rows' => [], 'total' => '0.0000'];
        }

        $categoryIds = $batch->consumptions->flatMap(
            fn ($line) => collect($line->inherited_cost_breakdown['rows'] ?? [])->pluck('category_id')->filter(),
        )->unique();
        $categories = ProductionExpenseCategory::query()->whereKey($categoryIds->all())->get()->keyBy('id');

        foreach ($batch->consumptions as $line) {
            $component = $line->component();
            $unit = $component?->baseUnit?->code;
            $breakdown = $line->inherited_cost_breakdown;
            if (empty($breakdown['rows'])) {
                $this->addRow($sections, CostSheetGroup::DirectMaterial, [
                    'label' => $component?->name ?? 'Component',
                    'source' => $line->part_id === null ? 'Assembly material' : 'Part stock cost',
                    'unit' => $unit,
                    'rate' => $line->unit_cost,
                    'quantity' => $line->base_quantity,
                    'amount' => $line->total_cost,
                ]);

                continue;
            }

            foreach ($breakdown['rows'] as $row) {
                $category = $categories->get($row['category_id'] ?? 0);
                $group = $row['kind'] === 'MATERIAL' ? CostSheetGroup::DirectMaterial : (
                    CostSheetGroup::tryFrom($row['group'] ?? '')
                    ?? $category?->costSheetGroup()
                    ?? CostSheetGroup::defaultForExpense(null, $row['label'])
                );
                $this->addRow($sections, $group, [
                    'label' => $row['label'],
                    'note' => $row['note'] ?? null,
                    'source' => ($component?->name ?? 'Part').' · '.$breakdown['part_batch_no'],
                    'unit' => $unit,
                    'rate' => $row['unit_rate'],
                    'quantity' => $line->base_quantity,
                    'amount' => $row['amount'],
                ]);
            }
        }

        $product = $batch->bom?->finishedProduct;
        $outputUnit = $product?->baseUnit?->code;
        foreach ($batch->expenses as $expense) {
            $group = CostSheetGroup::tryFrom($expense->cost_sheet_group ?? '')
                ?? $expense->category?->costSheetGroup()
                ?? CostSheetGroup::OtherProduction;
            $this->addRow($sections, $group, [
                'label' => $expense->category_name ?? $expense->category?->name ?? 'Assembly cost',
                'note' => $expense->note,
                'source' => 'Final Assembly',
                'unit' => $expense->allocation_basis === 'PER_UNIT' ? $outputUnit : 'Entry',
                'rate' => $expense->unit_rate,
                'quantity' => $expense->cost_quantity,
                'amount' => $expense->amount,
            ]);
        }

        $total = '0.0000';
        foreach ($sections as $section) {
            $total = bcadd($total, $section['total'], 4);
        }
        $goodQuantity = (string) $batch->good_quantity;
        $prices = $batch->cost_sheet_prices ?? ['mrp' => $product?->retail_price, 'dp' => $product?->wholesale_price];
        $hasOutput = bccomp($goodQuantity, '0', 6) > 0;
        $mrpTotal = $hasOutput && $prices['mrp'] !== null ? bcmul($prices['mrp'], $goodQuantity, 4) : null;
        $dpTotal = $hasOutput && $prices['dp'] !== null ? bcmul($prices['dp'], $goodQuantity, 4) : null;
        $gain = $dpTotal !== null ? bcsub($dpTotal, $total, 4) : null;

        return [
            'sections' => $sections,
            'production_total' => bcsub($total, $sections[CostSheetGroup::NonProductionOverhead->value]['total'], 4),
            'stock_cost' => $this->assemblies->costPreview($batch)['stock_cost'],
            'total' => $total,
            'output_unit' => $outputUnit,
            'cost_per_unit' => $hasOutput ? bcdiv($total, $goodQuantity, 8) : null,
            'prices' => $prices,
            'uses_current_prices' => $batch->cost_sheet_prices === null,
            'mrp_total' => $mrpTotal,
            'dp_total' => $dpTotal,
            'net_gain' => $gain,
            'net_gain_percent' => $gain !== null && bccomp($dpTotal, '0', 4) > 0 ? bcdiv(bcmul($gain, '100', 4), $dpTotal, 6) : null,
        ];
    }

    public function downloadCsv(ProductAssemblyBatch $batch): StreamedResponse
    {
        $sheet = $this->build($batch);
        $product = $batch->bom?->finishedProduct;
        $filename = 'cost-pricing-'.preg_replace('/[^a-zA-Z0-9_-]/', '-', $batch->batch_no).'.csv';

        return response()->streamDownload(function () use ($batch, $sheet, $product): void {
            $output = fopen('php://output', 'wb');
            fwrite($output, "\xEF\xBB\xBF");
            $write = static fn (array $row) => fputcsv($output, $row, ',', '"', '');

            $write(['Cost & Pricing Sheet', 'BDT']);
            $write(['Production Ref.', $this->csvText($batch->batch_no)]);
            $write(['Product', $this->csvText($product?->name)]);
            $write(['Product SKU', $this->csvText($product?->product_code)]);
            $write(['Recipe Version', $this->csvText($batch->bom?->version)]);
            $write(['Branch', $this->csvText($batch->branch?->name)]);
            $write(['Assembly Date', $batch->assembly_date->toDateString()]);
            $write(['Good Output', $batch->good_quantity, $this->csvText($sheet['output_unit'])]);
            $write([]);
            $write(['Section', 'Item or Cost', 'Source', 'Note', 'Unit', 'Unit Cost', 'Quantity', 'Amount']);

            foreach ($sheet['sections'] as $section) {
                foreach ($section['rows'] as $row) {
                    $write([
                        $section['label'],
                        $this->csvText($row['label']),
                        $this->csvText($row['source']),
                        $this->csvText($row['note'] ?? null),
                        $this->csvText($row['unit']),
                        $row['rate'],
                        $row['quantity'],
                        $row['amount'],
                    ]);
                }
                $write([$section['label'], 'Section Total', '', '', '', '', '', $section['total']]);
            }

            $write([]);
            $write(['Totals and Pricing']);
            $write(['Production Cost Subtotal', $sheet['production_total']]);
            $write(['Stock Cost at Completion', $sheet['stock_cost']]);
            $write(['Grand Total Cost', $sheet['total']]);
            $write(['Cost per Good Output Unit', $sheet['cost_per_unit']]);
            $write(['MRP per Unit', $sheet['prices']['mrp']]);
            $write(['MRP for Good Output', $sheet['mrp_total']]);
            $write(['DP per Unit', $sheet['prices']['dp']]);
            $write(['DP for Good Output', $sheet['dp_total']]);
            $write(['Estimated Gain at DP', $sheet['net_gain']]);
            $write(['Estimated Gain Margin (%)', $sheet['net_gain_percent']]);
            if ($sheet['uses_current_prices']) {
                $write(['Pricing Source', 'Current product prices']);
            }
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function csvText(?string $value): string
    {
        $text = $value ?? '';

        return preg_match('/^[\x00-\x20]*[=+@-]|^[\t\r\n]/', $text) ? "'".$text : $text;
    }

    private function addRow(array &$sections, CostSheetGroup $group, array $row): void
    {
        $sections[$group->value]['rows'][] = $row;
        $sections[$group->value]['total'] = bcadd($sections[$group->value]['total'], $row['amount'], 4);
    }
}
