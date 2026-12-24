<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Populates the catalog with 44 English-language Nocturne products (including
 * 4 premium candles priced at 45 EUR), deterministic numeric SKUs (NC-0001..NC-0044),
 * 13-digit numeric EANs, EUR prices in the 19–50 EUR range, and unique studio photos.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $collection = Collection::updateOrCreate(
            ['slug' => 'aromatic-candles'],
            [
                'name' => 'Aromatic Candles',
                'description' => 'Curated Nocturne aromatic candles for European hotel chains, HoReCa, and retail.',
                'scent_family' => 'Aromatic',
                'sort' => 1,
                'is_active' => true,
            ]
        );

        $images = [
            'glass' => ['glass-1.jpg', 'glass-2.jpg', 'glass-3.jpg', 'glass-4.jpg', 'glass-5.jpg', 'glass-6.jpg', 'glass-7.jpg', 'glass-8.jpg', 'glass-9.jpg'],
            'ceramics' => ['ceramics-1.jpg', 'ceramics-2.jpg', 'ceramics-3.jpg', 'ceramics-4.jpg', 'ceramics-5.jpg'],
            'molded' => ['molded-1.jpg', 'molded-2.jpg', 'molded-3.jpg', 'molded-4.jpg', 'molded-5.jpg'],
            'tealight' => ['tealight-1.jpg', 'tealight-2.jpg', 'tealight-3.jpg', 'tealight-4.jpg', 'tealight-5.jpg'],
            'mini' => ['mini-1.jpg', 'mini-2.jpg', 'mini-3.jpg', 'mini-4.jpg', 'mini-5.jpg'],
            'gift' => ['gift-1.jpg', 'gift-2.jpg', 'gift-3.jpg', 'gift-4.jpg', 'gift-5.jpg'],
            'accessory' => ['accessory-1.jpg', 'accessory-2.jpg', 'accessory-3.jpg', 'accessory-4.jpg', 'accessory-5.jpg'],
            'seasonal' => ['seasonal-1.jpg', 'seasonal-2.jpg', 'seasonal-3.jpg', 'seasonal-4.jpg', 'seasonal-5.jpg'],
        ];

        $catalog = [
            // 1. Candles in Glass
            'candles-in-glass' => [
                ['Nocturne Moonlit Silk', 'Delicate aroma of white silk, violet leaf, and soft iris', 'violet leaf, white silk, soft iris', 'Soy wax', 'Glass', 220, 24.00, ['glass', 0]],
                ['Nocturne Glasshouse Citrus', 'Crisp botanical blend of Sicilian lemon, orange, and bergamot', 'Sicilian lemon, sweet orange, bergamot', 'Soy wax', 'Glass', 240, 26.00, ['glass', 1]],
                ['Nocturne Warm Hearth', 'Rich amber sweetness layered with Madagascar vanilla and cardamom', 'cardamom, Madagascar vanilla, warm amber', 'Soy wax', 'Glass', 260, 29.00, ['glass', 2]],
                ['Nocturne Winter Orchard', 'Festive bouquet of wild cranberry and Atlas cedarwood', 'wild cranberry, red currant, Atlas cedarwood', 'Soy wax', 'Glass', 230, 25.00, ['glass', 3]],
                ['Nocturne Pale Rose', 'Velvety floral notes of damask rose, geranium, and sandalwood', 'geranium, damask rose, sandalwood', 'Soy wax', 'Glass', 250, 27.00, ['glass', 4]],
                ['Nocturne Grand Reserve Oud', 'Rich smoky oud, saffron, and aged cedar in a heavy blown-glass vessel', 'saffron, smoked oud, aged cedar', 'Soy wax', 'Glass', 400, 45.00, ['glass', 5]],
                ['Nocturne Velvet Fig & Amber', 'Mediterranean black fig, warm amber resin, and tonka bean for luxury suites', 'black fig, amber resin, tonka bean', 'Soy wax', 'Glass', 380, 45.00, ['glass', 6]],
                ['Nocturne Atelier Rose & Oud', 'Damask rose petals layered over dark oud wood and pink pepper', 'pink pepper, damask rose, dark oud', 'Soy wax', 'Glass', 400, 45.00, ['glass', 7]],
                ['Nocturne Midnight Cedar Reserve', 'Deep Atlas cedarwood, labdanum, and cashmere musk in an architectural glass jar', 'bergamot, Atlas cedar, cashmere musk', 'Soy wax', 'Glass', 420, 45.00, ['glass', 8]],
            ],
            // 2. Candles in Ceramics & Concrete
            'candles-in-ceramics-and-concrete' => [
                ['Nocturne Aegean Clay', 'Resinous cedar and sun-warmed stone in matte stoneware', 'mineral accord, warm resin, cedarwood', 'Botanical blend', 'Ceramic', 280, 32.00, ['ceramics', 0]],
                ['Nocturne Monolith', 'Architectural concrete vessel with cool mineral citrus', 'bergamot, mineral stone, dry cedar', 'Botanical blend', 'Concrete', 300, 36.00, ['ceramics', 1]],
                ['Nocturne Earth & Smoke', 'Warm woody-smoky composition for hotel lobbies and lounges', 'birch tar, oakmoss, smoked cedar', 'Botanical blend', 'Ceramic', 290, 34.00, ['ceramics', 2]],
                ['Nocturne Noir Ceramic', 'Deep nocturnal oud, black pepper, and Haitian vetiver', 'black pepper, nocturnal oud, Haitian vetiver', 'Botanical blend', 'Ceramic', 310, 39.00, ['ceramics', 3]],
                ['Nocturne Oval Vase', 'Refreshing garden mint and crisp green apple in glazed ceramic', 'green apple, garden mint, sweet basil', 'Botanical blend', 'Ceramic', 270, 31.00, ['ceramics', 4]],
            ],
            // 3. Molded & Decorative Candles
            'molded-and-decorative-candles' => [
                ['Nocturne Star Pillar', 'Sculptural star-silhouette candle for hospitality displays', 'soft vanilla, golden amber, white musk', 'Beeswax blend', 'Decorative', 180, 19.00, ['molded', 0]],
                ['Nocturne Fluted Column', 'Tall classical fluted pillar for banquet and dining tables', 'green cypress, pine resin, dry cedar', 'Beeswax blend', 'Decorative', 220, 22.00, ['molded', 1]],
                ['Nocturne Spiral Taper', 'Hand-twisted sculptural taper candle in dusty blush', 'white blossom, pale rose, soft musk', 'Beeswax blend', 'Decorative', 200, 21.00, ['molded', 2]],
                ['Nocturne Amber Sphere', 'Minimalist spherical candle in warm sand-amber wax', 'spiced cardamom, warm amber, benzoin', 'Beeswax blend', 'Decorative', 190, 20.00, ['molded', 3]],
                ['Nocturne Rose Heart', 'Sculpted heart candle crafted for boutique gifting', 'pink grapefruit, garden rose, white cedar', 'Beeswax blend', 'Decorative', 160, 19.50, ['molded', 4]],
            ],
            // 4. Tealights for HoReCa
            'tealights-for-horeca' => [
                ['Nocturne Pure Light (24 pcs)', 'Unscented clean-burning tealights for fine dining', 'unscented', 'Refined wax', 'Tealight', 40, 19.00, ['tealight', 0]],
                ['Nocturne Golden Flame', 'Warm vanilla-amber tealights in brushed aluminum cups', 'sweet vanilla, soft amber, tonka bean', 'Refined wax', 'Tealight', 40, 21.00, ['tealight', 1]],
                ['Nocturne HoReCa Universal (48 pcs)', 'High-volume unscented tealights for restaurants and spas', 'unscented', 'Refined wax', 'Tealight', 35, 24.00, ['tealight', 2]],
                ['Nocturne Citrus Glow (36 pcs)', 'Lightly scented citrus tealights in clear glass cups', 'Sicilian lemon, sweet orange, neroli', 'Refined wax', 'Tealight', 40, 22.00, ['tealight', 3]],
                ['Nocturne Banquet Pack (60 pcs)', 'Compact long-burn tealights for event halls', 'unscented', 'Refined wax', 'Tealight', 30, 26.00, ['tealight', 4]],
            ],
            // 5. Mini Candles for Hotels
            'mini-candles-for-hotels' => [
                ['Nocturne Guest Amenity (20 pcs)', 'Signature mini candle tailored for luxury hotel suites', 'white silk, soft vanilla, clean musk', 'Soy wax', 'Mini', 30, 24.00, ['mini', 0]],
                ['Nocturne Suite Neutral (24 pcs)', 'Unscented mini candle for allergen-sensitive rooms', 'unscented', 'Soy wax', 'Mini', 30, 22.00, ['mini', 1]],
                ['Nocturne Spa Luxe (16 pcs)', 'Calming French lavender and vetiver mini candle for spas', 'French lavender, chamomile, vetiver', 'Soy wax', 'Mini', 35, 25.00, ['mini', 2]],
                ['Nocturne Hotel Standard (30 pcs)', 'Fresh citrus welcome candle for boutique hotels', 'bergamot, white tea, cedarwood', 'Soy wax', 'Mini', 25, 28.00, ['mini', 3]],
                ['Nocturne Cozy Evening (20 pcs)', 'Warm amber and cardamom turndown service candle', 'cardamom, warm amber, sandalwood', 'Soy wax', 'Mini', 30, 26.00, ['mini', 4]],
            ],
            // 6. Gift Sets
            'gift-sets' => [
                ['Nocturne Signature Gift Set', 'Aromatic candle and reed diffuser in a rigid presentation box', 'pink pepper, damask rose, warm amber', 'Soy wax', 'Gift box', 420, 42.00, ['gift', 0]],
                ['Nocturne Corporate Trio', 'Set of 3 mini candles with custom corporate branding sleeve', 'violet leaf, soft vanilla, white musk', 'Soy wax', 'Gift box', 380, 38.00, ['gift', 1]],
                ['Nocturne Festive Edition Box', 'Winter spiced citrus and vanilla duo in keepsake box', 'spiced citrus, clove bud, Madagascar vanilla', 'Soy wax', 'Gift box', 450, 48.00, ['gift', 2]],
                ['Nocturne Home Sanctuary Set', 'Woody cedar and moss candle pairing for living spaces', 'bergamot, Atlas cedar, oakmoss', 'Soy wax', 'Gift box', 400, 44.00, ['gift', 3]],
                ['Nocturne Travel Discovery Case', 'Three travel-size tins in a blush linen-textured case', 'citrus zest, garden rose, golden amber', 'Soy wax', 'Gift box', 360, 36.00, ['gift', 4]],
            ],
            // 7. Accessories
            'accessories' => [
                ['Nocturne Brass Wick Trimmer', 'Precision stainless steel wick trimmer with brushed brass finish', '—', '—', 'Accessory', 60, 19.00, ['accessory', 0]],
                ['Nocturne Bell Candle Snuffer', 'Pivoting bell snuffer to extinguish flames without smoke', '—', '—', 'Accessory', 90, 22.00, ['accessory', 1]],
                ['Nocturne Marble & Brass Tray', 'Honed marble coaster tray for single or double vessels', '—', '—', 'Accessory', 120, 28.00, ['accessory', 2]],
                ['Nocturne Linen Storage Pouch', 'Protective dust-free textile pouch for candle transport', '—', '—', 'Accessory', 80, 19.50, ['accessory', 3]],
                ['Nocturne Complete Care Kit', 'Trimmer, snuffer, and wick dipper in a presentation box', '—', '—', 'Accessory', 140, 34.00, ['accessory', 4]],
            ],
            // 8. Seasonal Collections
            'seasonal-collections' => [
                ['Nocturne Winter Spice', 'Festive blend of blood orange, clove, and warm vanilla', 'blood orange, clove, warm vanilla', 'Soy wax', 'Seasonal', 270, 29.00, ['seasonal', 0]],
                ['Nocturne Spring Blossom', 'Airy floral notes of night-blooming jasmine and pink rose', 'fresh linen, jasmine, pink rose', 'Soy wax', 'Seasonal', 260, 27.00, ['seasonal', 1]],
                ['Nocturne Summer Garden', 'Sunlit Mediterranean bergamot and crushed violet leaf', 'bergamot, violet leaf, white cedar', 'Soy wax', 'Seasonal', 250, 26.00, ['seasonal', 2]],
                ['Nocturne Autumn Cedar', 'Warm cedarwood, golden amber, and toasted nutmeg', 'toasted nutmeg, cedarwood, golden amber', 'Soy wax', 'Seasonal', 280, 31.00, ['seasonal', 3]],
                ['Nocturne Holiday Keepsake', 'Limited holiday candle in a blush collector vessel', 'spiced citrus, cinnamon bark, vanilla', 'Soy wax', 'Seasonal', 300, 35.00, ['seasonal', 4]],
            ],
        ];

        $seq = 0;
        $canonicalSlugs = [];
        foreach ($catalog as $slug => $products) {
            $category = Category::where('slug', $slug)->first();
            if (! $category) {
                continue;
            }

            foreach ($products as $i => $p) {
                [$name, $desc, $notes, $wax, $container, $weight, $price, $imgRef] = $p;
                $poolKey = $imgRef[0];
                $imgIndex = $imgRef[1];
                $imageFile = $images[$poolKey][$imgIndex] ?? $images['glass'][0];

                $sku = sprintf('NC-%04d', $seq + 1);
                $ean = '4006381' . str_pad((string) ($seq + 1), 6, '0', STR_PAD_LEFT);
                $stock = 100 + ($seq * 7);

                $productSlug = Str::slug($name);
                $canonicalSlugs[] = $productSlug;

                $noteParts = array_values(array_filter(array_map('trim', explode(',', $notes))));
                $notesTop = count($noteParts) === 3 ? $noteParts[0] : $notes;
                $notesHeart = count($noteParts) === 3 ? $noteParts[1] : $notes;
                $notesBase = count($noteParts) === 3 ? $noteParts[2] : $notes;

                $product = Product::updateOrCreate(
                    ['slug' => $productSlug],
                    [
                        'collection_id' => $collection->id,
                        'name' => $name,
                        'description' => $desc,
                        'notes_top' => $notesTop,
                        'notes_heart' => $notesHeart,
                        'notes_base' => $notesBase,
                        'scent_family' => $wax === '—' ? 'Care' : $notes,
                        'wax_type' => $wax,
                        'wick_type' => $wax === '—' ? '—' : 'Cotton wick',
                        'container_type' => $container,
                        'country' => 'Germany',
                        'manufacturer' => 'Nocturne Atelier GmbH',
                        'safety_text' => 'Trim wick to 4–5 mm before each lighting. Never leave a burning candle unattended. Keep away from drafts, children, and pets.',
                        'is_active' => true,
                        'is_hit' => ($seq % 5 === 0),
                        'is_new' => ($seq % 4 === 1),
                        'sort' => $i + 1,
                        'seo_title' => $name . ' — Nocturne',
                        'seo_description' => $desc . ' Wholesale and retail across Europe. Nocturne.',
                    ]
                );

                $product->categories()->sync([$category->id]);

                // Remove any legacy random-letter variants for this product and keep deterministic NC-0001..NC-0040
                $product->variants()->where('sku', '!=', $sku)->delete();

                ProductVariant::updateOrCreate(
                    ['sku' => $sku],
                    [
                        'product_id' => $product->id,
                        'ean' => $ean,
                        'name' => $weight . ' g',
                        'attributes' => ['weight_g' => $weight],
                        'pack_qty' => 1,
                        'min_wholesale_qty' => 24,
                        'stock' => $stock,
                        'reserved' => 0,
                        'retail_price' => $price,
                        'weight_gross' => $weight,
                        'is_active' => true,
                    ]
                );

                // Attach the exact unique category photo
                $imageFullPath = storage_path('app/public/products/' . $imageFile);
                if (file_exists($imageFullPath)) {
                    $existingMedia = $product->getFirstMedia('gallery');
                    if (! $existingMedia || $existingMedia->file_name !== $imageFile || (int) $existingMedia->size !== (int) filesize($imageFullPath)) {
                        $product->clearMediaCollection('gallery');
                        try {
                            $product->addMedia($imageFullPath)
                                ->preservingOriginal()
                                ->toMediaCollection('gallery');
                        } catch (\Throwable) {
                        }
                    }
                }

                $seq++;
            }
        }

        // Remove any legacy non-English seeded products not in the 40 canonical English slugs
        Product::whereNotIn('slug', $canonicalSlugs)->get()->each(function (Product $stale) {
            if (preg_match('/[А-Яа-яЁё]/u', $stale->name . $stale->description . $stale->notes_top)) {
                $stale->clearMediaCollection('gallery');
                $stale->variants()->delete();
                $stale->categories()->detach();
                $stale->delete();
            }
        });
    }
}
