<?php

namespace Tests\Feature;

use App\Mail\InvoiceIssuedMail;
use App\Mail\NewOrderMail;
use App\Mail\OrderChangedMail;
use App\Mail\OrderReceivedMail;
use App\Mail\OrderStatusMail;
use App\Mail\OverdueInvoicesManagerMail;
use App\Models\Category;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\OrderService;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EndToEndOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingsSeeder::class);
    }

    public function test_all_public_and_legal_pages_load_cleanly(): void
    {
        $routes = [
            '/', '/catalog', '/wholesale', '/hotels', '/private-label',
            '/about', '/delivery', '/payment', '/returns', '/faq',
            '/blog', '/contacts', '/legal/offer', '/legal/wholesale-terms',
            '/legal/privacy', '/legal/consent', '/legal/cookies',
            '/login', '/register',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        $this->get('/company-card.pdf')
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_panel_login_and_authenticated_dashboard_accessible(): void
    {
        $this->get('/manage-cnd-portal/login')->assertStatus(200);

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $this->actingAs($admin)->get('/manage-cnd-portal')->assertStatus(200);
    }

    public function test_full_end_to_end_order_invoice_payment_shipment_and_overdue_flow(): void
    {
        Mail::fake();
        Storage::fake('local');

        Setting::set('email_orders', 'orders@example.com');
        Setting::set('email_sales', 'sales@example.com');
        Setting::set('email_noreply', 'noreply@example.com');

        // Create a temporary test product & variant in memory for this test only
        $category = Category::firstOrFail();
        $product = Product::create([
            'name' => 'Test Hotel Glass Candle',
            'slug' => 'test-hotel-glass-candle',
            'description' => 'Test candle for automated verification.',
            'is_active' => true,
        ]);
        $product->categories()->attach($category->id);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'TEST-CANDLE-001',
            'name' => '200g / Rose Glass',
            'pack_qty' => 12,
            'min_wholesale_qty' => 24,
            'stock' => 200,
            'reserved' => 0,
            'retail_price' => 30.00,
            'is_active' => true,
        ]);

        // 1. Guest adds 24 pcs to cart (triggers 10% tier: 27.00 BYN/pc = 648.00 BYN >= 500 BYN wholesale min)
        $this->post('/cart/add', [
            'variant_id' => $variant->id,
            'qty' => 24,
        ])->assertRedirect();
        $this->assertDatabaseHas('cart_items', ['variant_id' => $variant->id, 'qty' => 24]);

        // 2. Register as a legal entity
        $this->post('/register', [
            'type' => 'company',
            'name' => 'Hotel Procurement Manager',
            'email' => 'buyer@hotel-chain.example',
            'phone' => '+375291234567',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'consent' => '1',
            'legal_name' => 'Hotel Chain LLC',
            'unp_inn' => '190000001',
            'legal_address' => 'Minsk, Independence Ave 1',
            'iban' => 'BY00TEST00000000000000000001',
            'bank_name' => 'Test Bank',
            'bic' => 'TESTBY2X',
        ])->assertRedirect(route('verification.notice'));

        $buyer = User::where('email', 'buyer@hotel-chain.example')->firstOrFail();

        // Unverified user cannot access checkout
        $this->actingAs($buyer)->get('/checkout')->assertRedirect(route('verification.notice'));

        // 3. Verify email via signed URL
        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $buyer->id, 'hash' => sha1($buyer->email)]
        );
        $this->actingAs($buyer)->get($verifyUrl)->assertRedirect(route('account.index'));
        $this->assertTrue($buyer->fresh()->hasVerifiedEmail());

        // Cart preserved after registration/login
        $this->actingAs($buyer)->get('/cart')->assertStatus(200)->assertSee('TEST-CANDLE-001');

        // 4. Submit 4-step checkout
        $company = $buyer->companies()->firstOrFail();
        $resp = $this->actingAs($buyer)->post('/checkout', [
            'customer_type' => 'company',
            'company_id' => $company->id,
            'contact_name' => 'Hotel Procurement Manager',
            'contact_phone' => '+375291234567',
            'delivery_method' => 'pickup',
            'delivery_address' => 'Warehouse pickup',
            'payment_method' => 'bank_transfer',
            'accept_offer' => '1',
            'accept_privacy' => '1',
        ]);

        $order = Order::where('user_id', $buyer->id)->firstOrFail();
        $resp->assertRedirect(route('checkout.success', $order->number));
        $this->assertEquals(Order::STATUS_AWAITING_REVIEW, $order->status);
        $this->assertEquals(648.00, (float) $order->total);
        $this->assertEquals(24, $variant->fresh()->reserved);

        Mail::assertQueued(OrderReceivedMail::class);
        Mail::assertQueued(NewOrderMail::class);

        // 5. Manager edits order items -> sends OrderChangedMail
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $orderService = app(OrderService::class);
        $orderService->updateOrderItems($order, [
            [
                'variant_id' => $variant->id,
                'sku' => $variant->sku,
                'name' => $product->name,
                'qty' => 24,
                'unit_price' => 26.50,
            ],
        ], $admin, 'Confirmed hotel chain discount');
        Mail::assertQueued(OrderChangedMail::class);

        // 6. Manager generates & sends PDF invoice
        $invoiceService = app(InvoiceService::class);
        $invoice1 = $invoiceService->generate($order->fresh(), $admin);
        $invoiceService->sendToClient($invoice1);

        $this->assertStringStartsWith('INV-', $invoice1->number);
        $this->assertTrue(Storage::disk('local')->exists($invoice1->pdf_path));
        Mail::assertQueued(InvoiceIssuedMail::class);

        // Unauthenticated cannot download invoice
        auth()->logout();
        $this->get(route('account.orders.invoice', $order->number))->assertRedirect(route('login'));

        // Authenticated owner can download invoice
        $this->actingAs($buyer)
            ->get(route('account.orders.invoice', $order->number))
            ->assertStatus(200);

        // 7. Cancel and reissue invoice -> old number not reused
        $invoice2 = $invoiceService->cancelAndReissue($invoice1, 'Updated bank reference', $admin);
        $this->assertEquals(Invoice::STATUS_CANCELLED, $invoice1->fresh()->status);
        $this->assertEquals(Invoice::STATUS_ACTIVE, $invoice2->status);
        $this->assertNotEquals($invoice1->number, $invoice2->number);

        // 8. Record full payment
        $orderService->recordPayment($order->fresh(), (float) $order->fresh()->total, 'bank_transfer', null, $admin);
        $this->assertEquals(Order::STATUS_PAID, $order->fresh()->status);
        Mail::assertQueued(OrderStatusMail::class);

        // 9. Ship order with tracking number
        $orderService->changeStatus($order->fresh(), Order::STATUS_SHIPPED, $admin, 'Dispatched', [
            'carrier' => 'Europoshta',
            'tracking_number' => 'EP-99887766',
            'waybill_number' => 'TTN-12345',
        ]);
        $this->assertEquals(Order::STATUS_SHIPPED, $order->fresh()->status);
        $this->assertEquals('EP-99887766', $order->fresh()->tracking_number);

        // 10. Overdue scheduler check on a second unpaid past-due order
        $overdueOrder = Order::create([
            'number' => 'CND-2026-99999',
            'user_id' => $buyer->id,
            'customer_type' => 'company',
            'status' => Order::STATUS_INVOICE_ISSUED,
            'total' => 100.00,
            'currency' => 'BYN',
            'payment_due_at' => now()->subDay(),
        ]);
        $this->artisan('orders:process-lifecycle')->assertExitCode(0);
        $this->assertEquals(Order::STATUS_OVERDUE, $overdueOrder->fresh()->status);
        Mail::assertQueued(OverdueInvoicesManagerMail::class);

        // 11. Settings single source of truth updates footer
        Setting::set('brand_name', 'Atelier Rose Test');
        $this->get('/')->assertSee('Atelier Rose Test');
    }
}
