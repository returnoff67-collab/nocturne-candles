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

        // Verify 40 products, numeric SKUs, 13-digit EANs, and unique media
        $this->assertEquals(40, Product::count());
        $this->assertEquals(40, ProductVariant::count());

        ProductVariant::all()->each(function (ProductVariant $v) {
            $this->assertMatchesRegularExpression('/^NC-\d{4}$/', $v->sku);
            $this->assertMatchesRegularExpression('/^\d{13}$/', (string) $v->ean);
            $this->assertGreaterThan(0, (float) $v->retail_price);
            $this->assertGreaterThan(0, (int) $v->stock);
        });

        Product::all()->each(function (Product $p) {
            $this->assertNotNull($p->primaryImageUrl('medium'), "Product {$p->name} missing gallery image");
            $text = $p->name . $p->description . $p->notes_top . $p->notes_heart . $p->notes_base . $p->scent_family . $p->wax_type . $p->wick_type . $p->container_type . $p->country . $p->manufacturer . $p->safety_text;
            $this->assertDoesNotMatchRegularExpression('/[А-Яа-яЁё]/u', $text, "Cyrillic text found in product {$p->name}");
        });

        // Verify 29 kg postal parcel weight limit
        $this->assertEquals('29', \App\Models\Setting::get('post_max_parcel_weight_kg'));
        $this->get('/delivery')->assertStatus(200)->assertSee('29 kg');

        // Verify header has logo and does not duplicate brand name span
        $homeHtml = $this->get('/')->getContent();
        $this->assertStringContainsString('/storage/brand/logo.png', $homeHtml);
        $this->assertStringNotContainsString('<span class="font-serif text-2xl sm:text-3xl font-semibold tracking-tight text-ink">Nocturne</span>', $homeHtml);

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
