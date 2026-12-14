@props(['product', 'categorySlug' => null])
@php
    $catSlug = $categorySlug ?? $product->categories->first()?->slug ?? 'all';
    $defaultVariant = $product->activeVariants->first();
    $minRetail = $product->activeVariants->min('retail_price');
    $wholesalePrice = app(\App\Services\PricingService::class)->lowestWholesalePrice($product);
    $img1 = $product->primaryImageUrl('medium');
    $img2 = $product->secondaryImageUrl('medium');
    $inStock = $product->activeVariants->sum(fn($v) => $v->availableStock()) > 0;
@endphp
<div class="group bg-white border border-line rounded-2xl overflow-hidden flex flex-col hover:border-powder transition shadow-xs">
    <a href="{{ route('catalog.product', [$catSlug, $product->slug]) }}" class="relative aspect-square bg-surface overflow-hidden block">
        @if($img1)
            <img src="{{ $img1 }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover transition duration-500 {{ $img2 ? 'group-hover:opacity-0' : 'group-hover:scale-105' }}">
            @if($img2)
                <img src="{{ $img2 }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500">
            @endif
        @else
            <div class="w-full h-full flex items-center justify-center text-muted text-xs px-4 text-center">{{ __('messages.catalog_no_photo') }}</div>
        @endif

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if($product->is_hit)<span class="px-2.5 py-0.5 rounded-full bg-pale text-ink text-[11px] font-medium">{{ __('messages.catalog_product_badge_hit') }}</span>@endif
            @if($product->is_new)<span class="px-2.5 py-0.5 rounded-full bg-accent text-white text-[11px] font-medium">{{ __('messages.catalog_product_badge_new') }}</span>@endif
            @if(! $inStock)<span class="px-2.5 py-0.5 rounded-full bg-ink/80 text-white text-[11px] font-medium">{{ __('messages.catalog_product_badge_out') }}</span>@endif
        </div>
    </a>

    <div class="p-4 flex-1 flex flex-col">
        <div class="text-xs text-muted mb-1">{{ ucfirst($product->scent_family ?? __('messages.catalog_product_scent_default')) }}</div>
        <a href="{{ route('catalog.product', [$catSlug, $product->slug]) }}" class="font-serif text-lg font-semibold text-ink hover:text-accent transition line-clamp-2">
            {{ $product->name }}
        </a>
        @if($defaultVariant)
            <div class="text-xs text-muted mt-1">{{ $defaultVariant->displayLabel() }} · SKU {{ $defaultVariant->sku }}</div>
        @endif

        <div class="mt-auto pt-4 space-y-2">
            <div>
                @if($minRetail !== null)
                    <div class="text-base font-semibold text-ink">{{ number_format((float)$minRetail, 2) }} {{ $currency }}</div>
                @endif
                @if($wholesalePrice !== null)
                    <div class="text-xs font-medium text-accent">{{ __('messages.adv_wholesale_title', ['amount' => number_format($wholesalePrice, 2), 'currency' => $currency]) }}</div>
                @endif
            </div>

            @if($defaultVariant && $inStock)
                <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <input type="hidden" name="variant_id" value="{{ $defaultVariant->id }}">
                    <input type="number" name="qty" value="1" min="1" max="{{ max(1, $defaultVariant->availableStock()) }}" class="w-16 px-2 py-1.5 text-sm bg-surface border border-line rounded-xl text-center">
                    <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.catalog_product_add_cart') }}</button>
                </form>
            @endif
        </div>
    </div>
</div>
