<?php

namespace App\Enums\Production;

enum CostSheetGroup: string
{
    case DirectMaterial = 'DIRECT_MATERIAL';
    case DirectLabour = 'DIRECT_LABOUR';
    case VariableOverhead = 'VARIABLE_OVERHEAD';
    case FixedOverhead = 'FIXED_OVERHEAD';
    case NonProductionOverhead = 'NON_PRODUCTION_OVERHEAD';
    case OtherProduction = 'OTHER_PRODUCTION';

    public function label(): string
    {
        return match ($this) {
            self::DirectMaterial => 'Direct Material Cost',
            self::DirectLabour => 'Direct Labour Cost',
            self::VariableOverhead => 'Variable Production Overhead',
            self::FixedOverhead => 'Fixed Production Overhead',
            self::NonProductionOverhead => 'Non-Production Overhead',
            self::OtherProduction => 'Unclassified Production Costs',
        };
    }

    public static function defaultForExpense(?string $code, ?string $name): self
    {
        if ($code === 'DIRECT_LABOUR' || in_array(strtolower((string) $name), ['direct labour', 'labour cost', 'labor cost'], true)) {
            return self::DirectLabour;
        }

        return match ($code) {
            'PRODUCTION_POWER', 'PACKING_HANDLING', 'PRODUCTION_TRANSPORT' => self::VariableOverhead,
            default => self::OtherProduction,
        };
    }
}
