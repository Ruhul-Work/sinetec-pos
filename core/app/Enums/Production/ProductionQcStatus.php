<?php

namespace App\Enums\Production;

enum ProductionQcStatus: string
{
    case Pending = 'PENDING';
    case Passed = 'PASSED';
    case Partial = 'PARTIAL';
    case Failed = 'FAILED';

    public static function fromQuantities(string $good, string $rejected): self
    {
        $hasGood = bccomp($good, '0', 6) > 0;
        $hasRejected = bccomp($rejected, '0', 6) > 0;

        return match (true) {
            $hasGood && $hasRejected => self::Partial,
            $hasGood => self::Passed,
            $hasRejected => self::Failed,
            default => self::Pending,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Passed => 'Passed',
            self::Partial => 'Partial Pass',
            self::Failed => 'Failed',
        };
    }
}
