<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'ean',
        'name',
        'attributes',
        'pack_qty',
        'min_wholesale_qty',
        'stock',
        'reserved',
        'retail_price',
        'weight_gross',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'attributes' => 'array',
            'retail_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function availableStock(): int
    {
        return max(0, (int) $this->stock - (int) $this->reserved);
    }

    public function displayLabel(): string
    {
        if ($this->name) {
            return $this->name;
        }

        $attrs = $this->attributes ?? [];
        $parts = array_filter([
            isset($attrs['weight_g']) ? $attrs['weight_g'] . ' g' : null,
            $attrs['color'] ?? null,
        ]);

        return implode(' / ', $parts) ?: $this->sku;
    }
}
