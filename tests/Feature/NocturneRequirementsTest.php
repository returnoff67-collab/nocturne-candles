<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NocturneRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_nocturne_english_site_russian_admin_eu_data_and_40_products(): void
    {
        $this->seed(SettingsSeeder::class);
        $this->seed(ProductSeeder::class);

        $forbidden = ['Ноктюрн', 'Беларусь', 'Belarus', 'Минск', 'Minsk', '+375', 'nocturne.by', 'Беларусбанк', 'BYN', 'ERIP', '?locale=ru'];

        foreach (['/', '/catalog', '/wholesale', '/hotels', '/delivery', '/payment', '/contacts', '/cart', '/legal/offer', '/legal/wholesale-terms', '/legal/privacy'] as $uri) {
            $resp = $this->get($uri);
            $resp->assertStatus(200);
            $resp->assertSee('Nocturne');

            $body = $resp->getContent();
            foreach ($forbidden as $word) {
                $this->assertStringNotContainsString($word, $body, "Found forbidden string '{$word}' on {$uri}");
            }
        }

        // Verify 44 products, numeric SKUs, 13-digit EANs, prices 19–50 EUR, 45 EUR candles, and unique media
        $this->assertEquals(44, Product::count());
        $this->assertEquals(44, ProductVariant::count());

        ProductVariant::all()->each(function (ProductVariant $v) {
            $this->assertMatchesRegularExpression('/^NC-\d{4}$/', $v->sku);
            $this->assertMatchesRegularExpression('/^\d{13}$/', (string) $v->ean);
            $this->assertGreaterThanOrEqual(19.0, (float) $v->retail_price, "SKU {$v->sku} price below 19 EUR");
            $this->assertLessThanOrEqual(50.0, (float) $v->retail_price, "SKU {$v->sku} price above 50 EUR");
            $this->assertGreaterThan(0, (int) $v->stock);
        });

        $this->assertGreaterThanOrEqual(4, ProductVariant::where('retail_price', 45.0)->count(), 'Expected at least 4 candles priced at 45 EUR');

        Product::with(['categories', 'variants'])->get()->each(function (Product $p) {
            $this->assertNotNull($p->primaryImageUrl('medium'), "Product {$p->name} missing gallery image");
            $catText = $p->categories->pluck('name')->implode(' ');
            $varText = $p->variants->pluck('name')->implode(' ');
            $text = $p->name . $p->description . $p->notes_top . $p->notes_heart . $p->notes_base . $p->scent_family . $p->wax_type . $p->wick_type . $p->container_type . $p->country . $p->manufacturer . $p->safety_text . $catText . $varText;
            $this->assertDoesNotMatchRegularExpression('/[А-Яа-яЁё]/u', $text, "Cyrillic text found in product {$p->name}");
        });

        // Verify no uninterpolated %placeholder% strings exist in English or Russian language files
        foreach (['lang/en/messages.php', 'lang/ru/messages.php'] as $langFile) {
            $rawLang = file_get_contents(base_path($langFile));
            $this->assertDoesNotMatchRegularExpression('/%[a-zA-Z_]+%/', $rawLang, "Found raw %placeholder% in {$langFile}");
        }

        // Verify all 44 product JPG files are high-res photos (>50KB, no cartoon placeholders)
        $jpgFiles = glob(storage_path('app/public/products/*.jpg'));
        $this->assertCount(44, $jpgFiles);
        foreach ($jpgFiles as $jpgPath) {
            $this->assertGreaterThan(50000, filesize($jpgPath), 'Placeholder image detected: ' . basename($jpgPath));
        }

        // Verify no uninterpolated placeholders or legacy Belarusian labels on storefront and all 8 category pages
        $pagesToCheck = [
            '/',
            '/catalog',
            '/catalog/candles-in-glass',
            '/catalog/candles-in-ceramics-and-concrete',
            '/catalog/molded-and-decorative-candles',
            '/catalog/tealights-for-horeca',
            '/catalog/mini-candles-for-hotels',
            '/catalog/gift-sets',
            '/catalog/accessories',
            '/catalog/seasonal-collections',
            '/catalog/candles-in-glass/nocturne-grand-reserve-oud',
            '/delivery',
            '/payment',
            '/wholesale',
        ];
        foreach ($pagesToCheck as $uri) {
            $resp = $this->get($uri);
            $resp->assertStatus(200);
            $body = $resp->getContent();
            foreach (['%count%', '%amount%', '%currency%', '%n%', 'UNP/INN', 'UNP / INN', 'OKED'] as $bad) {
                $this->assertStringNotContainsString($bad, $body, "Found '{$bad}' on {$uri}");
            }
        }

        // Verify 29 kg postal parcel weight limit
        $this->assertEquals('29', \App\Models\Setting::get('post_max_parcel_weight_kg'));
        $this->get('/delivery')->assertStatus(200)->assertSee('29 kg');

        // Verify header has logo exactly once and does not duplicate brand name
        $homeHtml = $this->get('/')->getContent();
        $this->assertEquals(1, preg_match('/<header\b[^>]*>(.*?)<\/header>/s', $homeHtml, $headerMatch));
        $headerHtml = $headerMatch[1];
        $this->assertEquals(1, substr_count($headerHtml, '/storage/brand/logo.png'));
        $headerTextOnly = trim(preg_replace('/\s+/', ' ', strip_tags($headerHtml)));
        $this->assertStringNotContainsString('Nocturne', $headerTextOnly);

        // Verify admin panel is forced to Russian locale
        $login = $this->get('/manage-cnd-portal/login');
        $login->assertStatus(200);
        $login->assertSee('Nocturne');
        $login->assertSee('Войти');

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $dash = $this->actingAs($admin)->get('/manage-cnd-portal');
        $dash->assertStatus(200);
        $dash->assertSee('Заказы');
        $dash->assertSee('Товары');
        $dash->assertSee('Настройки и реквизиты');
    }
}
