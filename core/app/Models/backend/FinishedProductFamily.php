<?php

namespace App\Models\backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinishedProductFamily extends Model
{
    protected $fillable = ['name', 'name_key'];

    public function products(): HasMany
    {
        return $this->hasMany(FinishedProduct::class, 'finished_product_family_id');
    }
}
