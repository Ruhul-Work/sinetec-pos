<?php

namespace App\Models\Production;

use App\Models\backend\Account;
use App\Models\Finance\ExpenseItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PartProductionExpense extends Model
{
    protected $fillable = [
        'part_production_batch_id',
        'production_expense_category_id',
        'account_id',
        'amount',
        'allocation_basis',
        'unit_rate',
        'cost_quantity',
        'category_name',
        'cost_sheet_group',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:4',
            'unit_rate' => 'decimal:6',
            'cost_quantity' => 'decimal:6',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(PartProductionBatch::class, 'part_production_batch_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductionExpenseCategory::class, 'production_expense_category_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function settlementItems(): HasMany
    {
        // Historical compatibility only. Recorded production costs are now report-only.
        return $this->hasMany(ExpenseItem::class, 'part_production_expense_id');
    }
}
