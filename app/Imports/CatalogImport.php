<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CatalogImport implements ToCollection, WithHeadingRow
{
    public array $previewRows = [];
    public array $errors = [];
    public int $createdCount = 0;
    public int $updatedCount = 0;

    public function __construct(private readonly bool $dryRun = false)
    {
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNum = $index + 2;
            $sku = trim((string) ($row['sku'] ?? ''));
            $name = trim((string) ($row['name'] ?? ''));
            $price = $row['retail_price'] ?? null;

            if ($sku === '' || $name === '' || $price === null || ! is_numeric($price)) {
                $this->errors[] = "Row {$rowNum}: SKU, name, and numeric retail_price are required.";
                continue;
            }

            $existing = ProductVariant::where('sku', $sku)->first();
            $action = $existing ? 'update' : 'create';

            $this->previewRows[] = [
                'row' => $rowNum,
                'sku' => $sku,
                'name' => $name,
                'retail_price' => (float) $price,
                'stock' => (int) ($row['stock'] ?? 0),
                'action' => $action,
            ];

            if ($this->dryRun) {
                continue;
            }

            $categoryName = trim((string) ($row['category'] ?? 'Candles in Glass'));
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'is_active' => true]
            );

            $product = $existing?->product ?? Product::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => (string) ($row['description'] ?? ''),
                    'notes_top' => $row['notes_top'] ?? null,
                    'notes_heart' => $row['notes_heart'] ?? null,
                    'notes_base' => $row['notes_base'] ?? null,
                    'scent_family' => $row['scent_family'] ?? null,
                    'wax_type' => $row['wax_type'] ?? null,
                    'wick_type' => $row['wick_type'] ?? null,
                    'container_type' => $row['container_type'] ?? null,
                    'country' => $row['country'] ?? null,
                    'manufacturer' => $row['manufacturer'] ?? null,
                    'safety_text' => $row['safety_text'] ?? null,
                    'is_active' => true,
                ]
            );

            $product->categories()->syncWithoutDetaching([$category->id]);

            ProductVariant::updateOrCreate(
                ['sku' => $sku],
                [
                    'product_id' => $product->id,
                    'name' => $row['variant_name'] ?? null,
                    'ean' => $row['ean'] ?? null,
                    'retail_price' => (float) $price,
                    'stock' => (int) ($row['stock'] ?? 0),
                    'pack_qty' => max(1, (int) ($row['pack_qty'] ?? 1)),
                    'min_wholesale_qty' => max(1, (int) ($row['min_wholesale_qty'] ?? 12)),
                    'weight_gross' => (int) ($row['weight_gross'] ?? 0),
                    'attributes' => [
                        'weight_g' => $row['weight_g'] ?? null,
                        'burn_time_hours' => $row['burn_time_hours'] ?? null,
                        'color' => $row['color'] ?? null,
                        'dimensions' => $row['dimensions'] ?? null,
                    ],
                    'is_active' => true,
                ]
            );

            if ($existing) {
                $this->updatedCount++;
            } else {
                $this->createdCount++;
            }
        }
    }
}
