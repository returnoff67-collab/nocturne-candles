@extends('layouts.app')

@section('title', ($category?->seo_title ?: $category?->name ?: $collection?->name ?: 'Catalog') . ' — ' . $company['brand_name'])
@section('meta_description', $category?->seo_description ?: $collection?->seo_description ?: __('messages.meta_description'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumbs --}}
    <nav class="text-xs text-muted mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-accent">{{ __('messages.breadcrumb_home') }}</a>
        <span>/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-accent">{{ __('messages.breadcrumb_catalog') }}</a>
        @if($category)
            <span>/</span>
            <span class="text-ink">{{ $category->name }}</span>
        @elseif($collection)
            <span>/</span>
            <span class="text-ink">{{ $collection->name }}</span>
        @endif
    </nav>

    <div class="mb-8">
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-ink">
            @if($search !== '')
                {{ __('messages.catalog_search_results', ['q' => $search]) }}
            @elseif($category)
                {{ $category->name }}
            @elseif($collection)
                {{ $collection->name }}
            @else
                {{ __('messages.catalog_all') }}
            @endif
        </h1>
        @if($category?->description)
            <p class="text-sm text-muted mt-2 max-w-3xl">{{ $category->description }}</p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Filters Sidebar --}}
        <aside class="lg:col-span-3 space-y-6">
            <form method="GET" action="{{ url()->current() }}" class="bg-white border border-line rounded-2xl p-5 space-y-4 text-sm">
                @if($search !== '')<input type="hidden" name="q" value="{{ $search }}">@endif
                <div class="font-serif text-xl font-semibold">{{ __('messages.catalog_filters') }}</div>

                <div>
                    <label class="block text-xs font-medium text-muted mb-1">{{ __('messages.catalog_scent_family') }}</label>
                    <select name="scent_family" class="w-full px-3 py-2 rounded-xl bg-bg border border-line text-sm">
                        <option value="">{{ __('messages.catalog_all_scents') }}</option>
                        @foreach($filterOptions['scent_families'] as $val)
                            <option value="{{ $val }}" @selected(request('scent_family') === $val)>{{ ucfirst($val) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-muted mb-1">{{ __('messages.catalog_wax_type') }}</label>
                    <select name="wax_type" class="w-full px-3 py-2 rounded-xl bg-bg border border-line text-sm">
                        <option value="">{{ __('messages.catalog_all_wax') }}</option>
                        @foreach($filterOptions['wax_types'] as $val)
                            <option value="{{ $val }}" @selected(request('wax_type') === $val)>{{ ucfirst($val) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-muted mb-1">{{ __('messages.catalog_wick_type') }}</label>
                    <select name="wick_type" class="w-full px-3 py-2 rounded-xl bg-bg border border-line text-sm">
                        <option value="">{{ __('messages.catalog_all_wicks') }}</option>
                        @foreach($filterOptions['wick_types'] as $val)
                            <option value="{{ $val }}" @selected(request('wick_type') === $val)>{{ ucfirst($val) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-muted mb-1">{{ __('messages.catalog_container_type') }}</label>
                    <select name="container_type" class="w-full px-3 py-2 rounded-xl bg-bg border border-line text-sm">
                        <option value="">{{ __('messages.catalog_all_containers') }}</option>
                        @foreach($filterOptions['container_types'] as $val)
                            <option value="{{ $val }}" @selected(request('container_type') === $val)>{{ ucfirst($val) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-muted mb-1">{{ __('messages.catalog_price_from') }}</label>
                        <input type="number" step="0.01" name="price_min" value="{{ request('price_min') }}" class="w-full px-3 py-2 rounded-xl bg-bg border border-line text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-muted mb-1">{{ __('messages.catalog_price_to') }}</label>
                        <input type="number" step="0.01" name="price_max" value="{{ request('price_max') }}" class="w-full px-3 py-2 rounded-xl bg-bg border border-line text-sm">
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="accent-accent">
                    <span>{{ __('messages.catalog_in_stock_only') }}</span>
                </label>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.catalog_apply') }}</button>
                    <a href="{{ url()->current() }}" class="px-4 py-2.5 rounded-xl border border-line text-xs font-medium hover:bg-surface">{{ __('messages.catalog_reset') }}</a>
                </div>
            </form>

            <div class="bg-white border border-line rounded-2xl p-5">
                <div class="font-serif text-lg font-semibold mb-3">{{ __('messages.catalog_categories') }}</div>
                <ul class="space-y-2 text-sm">
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('catalog.category', $cat->slug) }}" class="block py-1 {{ $category?->id === $cat->id ? 'text-accent font-semibold' : 'text-muted hover:text-ink' }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        {{-- Product Grid --}}
        <div class="lg:col-span-9">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-line text-sm">
                <div class="text-muted">{{ __('messages.catalog_showing', ['count' => $products->total()]) }}</div>
                <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
                    @foreach(request()->except('sort', 'page') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <label class="text-xs text-muted">{{ __('messages.catalog_sort') }}</label>
                    <select name="sort" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-white border border-line text-sm">
                        <option value="popular" @selected(request('sort', 'popular') === 'popular')>{{ __('messages.catalog_sort_popular') }}</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('messages.catalog_sort_price_asc') }}</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('messages.catalog_sort_price_desc') }}</option>
                        <option value="newest" @selected(request('sort') === 'newest')>{{ __('messages.catalog_sort_newest') }}</option>
                    </select>
                </form>
            </div>

            @if($products->isEmpty())
                <div class="bg-white border border-line rounded-2xl p-12 text-center">
                    <h3 class="font-serif text-2xl font-semibold mb-2">{{ __('messages.catalog_no_products_title') }}</h3>
                    <p class="text-sm text-muted mb-4">{{ __('messages.catalog_no_products_desc') }}</p>
                    <a href="{{ route('wholesale') }}" class="inline-block px-5 py-2.5 rounded-xl bg-accent text-white text-sm font-medium">{{ __('messages.catalog_no_products_btn') }}</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <x-product-card :product="$product" :categorySlug="$category?->slug" />
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
