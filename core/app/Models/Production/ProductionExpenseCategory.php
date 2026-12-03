<?php

namespace App\Models\Production;

use App\Enums\Production\CostSheetGroup;
use App\Models\backend\Account;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionExpenseCategory extends Model
{
    protected $fillable = [
        'code',
        'name',
        'expense_account_id',
        'cost_sheet_group',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'cost_sheet_group' => CostSheetGroup::class,
        ];
    }

    public function costSheetGroup(): CostSheetGroup
    {
        return $this->cost_sheet_group ?? CostSheetGroup::defaultForExpense($this->code, $this->name);
    }

    public function expenseAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'expense_account_id');
    }

    public function partProductionExpenses(): HasMany
    {
        return $this->hasMany(PartProductionExpense::class);
    }
}
