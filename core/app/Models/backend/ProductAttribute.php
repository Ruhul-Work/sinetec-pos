<?php

namespace App\Models\backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ProductAttribute extends Model
{
    public const KINDS = ['model' => 'Model', 'type' => 'Type', 'color' => 'Color'];

    protected $fillable = ['kind', 'name', 'name_key'];

    public static function options(): Collection
    {
        return self::query()->orderBy('name')->get(['id', 'name', 'kind'])->groupBy('kind');
    }
}
