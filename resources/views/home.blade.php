@extends('layouts.app')

@section('title', $company['brand_name'] . ' — ' . __('messages.brand_tagline'))
@section('meta_description', __('messages.meta_description'))

@section('content')
    {{-- 1. Hero Slider (Section 6.2) --}}
    @php
        $fallbackHeroImages = ['products/glass-1.jpg', 'products/ceramics-1.jpg', 'products/gift-1.jpg'];
    @endphp
    <section class="relative bg-surface border-b border-line overflow-hidden" x-data="{ slide: 0, total: {{ max(1, $banners->count()) }} }">
        @foreach($banners as $idx => $banner)
            @php $heroImg = $banner->desktop_image ?: ($fallbackHeroImages[$idx] ?? 'products/glass-1.jpg'); @endphp
            <div x-show="slide === {{ $idx }}" x-transition.opacity class="relative">
                {{-- Full-bleed atmospheric candle photo backdrop with soft pale-pink wash --}}
                <img src="{{ asset('storage/' . $heroImg) }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover object-center opacity-35 scale-105 blur-[1px]">
                <div class="absolute inset-0 bg-gradient-to-r from-[#FFF9FA]/95 via-[#FFF9FA]/82 to-[#FBEFF2]/55"></div>

                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                        <div class="lg:col-span-7 space-y-6">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-pale/90 backdrop-blur-xs text-xs font-medium tracking-wide uppercase text-ink">
                                {{ __('messages.home_badge') }}
                            </span>
                            @if($idx === 0)
                                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold text-ink leading-tight">
                                    {{ $banner->title }}
                                </h1>
                            @else
                                <h2 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold text-ink leading-tight">
                                    {{ $banner->title }}
                                </h2>
                            @endif
                            @if($banner->subtitle)
                                <p class="text-base sm:text-lg text-ink/80 leading-relaxed max-w-2xl">
                                    {{ $banner->subtitle }}
                                </p>
                            @endif
                            <div class="flex flex-wrap gap-3 pt-2">
                                @if($banner->button_text)
                                    <a href="{{ $banner->button_url ?: route('catalog.index') }}" class="px-6 py-3.5 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition shadow-sm">
                                        {{ $banner->button_text }}
                                    </a>
                                @endif
                                @if($banner->secondary_button_text)
                                    <a href="{{ $banner->secondary_button_url ?: '#wholesale-request' }}" class="px-6 py-3.5 rounded-xl border border-powder bg-white/90 backdrop-blur-xs text-ink text-sm font-medium hover:bg-white transition">
                                        {{ $banner->secondary_button_text }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="lg:col-span-5">
                            <div class="relative aspect-4/3 rounded-2xl border border-white/80 shadow-lg overflow-hidden bg-surface">
                                <img src="{{ asset('storage/' . $heroImg) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#3B2F33]/75 via-[#3B2F33]/35 to-transparent p-5 text-white">
                                    <div class="font-serif text-xl font-semibold">{{ $company['brand_name'] }}</div>
                                    <p class="text-xs text-white/90 mt-0.5">{{ __('messages.home_no_image') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if($banners->count() > 1)
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 -mt-4 flex items-center gap-2">
                @foreach($banners as $idx => $banner)
                    <button @click="slide = {{ $idx }}" type="button" class="h-2 rounded-full transition-all" :class="slide === {{ $idx }} ? 'w-8 bg-accent' : 'w-2 bg-powder'" aria-label="{{ __('messages.home_slide_label') }} {{ $idx + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 2. Advantages Strip (4 icons) --}}
    <section class="border-b border-line bg-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
            <div class="flex items-start gap-3">
                <div class="p-2.5 rounded-xl bg-surface text-accent shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-ink">{{ __('messages.adv_natural_title') }}</div>
                    <div class="text-xs text-muted mt-0.5">{{ __('messages.adv_natural_desc') }}</div>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="p-2.5 rounded-xl bg-surface text-accent shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-ink">{{ __('messages.adv_wholesale_title', ['amount' => $minWholesale, 'currency' => $currency]) }}</div>
                    <div class="text-xs text-muted mt-0.5">{{ __('messages.adv_wholesale_desc') }}</div>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="p-2.5 rounded-xl bg-surface text-accent shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-ink">{{ __('messages.adv_invoice_title') }}</div>
                    <div class="text-xs text-muted mt-0.5">{{ __('messages.adv_invoice_desc') }}</div>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="p-2.5 rounded-xl bg-surface text-accent shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-ink">{{ __('messages.adv_delivery_title') }}</div>
                    <div class="text-xs text-muted mt-0.5">{{ __('messages.adv_delivery_desc') }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Categories --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-ink">{{ __('messages.home_cats_title') }}</h2>
                <p class="text-sm text-muted mt-1">{{ __('messages.home_cats_desc') }}</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-accent hover:text-accent-hover">{{ __('messages.home_view_all') }}</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($categories as $cat)
                <a href="{{ route('catalog.category', $cat->slug) }}" class="group bg-white border border-line rounded-2xl p-5 hover:border-powder transition flex flex-col justify-between">
                    <div>
                        <div class="aspect-16/10 rounded-xl bg-surface mb-4 overflow-hidden flex items-center justify-center">
                            @if($cat->image)
                                <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <span class="font-serif text-lg text-muted">{{ $cat->name }}</span>
                            @endif
                        </div>
                        <h3 class="font-serif text-xl font-semibold text-ink group-hover:text-accent transition">{{ $cat->name }}</h3>
                        <p class="text-xs text-muted mt-1 line-clamp-2">{{ $cat->description }}</p>
                    </div>
                    <div class="mt-4 text-xs font-medium text-accent">{{ __('messages.home_explore') }}</div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 4. Bestsellers / New Arrivals Tabs --}}
    @if($bestsellers->isNotEmpty() || $newArrivals->isNotEmpty())
    <section class="bg-surface/60 border-y border-line py-14" x-data="{ tab: '{{ $bestsellers->isNotEmpty() ? 'hits' : 'new' }}' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div class="flex items-center gap-3">
                    <button @click="tab = 'hits'" type="button" class="px-5 py-2.5 rounded-xl text-sm font-medium transition" :class="tab === 'hits' ? 'bg-accent text-white' : 'bg-white border border-line text-ink'">{{ __('messages.home_tab_hits') }}</button>
                    <button @click="tab = 'new'" type="button" class="px-5 py-2.5 rounded-xl text-sm font-medium transition" :class="tab === 'new' ? 'bg-accent text-white' : 'bg-white border border-line text-ink'">{{ __('messages.home_tab_new') }}</button>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-accent hover:text-accent-hover">{{ __('messages.home_full_catalog') }}</a>
            </div>
            <div x-show="tab === 'hits'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($bestsellers as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div x-show="tab === 'new'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($newArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 5. For Hotels and HoReCa Block --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-surface border border-powder rounded-2xl p-8 lg:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-block px-3 py-1 rounded-full bg-pale text-xs font-medium text-ink">{{ __('messages.home_segment_badge') }}</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-ink">{{ __('messages.home_hotels_title') }}</h2>
                <p class="text-sm sm:text-base text-muted leading-relaxed">
                    {{ __('messages.home_hotels_desc') }}
                </p>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-ink">
                    <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-accent"></span>{{ __('messages.home_hotels_li1') }}</li>
                    <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-accent"></span>{{ __('messages.home_hotels_li2') }}</li>
                    <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-accent"></span>{{ __('messages.home_hotels_li3') }}</li>
                    <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-accent"></span>{{ __('messages.home_hotels_li4') }}</li>
                </ul>
                <div class="pt-2">
                    <a href="{{ route('hotels') }}" class="inline-block px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.home_hotels_btn') }}</a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <div class="aspect-4/3 rounded-2xl bg-white border border-line p-8 flex flex-col justify-center items-center text-center space-y-3">
                    <div class="font-serif text-2xl text-ink">{{ __('messages.home_hospitality_title') }}</div>
                    <p class="text-xs text-muted">{{ __('messages.home_hospitality_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. How to Place a Wholesale Order (4 steps) --}}
    <section class="bg-white border-y border-line py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-ink text-center mb-10">{{ __('messages.home_howto_title') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['1', __('messages.home_howto_1_title'), __('messages.home_howto_1_desc')],
                    ['2', __('messages.home_howto_2_title'), __('messages.home_howto_2_desc')],
                    ['3', __('messages.home_howto_3_title'), __('messages.home_howto_3_desc')],
                    ['4', __('messages.home_howto_4_title'), __('messages.home_howto_4_desc')],
                ] as [$num, $title, $desc])
                    <div class="p-6 rounded-2xl bg-bg border border-line">
                        <div class="w-9 h-9 rounded-full bg-pale text-ink font-serif text-lg font-semibold flex items-center justify-center mb-4">{{ $num }}</div>
                        <h3 class="font-serif text-xl font-semibold mb-2">{{ $title }}</h3>
                        <p class="text-xs text-muted leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Wholesale Pricing Tiers Block --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-ink">{{ __('messages.home_tiers_title') }}</h2>
            <p class="text-sm text-muted mt-2">{{ __('messages.home_tiers_desc', ['min' => $minWholesale, 'currency' => $currency]) }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($tiers as $tier)
                <div class="bg-surface border border-powder rounded-2xl p-6 text-center">
                    <div class="text-xs uppercase tracking-wider text-muted mb-2">From {{ $tier->min_qty }} pcs</div>
                    <div class="font-serif text-4xl font-semibold text-accent mb-2">
                        @if($tier->discount_percent) −{{ rtrim(rtrim((string)$tier->discount_percent, '0'), '.') }}% @else {{ $tier->fixed_price }} {{ $currency }} @endif
                    </div>
                    <p class="text-xs text-muted">{{ __('messages.home_tiers_applied') }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 8. Our Clients (hidden if no consented logos per Section 6.2) --}}
    @if($clientLogos->isNotEmpty())
    <section class="border-t border-line bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-2xl font-semibold text-center mb-8">{{ __('messages.home_clients_title') }}</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-6 items-center">
                @foreach($clientLogos as $logo)
                    <div class="p-4 rounded-xl bg-bg border border-line flex items-center justify-center">
                        <img src="{{ asset('storage/' . $logo->logo_path) }}" alt="{{ $logo->name }}" class="max-h-10 object-contain">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 9. Reviews (hidden if no approved reviews per Section 6.2) --}}
    @if($reviews->isNotEmpty())
    <section class="border-t border-line bg-surface/50 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-semibold text-center mb-8">{{ __('messages.home_reviews_title') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($reviews as $review)
                    <div class="bg-white border border-line rounded-2xl p-6">
                        <div class="text-accent text-sm mb-2">{{ str_repeat('★', $review->rating) }}</div>
                        <p class="text-sm text-ink leading-relaxed mb-4">{{ $review->content }}</p>
                        <div class="text-xs font-semibold text-ink">{{ $review->author_name }}</div>
                        @if($review->author_company)<div class="text-xs text-muted">{{ $review->author_company }}</div>@endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 10. Request Wholesale Price List / Quotation Form --}}
    <section id="wholesale-request" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-white border border-powder rounded-2xl p-8 sm:p-10 shadow-xs">
            <h2 class="font-serif text-3xl font-semibold text-ink mb-2">{{ __('messages.home_req_title') }}</h2>
            <p class="text-sm text-muted mb-6">{{ __('messages.home_req_sub') }}</p>
            <form action="{{ route('leads.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                @csrf
                <input type="hidden" name="type" value="wholesale">
                <div>
                    <label class="block text-xs font-medium text-ink mb-1">{{ __('messages.home_company') }}</label>
                    <input type="text" name="company" value="{{ old('company') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line focus:outline-none focus:border-accent">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink mb-1">{{ __('messages.home_contact_person') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line focus:outline-none focus:border-accent">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink mb-1">{{ __('messages.home_e_mail') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line focus:outline-none focus:border-accent">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink mb-1">{{ __('messages.home_phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line focus:outline-none focus:border-accent">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink mb-1">{{ __('messages.home_business_type') }}</label>
                    <select name="business_type" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line focus:outline-none focus:border-accent">
                        <option value="hotel">{{ __('messages.home_bt_hotel') }}</option>
                        <option value="spa">{{ __('messages.home_bt_spa') }}</option>
                        <option value="restaurant">{{ __('messages.home_bt_restaurant') }}</option>
                        <option value="store">{{ __('messages.home_bt_store') }}</option>
                        <option value="corporate">{{ __('messages.home_bt_corporate') }}</option>
                        <option value="other">{{ __('messages.home_bt_other') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink mb-1">{{ __('messages.home_volume_label') }}</label>
                    <input type="text" name="volume" value="{{ old('volume') }}" placeholder="{{ __('messages.home_volume_ph') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line focus:outline-none focus:border-accent">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-ink mb-1">{{ __('messages.home_comment') }}</label>
                    <textarea name="message" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line focus:outline-none focus:border-accent">{{ old('message') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="flex items-start gap-2 text-xs text-muted">
                        <input type="checkbox" name="consent" value="1" required class="mt-0.5 accent-accent">
                        <span>{{ __('messages.page_privacy_consent', ['privacy' => route('legal.show', 'privacy')]) }}</span>
                    </label>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.home_send_request') }}</button>
                </div>
            </form>
        </div>
    </section>

    {{-- 11. Collapsible SEO Text --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12" x-data="{ open: false }">
        <div class="bg-surface/60 border border-line rounded-2xl p-6 text-sm text-muted leading-relaxed">
            <h2 class="font-serif text-xl font-semibold text-ink mb-2">{{ __('messages.home_seo_title', ['brand' => $company['brand_name']]) }}</h2>
            <p>{{ __('messages.home_seo_p1', ['brand' => $company['brand_name'], 'currency' => $currency]) }}</p>
            <div x-show="open" x-collapse x-cloak class="mt-3 space-y-2">
                <p>{{ __('messages.home_seo_p2') }}</p>
            </div>
            <button @click="open = !open" type="button" class="mt-3 text-xs font-medium text-accent hover:text-accent-hover" x-text="open ? '{{ __('messages.home_show_less') }}' : '{{ __('messages.home_read_more') }}'"></button>
        </div>
    </section>
@endsection
