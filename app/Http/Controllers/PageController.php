<?php

namespace App\Http\Controllers;

use App\Models\ClientLogo;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\PriceTier;
use App\Models\Setting;
use App\Services\InvoiceService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function wholesale(): View
    {
        $tiers = PriceTier::where('scope', PriceTier::SCOPE_GLOBAL)->orderBy('min_qty')->get();
        $minWholesale = Setting::get('min_wholesale_amount', 500);
        $faqs = Faq::where('is_active', true)->where('section', 'Wholesale')->orderBy('sort')->get();

        return view('pages.wholesale', compact('tiers', 'minWholesale', 'faqs'));
    }

    public function hotels(): View
    {
        $clientLogos = ClientLogo::where('is_active', true)->where('has_consent', true)->orderBy('sort')->get();

        return view('pages.hotels', compact('clientLogos'));
    }

    public function privateLabel(): View
    {
        return view('pages.private-label');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function delivery(): View
    {
        $methods = json_decode((string) Setting::get('delivery_methods', '[]'), true) ?: [];
        $freeThreshold = Setting::get('free_shipping_wholesale_threshold', 1500);
        $maxParcelWeight = (int) Setting::get('post_max_parcel_weight_kg', 29);

        return view('pages.delivery', compact('methods', 'freeThreshold', 'maxParcelWeight'));
    }

    public function payment(): View
    {
        $methods = json_decode((string) Setting::get('payment_methods', '[]'), true) ?: [];
        $paymentDays = Setting::get('invoice_payment_days', 5);

        return view('pages.payment', compact('methods', 'paymentDays'));
    }

    public function returns(): View
    {
        return view('pages.returns');
    }

    public function faq(): View
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort')->get()->groupBy('section');

        return view('pages.faq', compact('faqs'));
    }

    public function contacts(): View
    {
        $yandexMap = Setting::get('yandex_map_embed');

        return view('pages.contacts', compact('yandexMap'));
    }

    public function legal(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.legal', compact('page'));
    }

    public function blogIndex(): View
    {
        $posts = Post::where('is_published', true)->orderByDesc('published_at')->paginate(12);

        return view('pages.blog-index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.blog-show', compact('post'));
    }

    public function companyCardPdf(InvoiceService $invoiceService)
    {
        return $invoiceService->generateCompanyCardPdf()->download('company-card.pdf');
    }
}
