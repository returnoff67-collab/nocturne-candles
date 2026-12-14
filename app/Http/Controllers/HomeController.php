<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\ClientLogo;
use App\Models\PriceTier;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderBy('sort')
            ->get();

        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort')
            ->get();

        $bestsellers = Product::where('is_active', true)
            ->where('is_hit', true)
            ->with(['activeVariants', 'categories', 'media'])
            ->orderBy('sort')
            ->limit(8)
            ->get();

        $newArrivals = Product::where('is_active', true)
            ->where('is_new', true)
            ->with(['activeVariants', 'categories', 'media'])
            ->latest()
            ->limit(8)
            ->get();

        $tiers = PriceTier::where('scope', PriceTier::SCOPE_GLOBAL)->orderBy('min_qty')->get();

        // Section 6.2: Client logos only if real and with consent
        $clientLogos = ClientLogo::where('is_active', true)->where('has_consent', true)->orderBy('sort')->get();

        // Section 6.2: Reviews only if real and approved
        $reviews = Review::where('is_approved', true)->orderBy('sort')->limit(6)->get();

        $minWholesale = Setting::get('min_wholesale_amount', 500);

        return view('home', compact(
            'banners',
            'categories',
            'bestsellers',
            'newArrivals',
            'tiers',
            'clientLogos',
            'reviews',
            'minWholesale'
        ));
    }
}
