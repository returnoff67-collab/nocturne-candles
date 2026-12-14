<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(private readonly PricingService $pricing)
    {
    }

    public function index(Request $request, ?string $categorySlug = null): View
    {
        $category = $categorySlug
            ? Category::where('slug', $categorySlug)->where('is_active', true)->firstOrFail()
            : null;

        return $this->renderCatalog($request, $category, null);
    }

    public function collection(Request $request, string $collectionSlug): View
    {
        $collection = Collection::where('slug', $collectionSlug)->where('is_active', true)->firstOrFail();

        return $this->renderCatalog($request, null, $collection);
    }

    public function search(Request $request): View
    {
        return $this->renderCatalog($request, null, null, trim((string) $request->query('q', '')));
    }

    public function show(string $categorySlug, string $productSlug): View
    {
        $product = Product::where('slug', $productSlug)
            ->where('is_active', true)
            ->with(['activeVariants', 'categories', 'collection', 'media'])
            ->firstOrFail();

        $category = $product->categories->firstWhere('slug', $categorySlug) ?? $product->categories->first();
        $tiers = $this->pricing->getApplicableTiers($product);

        $similar = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->scent_family, fn ($q) => $q->where('scent_family', $product->scent_family))
            ->with(['activeVariants', 'categories', 'media'])
            ->limit(4)
            ->get();

        $alsoBought = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('is_hit', true)
            ->with(['activeVariants', 'categories', 'media'])
            ->limit(4)
            ->get();

        return view('catalog.show', compact('product', 'category', 'tiers', 'similar', 'alsoBought'));
    }

    private function renderCatalog(Request $request, ?Category $category, ?Collection $collection, string $search = ''): View
    {
        $query = Product::where('is_active', true)->with(['activeVariants', 'categories', 'media']);

        if ($category) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $category->id));
        }
        if ($collection) {
            $query->where('collection_id', $collection->id);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('scent_family', 'like', "%{$search}%")
                    ->orWhere('notes_top', 'like', "%{$search}%")
                    ->orWhere('notes_heart', 'like', "%{$search}%")
                    ->orWhere('notes_base', 'like', "%{$search}%")
                    ->orWhereHas('variants', fn ($vq) => $vq->where('sku', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('scent_family')) {
            $query->where('scent_family', $request->input('scent_family'));
        }
        if ($request->filled('wax_type')) {
            $query->where('wax_type', $request->input('wax_type'));
        }
        if ($request->filled('wick_type')) {
            $query->where('wick_type', $request->input('wick_type'));
        }
        if ($request->filled('container_type')) {
            $query->where('container_type', $request->input('container_type'));
        }
        if ($request->boolean('in_stock')) {
            $query->whereHas('activeVariants', fn ($q) => $q->whereRaw('(stock - reserved) > 0'));
        }
        if ($request->filled('price_min') || $request->filled('price_max')) {
            $min = $request->filled('price_min') ? (float) $request->input('price_min') : 0;
            $max = $request->filled('price_max') ? (float) $request->input('price_max') : 9999999;
            $query->whereHas('activeVariants', fn ($q) => $q->whereBetween('retail_price', [$min, $max]));
        }

        $sort = $request->input('sort', 'popular');
        match ($sort) {
            'price_asc' => $query->orderBy(
                ProductVariant::select('retail_price')
                    ->whereColumn('product_variants.product_id', 'products.id')
                    ->where('is_active', true)
                    ->orderBy('retail_price')
                    ->limit(1)
            ),
            'price_desc' => $query->orderByDesc(
                ProductVariant::select('retail_price')
                    ->whereColumn('product_variants.product_id', 'products.id')
                    ->where('is_active', true)
                    ->orderBy('retail_price')
                    ->limit(1)
            ),
            'newest' => $query->orderByDesc('is_new')->latest(),
            default => $query->orderByDesc('is_hit')->orderBy('sort'),
        };

        $products = $query->paginate(24)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort')->get();

        $filterOptions = [
            'scent_families' => Product::where('is_active', true)->whereNotNull('scent_family')->distinct()->pluck('scent_family'),
            'wax_types' => Product::where('is_active', true)->whereNotNull('wax_type')->distinct()->pluck('wax_type'),
            'wick_types' => Product::where('is_active', true)->whereNotNull('wick_type')->distinct()->pluck('wick_type'),
            'container_types' => Product::where('is_active', true)->whereNotNull('container_type')->distinct()->pluck('container_type'),
        ];

        return view('catalog.index', compact('products', 'category', 'collection', 'categories', 'filterOptions', 'search'));
    }
}
