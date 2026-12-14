<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceTier extends Model
{
    public const SCOPE_GLOBAL = 'global';
    public const SCOPE_CATEGORY = 'category';
    public const SCOPE_PRODUCT = 'product';

    protected $fillable = [
        'scope',
        'scope_id',
        'min_qty',
        'discount_percent',
        'fixed_price',
    ];

    protected function casts(): array
    {
        return [
            'discount_percent' => 'decimal:2',
            'fixed_price' => 'decimal:2',
        ];
    }
}
