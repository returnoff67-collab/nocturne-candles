@extends('layouts.app')

@section('title', ($product->seo_title ?: $product->name) . ' — ' . $company['brand_name'])
@section('meta_description', $product->seo_description ?: strip_tags((string)$product->description))

@section('content')
@php
    $variants = $product->activeVariants;
    $mediaItems = $product->getMedia('gallery');
    $pricingService = app(\App\Services\PricingService::class);
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
    selectedId: {{ $variants->first()?->id ?? 'null' }},
    qty: 1,
    tab: 'desc',
    variants: {{ Js::from($variants->map(fn($v) => [
        'id' => $v->id,
        'sku' => $v->sku,
        'label' => $v->displayLabel(),
        'retail_price' => (float) $v->retail_price,
        'pack_qty' => (int) $v->pack_qty,
        'min_wholesale_qty' => (int) $v->min_wholesale_qty,
        'stock' => $v->availableStock(),
        'attributes' => $v->attributes ?? [],
    ])) }},
    get current() { return this.variants.find(v => v.id === this.selectedId) || this.variants[0] || null; }
}">
    <nav class="text-xs text-muted mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-accent">{{ __('messages.breadcrumb_home') }}</a>
        <span>/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-accent">{{ __('messages.breadcrumb_catalog') }}</a>
        @if($category)
            <span>/</span>
            <a href="{{ route('catalog.category', $category->slug) }}" class="hover:text-accent">{{ $category->name }}</a>
        @endif
        <span>/</span>
        <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {{-- Gallery --}}
        <div class="lg:col-span-6 space-y-3" x-data="{ activeImg: '{{ $mediaItems->first() ? $product->mediaUrl($mediaItems->first(), 'large') : '' }}' }">
            <div class="aspect-square bg-surface border border-line rounded-2xl overflow-hidden flex items-center justify-center">
                <template x-if="activeImg">
                    <img :src="activeImg" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </template>
                <template x-if="!activeImg">
                    <div class="text-sm text-muted">{{ __('messages.catalog_no_photo') }}</div>
                </template>
            </div>
            @if($mediaItems->count() > 1)
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                    @foreach($mediaItems as $m)
                        <button @click="activeImg = '{{ $product->mediaUrl($m, 'large') }}'" type="button" class="aspect-square rounded-xl overflow-hidden border border-line hover:border-accent">
                            <img src="{{ $product->mediaUrl($m, 'thumb') }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info & Pricing --}}
        <div class="lg:col-span-6 space-y-6">
            <div>
                <div class="text-xs text-muted uppercase tracking-wider mb-1">{{ ucfirst($product->scent_family ?? __('messages.brand_tagline')) }}</div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-ink">{{ $product->name }}</h1>
                <div class="text-xs text-muted mt-2 flex flex-wrap gap-4">
                    <span>{{ __('messages.catalog_product_sku') }} <strong class="text-ink" x-text="current?.sku || '—'"></strong></span>
                    <span x-show="current && current.stock > 0" class="text-success font-medium">{!! __('messages.catalog_product_in_stock', ['n' => '<span x-text="current?.stock"></span>']) !!}</span>
                    <span x-show="!current || current.stock <= 0" class="text-danger font-medium">{{ __('messages.catalog_product_out_of_stock') }}</span>
                </div>
            </div>

            @if($variants->count() > 1)
                <div>
                    <div class="text-xs font-medium text-muted mb-2">{{ __('messages.catalog_product_variant') }}</div>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="v in variants" :key="v.id">
                            <button @click="selectedId = v.id" type="button" class="px-3.5 py-2 rounded-xl text-xs font-medium border transition" :class="selectedId === v.id ? 'bg-accent text-white border-accent' : 'bg-white border-line text-ink hover:bg-surface'" x-text="v.label"></button>
                        </template>
                    </div>
                </div>
            @endif

            {{-- Prices & Wholesale Tiers Table --}}
            <div class="bg-surface border border-powder rounded-2xl p-5 space-y-4">
                <div class="flex items-baseline justify-between">
                    <div>
                        <div class="text-xs text-muted">{{ __('messages.catalog_product_retail') }}</div>
                        <div class="text-2xl font-semibold text-ink"><span x-text="current ? current.retail_price.toFixed(2) : '0.00'"></span> {{ $currency }}</div>
                    </div>
                    @auth
                        @if(auth()->user()->isVerifiedWholesale() && auth()->user()->priceGroup)
                            <div class="text-right">
                                <span class="px-2.5 py-1 rounded-full bg-pale text-xs font-medium text-ink">
                                    {{ __('messages.catalog_product_your_group', ['name' => auth()->user()->priceGroup->name, 'pct' => auth()->user()->priceGroup->discount_percent]) }}
                                </span>
                            </div>
                        @endif
                    @endauth
                </div>

                @if($tiers->isNotEmpty())
                    <div class="border-t border-line pt-3">
                        <div class="text-xs font-semibold text-ink mb-2">{{ __('messages.catalog_product_wholesale_pricing') }}</div>
                        <div class="grid grid-cols-3 gap-2 text-xs">
                            @foreach($tiers as $tier)
                                <div class="bg-white border border-line rounded-xl p-2.5 text-center">
                                    <div class="text-muted">{{ __('messages.catalog_product_from_pcs', ['n' => $tier->min_qty]) }}</div>
                                    <div class="font-semibold text-accent mt-0.5">
                                        @if($tier->discount_percent) −{{ rtrim(rtrim((string)$tier->discount_percent, '0'), '.') }}% @else {{ $tier->fixed_price }} {{ $currency }} @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Add to Cart --}}
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="variant_id" :value="selectedId">
                <div class="flex items-center gap-3">
                    <div class="flex items-center border border-line rounded-xl bg-white">
                        <button @click="qty = Math.max(1, qty - 1)" type="button" class="px-3 py-2.5 text-ink hover:bg-surface rounded-l-xl">−</button>
                        <input type="number" name="qty" x-model.number="qty" min="1" class="w-16 text-center text-sm py-2.5 focus:outline-none">
                        <button @click="qty = qty + 1" type="button" class="px-3 py-2.5 text-ink hover:bg-surface rounded-r-xl">+</button>
                    </div>
                    <button type="submit" class="flex-1 px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.catalog_product_add') }}</button>
                </div>
                <div class="text-xs text-muted" x-show="current && current.pack_qty > 1">
                    {!! __('messages.catalog_product_pack_multiple', ['n' => '<strong class="text-ink" x-text="current?.pack_qty"></strong>']) !!}
                </div>
            </form>

            <div class="flex flex-wrap gap-3">
                @auth
                    <form action="{{ route('account.wishlist.toggle') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="px-4 py-2 rounded-xl border border-line text-xs font-medium hover:bg-surface transition">{{ __('messages.catalog_product_save_wishlist') }}</button>
                    </form>
                @endauth
                <a href="{{ route('wholesale') }}#wholesale-request" class="px-4 py-2 rounded-xl border border-line text-xs font-medium hover:bg-surface transition">{{ __('messages.catalog_product_quote_large') }}</a>
            </div>
        </div>
    </div>

    {{-- 6 Tabs (Section 6.4) --}}
    <div class="mt-14 bg-white border border-line rounded-2xl p-6 sm:p-8">
        <div class="flex flex-wrap gap-2 border-b border-line pb-4 mb-6 text-sm">
            @foreach([
                'desc' => __('messages.catalog_product_tab_desc'),
                'scent' => __('messages.catalog_product_tab_scent'),
                'specs' => __('messages.catalog_product_tab_specs'),
                'safety' => __('messages.catalog_product_tab_safety'),
                'delivery' => __('messages.catalog_product_tab_delivery'),
                'docs' => __('messages.catalog_product_tab_docs'),
            ] as $key => $label)
                <button @click="tab = '{{ $key }}'" type="button" class="px-4 py-2 rounded-xl font-medium transition" :class="tab === '{{ $key }}' ? 'bg-accent text-white' : 'text-muted hover:bg-surface'">{{ $label }}</button>
            @endforeach
        </div>

        <div x-show="tab === 'desc'" class="prose max-w-none text-sm text-ink leading-relaxed">{!! nl2br(e($product->description)) !!}</div>
        <div x-show="tab === 'scent'" x-cloak class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="p-4 rounded-xl bg-surface"><div class="text-xs text-muted mb-1">{{ __('messages.catalog_product_top_notes') }}</div><div class="font-medium">{{ $product->notes_top ?: '—' }}</div></div>
            <div class="p-4 rounded-xl bg-surface"><div class="text-xs text-muted mb-1">{{ __('messages.catalog_product_heart_notes') }}</div><div class="font-medium">{{ $product->notes_heart ?: '—' }}</div></div>
            <div class="p-4 rounded-xl bg-surface"><div class="text-xs text-muted mb-1">{{ __('messages.catalog_product_base_notes') }}</div><div class="font-medium">{{ $product->notes_base ?: '—' }}</div></div>
        </div>
        <div x-show="tab === 'specs'" x-cloak class="text-sm">
            <table class="w-full border-collapse">
                <tr class="border-b border-line"><td class="py-2.5 text-muted w-1/3">{{ __('messages.catalog_product_wax_type') }}</td><td class="py-2.5">{{ $product->wax_type ?: '—' }}</td></tr>
                <tr class="border-b border-line"><td class="py-2.5 text-muted">{{ __('messages.catalog_product_wick') }}</td><td class="py-2.5">{{ $product->wick_type ?: '—' }}</td></tr>
                <tr class="border-b border-line"><td class="py-2.5 text-muted">{{ __('messages.catalog_product_container') }}</td><td class="py-2.5">{{ $product->container_type ?: '—' }}</td></tr>
                <tr class="border-b border-line"><td class="py-2.5 text-muted">{{ __('messages.catalog_product_country') }}</td><td class="py-2.5">{{ collect([$product->country, $product->manufacturer])->filter()->implode(' / ') ?: '—' }}</td></tr>
            </table>
        </div>
        <div x-show="tab === 'safety'" x-cloak class="text-sm text-ink leading-relaxed">
            {{ $product->safety_text ?: __('messages.catalog_product_safety_default') }}
        </div>
        <div x-show="tab === 'delivery'" x-cloak class="text-sm text-muted space-y-2">
            <p>{{ __('messages.catalog_product_delivery_desc1') }}</p>
            <p>{{ __('messages.catalog_product_delivery_desc2') }} <a href="{{ route('delivery') }}" class="text-accent underline">{{ __('messages.catalog_product_delivery_details') }}</a> · <a href="{{ route('payment') }}" class="text-accent underline">{{ __('messages.catalog_product_payment_details') }}</a></p>
        </div>
        <div x-show="tab === 'docs'" x-cloak class="text-sm text-muted">
            @if($product->certificate_path)
                <a href="{{ asset('storage/' . $product->certificate_path) }}" target="_blank" class="text-accent underline">{{ __('messages.catalog_product_download_cert') }}</a>
            @else
                {{ __('messages.catalog_product_cert_note') }}
            @endif
        </div>
    </div>

    @if($similar->isNotEmpty())
        <section class="mt-14">
            <h2 class="font-serif text-2xl font-semibold mb-6">{{ __('messages.catalog_product_similar_title') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($similar as $item)<x-product-card :product="$item" />@endforeach
            </div>
        </section>
    @endif
</div>
@endsection
