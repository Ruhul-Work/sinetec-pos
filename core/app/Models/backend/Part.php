<?php

namespace App\Models\backend;

use App\Models\Inventory\PartStockBalance;
use App\Models\Inventory\PartStockMovement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Part extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'part_code',
        'barcode',
        'name',
        'part_category_id',
        'color_id',
        'base_unit_id',
        'brand_id',
        'procurement_mode',
        'specification',
        'description',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PartCategory::class, 'part_category_id');
    }

    public function baseUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(PartStockMovement::class);
    }

    public function stockBalances(): HasMany
    {
        return $this->hasMany(PartStockBalance::class);
    }
}
