<?php

namespace App\Services\Production;

use App\Enums\Production\CostSheetGroup;
use App\Models\Production\ProductAssemblyBatch;
use App\Models\Production\ProductionExpenseCategory;

final class AssemblyCostSheetService
{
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
                'unit' => $expense->allocation_basis === 'PER_UNIT' ? $outputUnit : 'Batch',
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

    private function addRow(array &$sections, CostSheetGroup $group, array $row): void
    {
        $sections[$group->value]['rows'][] = $row;
        $sections[$group->value]['total'] = bcadd($sections[$group->value]['total'], $row['amount'], 4);
    }
}
