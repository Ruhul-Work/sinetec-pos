<?php

namespace App\Services\Production;

use App\Models\backend\Part;
use App\Models\backend\RawMaterial;
use App\Models\backend\Unit;
use App\Models\Production\PartBom;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PartBomService
{
    public function __construct(private readonly PartProductionService $production) {}

    public function createDraft(array $header, array $lines, ?int $userId): PartBom
    {
        return DB::transaction(function () use ($header, $lines, $userId): PartBom {
            $part = $this->produciblePart((int) $header['part_id']);
            $normalizedLines = $this->normalizeLines($lines);

            $bom = PartBom::query()->create([
                'part_id' => $part->id,
                'version' => $header['version'],
                'output_quantity' => $this->quantity($header['output_quantity'], 'Output quantity'),
                'labour_unit_rate' => $header['labour_unit_rate'] ?? null,
                'electricity_unit_rate' => $header['electricity_unit_rate'] ?? null,
                'status' => 'DRAFT',
                'effective_from' => $header['effective_from'] ?: null,
                'effective_to' => $header['effective_to'] ?: null,
                'created_by' => $userId,
            ]);

            $this->insertLines($bom, $normalizedLines);

            return $this->load($bom);
        });
    }

    public function updateDraft(PartBom $bom, array $header, array $lines): PartBom
    {
        return DB::transaction(function () use ($bom, $header, $lines): PartBom {
            $bom = $this->lock($bom);
            $this->assertDraft($bom);
            $part = $this->produciblePart((int) $header['part_id']);
            $normalizedLines = $this->normalizeLines($lines);

            $bom->update([
                'part_id' => $part->id,
                'version' => $header['version'],
                'output_quantity' => $this->quantity($header['output_quantity'], 'Output quantity'),
                'effective_from' => $header['effective_from'] ?: null,
                'effective_to' => $header['effective_to'] ?: null,
            ] + array_intersect_key($header, array_flip(['labour_unit_rate', 'electricity_unit_rate'])));

            $bom->items()->delete();
            $this->insertLines($bom, $normalizedLines);

            return $this->load($bom);
        });
    }

    public function activate(PartBom $bom): PartBom
    {
        return DB::transaction(function () use ($bom): PartBom {
            $bom = $this->lock($bom);
            $this->produciblePart($bom->part_id);

            if ($bom->isExpired()) {
                throw ValidationException::withMessages([
                    'effective_to' => 'This BOM has expired. Extend its validity before activating it.',
                ]);
            }

            if ($bom->items()->doesntExist()) {
                throw ValidationException::withMessages([
                    'lines' => 'Add at least one raw material before activating this BOM.',
                ]);
            }

            PartBom::query()
                ->where('part_id', $bom->part_id)
                ->where('id', '!=', $bom->id)
                ->where('status', 'ACTIVE')
                ->update(['status' => 'INACTIVE', 'updated_at' => now()]);

            $bom->update(['status' => 'ACTIVE']);

            return $this->load($bom);
        });
    }

    public function deactivate(PartBom $bom): PartBom
    {
        return DB::transaction(function () use ($bom): PartBom {
            $bom = $this->lock($bom);

            if ($bom->status !== 'ACTIVE') {
                throw ValidationException::withMessages([
                    'status' => 'Only an active BOM can be deactivated.',
                ]);
            }

            $bom->update(['status' => 'INACTIVE']);

            return $this->load($bom);
        });
    }

    public function extendValidity(
        PartBom $bom,
        ?string $effectiveTo,
        ?int $userId,
    ): PartBom {
        return DB::transaction(function () use ($bom, $effectiveTo, $userId): PartBom {
            $bom = $this->lock($bom);

            if ($bom->status === 'DRAFT') {
                throw ValidationException::withMessages([
                    'status' => 'Edit the Draft BOM directly instead of extending its validity.',
                ]);
            }

            if ($bom->effective_to === null) {
                throw ValidationException::withMessages([
                    'effective_to' => 'This BOM already has no expiry date.',
                ]);
            }

            $newEffectiveTo = $effectiveTo
                ? CarbonImmutable::parse($effectiveTo)->startOfDay()
                : null;

            if ($newEffectiveTo !== null && $newEffectiveTo->isBefore(today())) {
                throw ValidationException::withMessages([
                    'effective_to' => 'The new validity date cannot be in the past.',
                ]);
            }

            if (
                $newEffectiveTo !== null
                && ! $newEffectiveTo->isAfter($bom->effective_to)
            ) {
                throw ValidationException::withMessages([
                    'effective_to' => 'Choose a date after the current expiry date, or leave it blank for no expiry.',
                ]);
            }

            $bom->update([
                'effective_to' => $newEffectiveTo?->toDateString(),
                'validity_updated_by' => $userId,
                'validity_updated_at' => now(),
            ]);

            return $this->load($bom);
        });
    }

    public function deleteDraft(PartBom $bom): void
    {
        DB::transaction(function () use ($bom): void {
            $bom = $this->lock($bom);
            $this->assertDraft($bom);
            $bom->delete();
        });
    }

    public function materialUnits(RawMaterial $rawMaterial): array
    {
        abort_unless($rawMaterial->is_active, 404);

        $baseUnit = Unit::query()
            ->whereKey($rawMaterial->base_unit_id)
            ->where('is_active', true)
            ->firstOrFail(['id', 'name', 'code', 'precision']);

        $alternativeUnits = DB::table('raw_material_units as mapping')
            ->join('units as unit', 'unit.id', '=', 'mapping.unit_id')
            ->where('mapping.raw_material_id', $rawMaterial->id)
            ->whereIn('mapping.usage_type', ['PRODUCTION', 'ALL'])
            ->where('unit.is_active', true)
            ->whereNull('unit.deleted_at')
            ->orderBy('unit.name')
            ->get([
                'unit.id',
                'unit.name',
                'unit.code',
                'unit.precision',
                'mapping.conversion_to_base',
            ]);

        $units = collect([[
            'id' => $baseUnit->id,
            'text' => "{$baseUnit->name} ({$baseUnit->code}) — Base unit",
            'factor' => '1',
            'precision' => $baseUnit->precision,
            'is_base' => true,
        ]]);

        foreach ($alternativeUnits as $unit) {
            $units->push([
                'id' => $unit->id,
                'text' => "{$unit->name} ({$unit->code})",
                'factor' => (string) $unit->conversion_to_base,
                'precision' => $unit->precision,
                'is_base' => false,
            ]);
        }

        return [
            'material' => [
                'id' => $rawMaterial->id,
                'name' => $rawMaterial->name,
                'code' => $rawMaterial->material_code,
                'base_unit' => "{$baseUnit->name} ({$baseUnit->code})",
            ],
            'units' => $units,
        ];
    }

    public function estimateRecipeCost(array $recipe, int $warehouseId): ?array
    {
        $output = $this->quantity($recipe['output_quantity'], 'Output quantity');
        $materialTotal = '0';
        foreach ($this->normalizeLines($recipe['lines']) as $line) {
            $rate = $this->production->warehouseMaterialRate(
                $line['raw_material_id'], $warehouseId, today()->toDateString(),
            );
            if ($rate === null) {
                return null;
            }
            $wastage = bcadd('1', bcdiv((string) $line['wastage_percent'], '100', 10), 10);
            $quantity = bcmul($line['base_quantity'], $wastage, 10);
            $materialTotal = bcadd($materialTotal, bcmul($quantity, $rate, 10), 10);
        }

        $otherUnitCost = bcadd((string) ($recipe['labour_unit_rate'] ?? 0), (string) ($recipe['electricity_unit_rate'] ?? 0), 6);
        $materialUnitCost = bcdiv($materialTotal, $output, 10);
        $recipeTotal = bcadd($materialTotal, bcmul($otherUnitCost, $output, 10), 10);

        return [
            'output_quantity' => $output,
            'material_unit_cost' => bcadd($materialUnitCost, '0.0000005', 6),
            'estimated_unit_cost' => bcadd(bcadd($materialUnitCost, $otherUnitCost, 10), '0.00005', 4),
            'estimated_recipe_total' => bcadd($recipeTotal, '0.00005', 4),
        ];
    }

    private function normalizeLines(array $lines): array
    {
        if ($lines === []) {
            throw ValidationException::withMessages([
                'lines' => 'Add at least one raw material line.',
            ]);
        }

        $normalized = [];
        $materialIds = [];

        foreach ($lines as $index => $line) {
            $materialId = (int) ($line['raw_material_id'] ?? 0);

            if ($materialId <= 0 || in_array($materialId, $materialIds, true)) {
                throw ValidationException::withMessages([
                    "lines.$index.raw_material_id" => 'Each raw material may be used once in a BOM.',
                ]);
            }

            $material = RawMaterial::query()
                ->whereKey($materialId)
                ->whereNull('deleted_at')
                ->where('is_active', true)
                ->first();

            if (! $material) {
                throw ValidationException::withMessages([
                    "lines.$index.raw_material_id" => 'Select an active raw material.',
                ]);
            }

            $unitId = (int) ($line['unit_id'] ?? 0);
            $factor = $this->productionUnitFactor($material, $unitId, $index);
            $requiredQuantity = $this->quantity($line['required_quantity'] ?? null, 'Required quantity');
            $wastagePercent = $this->percentage($line['wastage_percent'] ?? 0, 'Wastage percentage');

            $normalized[] = [
                'raw_material_id' => $material->id,
                'unit_id' => $unitId,
                'required_quantity' => $requiredQuantity,
                'base_quantity' => $this->multiply($requiredQuantity, $factor),
                'wastage_percent' => $wastagePercent,
            ];
            $materialIds[] = $materialId;
        }

        return $normalized;
    }

    private function productionUnitFactor(RawMaterial $material, int $unitId, int $index): string
    {
        if ($unitId === $material->base_unit_id) {
            return '1';
        }

        $mapping = DB::table('raw_material_units')
            ->where('raw_material_id', $material->id)
            ->where('unit_id', $unitId)
            ->whereIn('usage_type', ['PRODUCTION', 'ALL'])
            ->first(['conversion_to_base']);

        if (! $mapping) {
            throw ValidationException::withMessages([
                "lines.$index.unit_id" => 'Select the base unit or a raw-material unit enabled for production.',
            ]);
        }

        return (string) $mapping->conversion_to_base;
    }

    private function insertLines(PartBom $bom, array $lines): void
    {
        $now = now();

        $bom->items()->createMany(array_map(
            fn (array $line): array => $line + ['created_at' => $now, 'updated_at' => $now],
            $lines
        ));
    }

    private function produciblePart(int $partId): Part
    {
        $part = Part::query()
            ->whereKey($partId)
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->whereIn('procurement_mode', ['MAKE', 'BOTH'])
            ->first();

        if (! $part) {
            throw ValidationException::withMessages([
                'part_id' => 'Select an active Part with Make or Both procurement mode.',
            ]);
        }

        return $part;
    }

    private function assertDraft(PartBom $bom): void
    {
        if ($bom->status !== 'DRAFT') {
            throw ValidationException::withMessages([
                'status' => 'Only a Draft BOM can be edited or deleted. Create a new version for an active or inactive BOM.',
            ]);
        }
    }

    private function lock(PartBom $bom): PartBom
    {
        return PartBom::query()->lockForUpdate()->findOrFail($bom->id);
    }

    private function load(PartBom $bom): PartBom
    {
        return $bom->fresh(['part.baseUnit', 'items.rawMaterial.baseUnit', 'items.unit']);
    }

    private function quantity(mixed $value, string $field): string
    {
        if (! is_numeric($value) || (float) $value <= 0) {
            throw ValidationException::withMessages([$field => "$field must be greater than zero."]);
        }

        return number_format(round((float) $value, 6), 6, '.', '');
    }

    private function percentage(mixed $value, string $field): string
    {
        if (! is_numeric($value) || (float) $value < 0 || (float) $value > 100) {
            throw ValidationException::withMessages([$field => "$field must be between 0 and 100."]);
        }

        return number_format(round((float) $value, 4), 4, '.', '');
    }

    private function multiply(string $left, string $right): string
    {
        return number_format(round((float) $left * (float) $right, 6), 6, '.', '');
    }
}
