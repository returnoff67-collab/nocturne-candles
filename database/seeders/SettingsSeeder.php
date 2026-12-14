<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\PriceGroup;
use App\Models\PriceTier;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Price Groups
        $retail = PriceGroup::updateOrCreate(
            ['slug' => 'retail'],
            ['name' => 'Retail', 'discount_percent' => 0, 'is_default' => true]
        );
        PriceGroup::updateOrCreate(
            ['slug' => 'wholesale-1'],
            ['name' => 'Wholesale 1', 'discount_percent' => 10, 'is_default' => false]
        );
        PriceGroup::updateOrCreate(
            ['slug' => 'wholesale-2'],
            ['name' => 'Wholesale 2', 'discount_percent' => 20, 'is_default' => false]
        );
        PriceGroup::updateOrCreate(
            ['slug' => 'vip'],
            ['name' => 'VIP / Individual', 'discount_percent' => 25, 'is_default' => false]
        );

        // 2. Global Volume Tiers
        if (PriceTier::where('scope', PriceTier::SCOPE_GLOBAL)->count() === 0) {
            PriceTier::create(['scope' => PriceTier::SCOPE_GLOBAL, 'min_qty' => 24, 'discount_percent' => 10]);
            PriceTier::create(['scope' => PriceTier::SCOPE_GLOBAL, 'min_qty' => 96, 'discount_percent' => 20]);
            PriceTier::create(['scope' => PriceTier::SCOPE_GLOBAL, 'min_qty' => 500, 'discount_percent' => 30]);
        }

        // 3. Settings (single source of truth — European legal entity Nocturne Atelier GmbH)
        $settings = [
            ['key' => 'brand_name', 'value' => 'Nocturne', 'group' => 'company'],
            ['key' => 'domain', 'value' => 'nocturne.eu', 'group' => 'company'],
            ['key' => 'legal_name', 'value' => 'Nocturne Atelier GmbH', 'group' => 'company'],
            ['key' => 'unp_inn', 'value' => 'DE319482756', 'group' => 'company'],
            ['key' => 'oked', 'value' => '47.78', 'group' => 'company'],
            ['key' => 'legal_address', 'value' => 'Friedrichstrasse 114, 10117 Berlin, Germany', 'group' => 'company'],
            ['key' => 'postal_address', 'value' => 'Friedrichstrasse 114, 10117 Berlin, Germany', 'group' => 'company'],
            ['key' => 'registration_info', 'value' => 'Amtsgericht Charlottenburg (Berlin), HRB 248910 B, 15.03.2024', 'group' => 'company'],
            ['key' => 'trade_register_info', 'value' => 'Commercial Register Berlin, HRB 248910 B', 'group' => 'company'],
            ['key' => 'complaint_book_info', 'value' => 'Customer Care Dept, Friedrichstrasse 114, 10117 Berlin, Germany', 'group' => 'company'],
            ['key' => 'iban', 'value' => 'DE89370400440532013000', 'group' => 'company'],
            ['key' => 'bank_name', 'value' => 'Commerzbank AG, Berlin', 'group' => 'company'],
            ['key' => 'bic', 'value' => 'COBADEFFXXX', 'group' => 'company'],
            ['key' => 'phone', 'value' => '+49 30 5683 9410', 'group' => 'company'],
            ['key' => 'email_sales', 'value' => 'sales@nocturne.eu', 'group' => 'company'],
            ['key' => 'email_info', 'value' => 'info@nocturne.eu', 'group' => 'company'],
            ['key' => 'email_orders', 'value' => 'orders@nocturne.eu', 'group' => 'company'],
            ['key' => 'email_noreply', 'value' => 'noreply@nocturne.eu', 'group' => 'company'],
            ['key' => 'working_hours', 'value' => 'Mon–Fri 09:00–18:00 CET', 'group' => 'company'],
            ['key' => 'director_name', 'value' => 'Lukas Weber', 'group' => 'company'],
            ['key' => 'accountant_name', 'value' => 'Clara Hoffmann', 'group' => 'company'],
            ['key' => 'signature_image', 'value' => '/storage/brand/logo.png', 'group' => 'company'],
            ['key' => 'seal_image', 'value' => '', 'group' => 'company'],

            // Commerce & Pricing
            ['key' => 'currency', 'value' => 'EUR', 'group' => 'commerce'],
            ['key' => 'site_default_locale', 'value' => 'en', 'group' => 'commerce'],
            ['key' => 'vat_mode', 'value' => 'included', 'group' => 'commerce'],
            ['key' => 'vat_rate', 'value' => '19', 'group' => 'commerce'],
            ['key' => 'min_wholesale_amount', 'value' => '500', 'group' => 'commerce'],
            ['key' => 'large_order_threshold', 'value' => '5000', 'group' => 'commerce'],
            ['key' => 'free_shipping_wholesale_threshold', 'value' => '1500', 'group' => 'commerce'],
            ['key' => 'order_prefix', 'value' => 'CND', 'group' => 'commerce'],
            ['key' => 'invoice_prefix', 'value' => 'INV', 'group' => 'commerce'],
            ['key' => 'invoice_payment_days', 'value' => '5', 'group' => 'commerce'],
            ['key' => 'auto_complete_days', 'value' => '14', 'group' => 'commerce'],
            ['key' => 'online_payment_enabled', 'value' => '0', 'group' => 'commerce'],

            // Delivery & Payment methods (Europe)
            ['key' => 'post_max_parcel_weight_kg', 'value' => '29', 'group' => 'delivery'],
            [
                'key' => 'delivery_methods',
                'value' => json_encode([
                    ['code' => 'pickup', 'name' => 'Warehouse pickup (Berlin)', 'description' => 'Free pickup from our Berlin warehouse by prior arrangement', 'cost' => 0, 'enabled' => true],
                    ['code' => 'courier', 'name' => 'City courier delivery', 'description' => 'Courier delivery within Berlin & metro area (1–2 business days)', 'cost' => 15, 'enabled' => true],
                    ['code' => 'eu_post', 'name' => 'Delivery across Europe (DHL / DPD)', 'description' => 'Carton shipping across EU countries. Maximum weight per parcel: 29 kg.', 'cost' => 35, 'max_weight_kg' => 29, 'enabled' => true],
                    ['code' => 'eu_tc', 'name' => 'Freight delivery across Europe (Pallet / TC)', 'description' => 'Calculated individually by gross weight and pallet volume', 'cost' => 0, 'enabled' => true],
                ], JSON_UNESCAPED_UNICODE),
                'group' => 'delivery',
            ],
            [
                'key' => 'payment_methods',
                'value' => json_encode([
                    ['code' => 'bank_transfer', 'name' => 'SEPA bank transfer by invoice (Legal entities)', 'description' => 'Official PDF invoice issued within 1 business day', 'enabled' => true],
                    ['code' => 'invoice_individual', 'name' => 'SEPA bank transfer (Individuals)', 'description' => 'Payable via any European bank or online banking', 'enabled' => true],
                    ['code' => 'online_card', 'name' => 'Online bank card (Visa / Mastercard)', 'description' => 'Available after acquiring integration', 'enabled' => false],
                ], JSON_UNESCAPED_UNICODE),
                'group' => 'payment',
            ],

            // SEO & Analytics
            ['key' => 'seo_title_template', 'value' => '{name} — Nocturne', 'group' => 'seo'],
            ['key' => 'seo_description_template', 'value' => '{name}. Wholesale and retail aromatic candles for hotel chains, HoReCa, and home across Europe.', 'group' => 'seo'],
            ['key' => 'analytics_head', 'value' => '', 'group' => 'seo'],
            ['key' => 'yandex_map_embed', 'value' => '', 'group' => 'contacts'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'group' => $item['group']]
            );
        }

        Cache::forget('site_settings_all');

        // 4. First Admin User
        User::firstOrCreate(
            ['email' => env('INITIAL_ADMIN_EMAIL', 'admin@example.com')],
            [
                'type' => User::TYPE_PERSON,
                'role' => User::ROLE_ADMIN,
                'name' => 'Administrator',
                'phone' => '+49 30 5683 9410',
                'password' => Hash::make(env('INITIAL_ADMIN_PASSWORD', 'ChangeMe123!')),
                'email_verified_at' => now(),
                'price_group_id' => $retail->id,
            ]
        );

        // 5. Structural Categories
        $categories = [
            ['name' => 'Candles in Glass', 'slug' => 'candles-in-glass', 'sort' => 1, 'description' => 'Aromatic candles poured in reusable glass vessels for retail and hospitality interiors.'],
            ['name' => 'Candles in Ceramics & Concrete', 'slug' => 'candles-in-ceramics-and-concrete', 'sort' => 2, 'description' => 'Architectural ceramic and concrete vessels designed for hotel lobbies, suites, and lounges.'],
            ['name' => 'Molded & Decorative Candles', 'slug' => 'molded-and-decorative-candles', 'sort' => 3, 'description' => 'Sculptural pillar and decorative candles for dining tables and seasonal displays.'],
            ['name' => 'Tealights for HoReCa', 'slug' => 'tealights-for-horeca', 'sort' => 4, 'description' => 'Clean-burning wholesale tealights for restaurants, SPA chains, and banquet halls.'],
            ['name' => 'Mini Candles for Hotels', 'slug' => 'mini-candles-for-hotels', 'sort' => 5, 'description' => 'Guest amenity mini candles with custom labeling and carton packaging.'],
            ['name' => 'Gift Sets', 'slug' => 'gift-sets', 'sort' => 6, 'description' => 'Curated corporate and retail gift boxes with optional logo branding.'],
            ['name' => 'Accessories', 'slug' => 'accessories', 'sort' => 7, 'description' => 'Wick trimmers, snuffers, and candle holders for safe and elegant care.'],
            ['name' => 'Seasonal Collections', 'slug' => 'seasonal-collections', 'sort' => 8, 'description' => 'Limited seasonal editions for holiday and hospitality programs.'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'sort' => $cat['sort'],
                    'is_active' => true,
                    'seo_title' => $cat['name'] . ' — Wholesale & Retail | Nocturne',
                    'seo_description' => $cat['description'],
                ]
            );
        }

        // 6. Hero Banners
        if (Banner::count() === 0) {
            Banner::create([
                'title' => 'Aromatic candles — wholesale and retail',
                'subtitle' => 'We supply hotel chains, SPA networks and restaurants across Europe. Signature scents, branding, work under contract with invoices. Large order amounts are welcome.',
                'button_text' => 'Go to catalog',
                'button_url' => '/catalog',
                'secondary_button_text' => 'Get the wholesale price list',
                'secondary_button_url' => '#wholesale-request',
                'desktop_image' => 'products/glass-1.jpg',
                'sort' => 1,
                'is_active' => true,
            ]);
            Banner::create([
                'title' => 'For hotels: one signature scent across all rooms of your network',
                'subtitle' => 'Scheduled bulk deliveries across Europe, reserved stock, and bespoke packaging for hospitality groups.',
                'button_text' => 'Solutions for hotels',
                'button_url' => '/hotels',
                'secondary_button_text' => 'Request hotel offer',
                'secondary_button_url' => '/hotels#hotel-offer',
                'desktop_image' => 'products/ceramics-1.jpg',
                'sort' => 2,
                'is_active' => true,
            ]);
            Banner::create([
                'title' => 'Seasonal & Hospitality Collections',
                'subtitle' => 'Explore curated scent families crafted for lobbies, suites, SPA lounges, and retail shelves.',
                'button_text' => 'View collections',
                'button_url' => '/catalog',
                'desktop_image' => 'products/gift-1.jpg',
                'sort' => 3,
                'is_active' => true,
            ]);
        } else {
            Banner::where('sort', 1)->whereNull('desktop_image')->update(['desktop_image' => 'products/glass-1.jpg']);
            Banner::where('sort', 2)->whereNull('desktop_image')->update(['desktop_image' => 'products/ceramics-1.jpg']);
            Banner::where('sort', 3)->whereNull('desktop_image')->update(['desktop_image' => 'products/gift-1.jpg']);
        }

        // 7. Legal Pages (EU / GDPR)
        $legalPages = [
            [
                'slug' => 'offer',
                'title' => 'Public Offer (Retail)',
                'content' => '<p>This Public Offer governs retail purchases of aromatic candles and accessories on <strong>nocturne.eu</strong> operated by <strong>Nocturne Atelier GmbH</strong> (EU VAT ID: DE319482756, Registered office: Friedrichstrasse 114, 10117 Berlin, Germany, HRB 248910 B).</p><h3>1. Subject of the Offer</h3><p>The Seller undertakes to transfer goods presented in the catalog to the Buyer, and the Buyer undertakes to accept and pay for the goods in EUR under the terms of this Offer and EU consumer law.</p><h3>2. Ordering & Payment</h3><p>Orders are placed after e-mail confirmation. Prices are stated in EUR inclusive of applicable EU VAT. Payment is made against an official PDF invoice or via available payment methods.</p><h3>3. Delivery & Returns</h3><p>Delivery across Europe and 14-day EU consumer return procedures are published on the <a href="/delivery">Delivery</a> and <a href="/returns">Returns & Exchanges</a> pages.</p>',
            ],
            [
                'slug' => 'wholesale-terms',
                'title' => 'Wholesale Supply Terms & Contract Template',
                'content' => '<p><strong>Nocturne Atelier GmbH</strong> supplies aromatic candles wholesale to European legal entities, hotel chains, SPA networks, and HoReCa operators under commercial supply contract and SEPA invoice.</p><h3>1. Minimum Order & Volume Pricing</h3><p>Wholesale pricing applies starting from the configured minimum wholesale order amount and pack multiples. There is no maximum order amount limit.</p><h3>2. Invoices & Payment</h3><p>Invoices are issued in EUR within 1 business day after manager review. Standard SEPA payment term is 5 banking days.</p><h3>3. Acceptance of Goods</h3><p>Wholesale lots are accepted by quantity and quality upon delivery with supporting EU commercial documents and packing lists.</p>',
            ],
            [
                'slug' => 'privacy',
                'title' => 'Personal Data Processing Policy (GDPR)',
                'content' => '<p><strong>Nocturne Atelier GmbH</strong> processes personal data of users of <strong>nocturne.eu</strong> in strict compliance with the EU General Data Protection Regulation (GDPR).</p><h3>1. Data Collected</h3><p>Full name, e-mail address, phone number, delivery addresses, and company VAT/bank details provided during registration, checkout, or quotation requests.</p><h3>2. Purpose & Legal Basis</h3><p>Contract performance, order fulfillment, invoice issuance, European delivery arrangement, and statutory accounting.</p><h3>3. Data Subject Rights</h3><p>You may access, rectify, export, or delete your personal data in your account or by contacting <a href="mailto:info@nocturne.eu">info@nocturne.eu</a>.</p>',
            ],
            [
                'slug' => 'consent',
                'title' => 'Consent to Personal Data Processing',
                'content' => '<p>By checking the consent box during registration, checkout, or form submission on <strong>nocturne.eu</strong>, you grant <strong>Nocturne Atelier GmbH</strong> consent under GDPR Art. 6(1)(a) to process your personal data for order processing, invoicing, delivery, and customer support.</p>',
            ],
            [
                'slug' => 'cookies',
                'title' => 'Cookie Policy',
                'content' => '<p><strong>nocturne.eu</strong> uses essential cookies to maintain your shopping cart, authentication session, and preferences. Optional analytics cookies are loaded only after your explicit consent in accordance with the EU ePrivacy Directive.</p>',
            ],
        ];

        foreach ($legalPages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'is_active' => true,
                    'seo_title' => $page['title'] . ' | Nocturne',
                ]
            );
        }

        // 8. FAQs
        if (Faq::count() === 0) {
            $faqs = [
                ['Order', 'Do I need to confirm my e-mail to place an order?', 'Yes. E-mail confirmation is mandatory for both retail and wholesale orders so we can reliably deliver your order status updates and PDF invoices.', 1],
                ['Order', 'Is there a maximum order amount?', 'No. There is no maximum order amount limit. For large hotel chain and corporate orders, our manager prepares an individual commercial offer and reserved stock schedule.', 2],
                ['Order', 'Can I edit my order after submission?', 'While the order is in "Awaiting review" status, our manager can adjust items, quantities, or delivery details and send you a "was / now" comparison e-mail.', 3],
                ['Payment', 'How do legal entities pay?', 'Legal entities pay by SEPA bank transfer against an official PDF invoice (INV-YYYY-NNNNN) sent to your e-mail and available in your personal account.', 4],
                ['Payment', 'What is the standard invoice payment term?', 'The standard payment term is 5 banking days from the invoice issue date. A reminder is sent 1 day before the due date.', 5],
                ['Payment', 'Are prices shown with EU VAT?', 'All prices are displayed in EUR according to the store VAT configuration (19% EU VAT). On every invoice, VAT rate and VAT amount are shown separately.', 6],
                ['Delivery', 'What delivery methods are available?', 'We offer warehouse pickup in Berlin, city courier delivery, parcel and carrier delivery across Europe (DHL/DPD), and pallet freight shipping across EU countries.', 7],
                ['Delivery', 'How are wholesale orders packed?', 'Wholesale orders are shipped in sealed master cartons (according to each SKU pack multiple) or on Euro-pallets for large hotel and HoReCa shipments.', 8],
                ['Delivery', 'When is my tracking number provided?', 'As soon as your order moves to "Shipped", the carrier name, tracking number, and waybill number are added to your order card and sent to your e-mail.', 9],
                ['Wholesale', 'How do I get verified as a wholesale client?', 'Register as a legal entity, add your company details (legal name, EU VAT ID, IBAN, bank, BIC) in your account, and our manager will verify your company within 1 business day.', 10],
                ['Wholesale', 'How do volume discount tiers work?', 'Unit prices drop automatically as line quantity increases (for example, from 24 pcs, 96 pcs, or 500 pcs), and verified wholesale clients also receive their assigned price group discount.', 11],
                ['Wholesale', 'Do you supply hotel chains with custom branding?', 'Yes. We provide signature scent selection, custom labels, gift boxes, and lid engraving for European hotel chains, SPA networks, and corporate clients.', 12],
                ['Candle care', 'How long should I burn a candle on the first lighting?', 'Allow the wax pool to reach the edges of the vessel (typically 1.5–2 hours) on the first burn to prevent tunneling.', 13],
                ['Candle care', 'How should I trim the wick?', 'Trim the cotton or wooden wick to 4–5 mm before each lighting to ensure a clean, soot-free flame.', 14],
                ['Candle care', 'What safety rules apply to aromatic candles?', 'Never leave a burning candle unattended, keep away from drafts and flammable materials, and place on a heat-resistant surface.', 15],
            ];

            foreach ($faqs as [$section, $q, $a, $sort]) {
                Faq::create([
                    'section' => $section,
                    'question' => $q,
                    'answer' => $a,
                    'sort' => $sort,
                    'is_active' => true,
                ]);
            }
        }
    }
}
