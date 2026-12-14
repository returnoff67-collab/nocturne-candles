<?php

namespace App\Exports;

use App\Models\ProductVariant;
use App\Models\User;
use App\Services\PricingService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WholesalePriceListExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly ?User $user = null)
    {
    }

    public function headings(): array
    {
        return [
            'SKU',
            'Product Name',
            'Variant',
            'Categories',
            'Pack Qty',
            'Min Wholesale Qty',
            'Available Stock',
            'Retail Price (EUR)',
            'Your Wholesale Price (EUR)',
            'EAN',
        ];
    }

    public function collection()
    {
        $pricing = app(PricingService::class);

        return ProductVariant::where('is_active', true)
            ->with('product.categories')
            ->get()
            ->map(function (ProductVariant $v) use ($pricing) {
                $resolved = $pricing->resolveVariantPrice($v, max(1, $v->min_wholesale_qty), $this->user);

                return [
                    $v->sku,
                    $v->product?->name,
                    $v->displayLabel(),
                    $v->product?->categories->pluck('name')->implode(', '),
                    $v->pack_qty,
                    $v->min_wholesale_qty,
                    $v->availableStock(),
                    $v->retail_price,
                    $resolved['unit_price'],
                    $v->ean,
                ];
            });
    }
}
