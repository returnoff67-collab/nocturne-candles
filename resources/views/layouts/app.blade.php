<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($company['brand_name'] ?? '[BRAND]') . ' — ' . __('messages.brand_tagline'))</title>
    <meta name="description" content="@yield('meta_description', __('messages.meta_description'))">
    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', $company['brand_name'] ?? '[BRAND]')">
    <meta property="og:description" content="@yield('og_description', __('messages.og_description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "{{ $company['brand_name'] }}",
        "legalName": "{{ $company['legal_name'] }}",
        "url": "{{ url('/') }}",
        "email": "{{ $company['email_sales'] }}",
        "telephone": "{{ $company['phone'] }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ $company['legal_address'] }}"
        }
    }
    </script>
    @stack('head')
</head>
<body class="bg-bg text-ink antialiased min-h-screen flex flex-col" x-data="{ mobileMenu: false, catalogOpen: false }">

    {{-- Top Bar (Section 6.1) --}}
    <div class="bg-pale border-b border-line text-xs text-ink">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col md:flex-row md:items-center md:justify-between gap-1">
            <div class="font-medium tracking-wide">
                {{ __('messages.top_bar') }}
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-muted">
                <span>{{ $company['phone'] }}</span>
                <a href="mailto:{{ $company['email_sales'] }}" class="hover:text-accent transition">{{ $company['email_sales'] }}</a>
                <span class="hidden sm:inline">{{ $company['working_hours'] }}</span>
            </div>
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-40 bg-bg/95 backdrop-blur border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-4 py-3">
            <div class="flex items-center gap-3 shrink-0">
                <button @click="mobileMenu = !mobileMenu" type="button" class="lg:hidden p-2 rounded-xl border border-line text-ink hover:bg-surface" aria-label="{{ __('messages.menu') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
                <a href="{{ route('home') }}" class="flex items-center shrink-0" aria-label="{{ $company['brand_name'] }}">
                    <img src="{{ asset('storage/brand/logo.png') }}" alt="{{ $company['brand_name'] }}" class="h-9 w-auto object-contain mix-blend-multiply" style="height: 36px; width: auto; max-width: 165px;">
                </a>
            </div>

            <nav class="hidden lg:flex items-center gap-4 xl:gap-6 text-[13px] xl:text-sm font-medium whitespace-nowrap">
                <div class="relative shrink-0" @mouseenter="catalogOpen = true" @mouseleave="catalogOpen = false">
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1 py-2 whitespace-nowrap hover:text-accent transition">
                        {{ __('messages.nav_catalog') }}
                        <svg class="w-4 h-4 text-muted shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </a>
                    <div x-show="catalogOpen" x-transition.opacity x-cloak class="absolute left-0 top-full w-64 bg-white border border-line rounded-2xl shadow-lg p-3 space-y-1 whitespace-normal">
                        <a href="{{ route('catalog.index') }}" class="block px-3 py-2 rounded-xl text-sm font-medium hover:bg-surface">{{ __('messages.nav_all_products') }}</a>
                        @foreach($navCategories as $cat)
                            <a href="{{ route('catalog.category', $cat->slug) }}" class="block px-3 py-2 rounded-xl text-sm text-muted hover:text-ink hover:bg-surface">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('wholesale') }}" class="whitespace-nowrap hover:text-accent transition">{{ __('messages.nav_wholesale') }}</a>
                <a href="{{ route('hotels') }}" class="whitespace-nowrap hover:text-accent transition">{{ __('messages.nav_hotels') }}</a>
                <a href="{{ route('about') }}" class="whitespace-nowrap hover:text-accent transition">{{ __('messages.nav_about') }}</a>
                <a href="{{ route('delivery') }}" class="whitespace-nowrap hover:text-accent transition">{{ __('messages.nav_delivery') }}</a>
                <a href="{{ route('contacts') }}" class="whitespace-nowrap hover:text-accent transition">{{ __('messages.nav_contacts') }}</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <form action="{{ route('search') }}" method="GET" class="hidden md:flex items-center">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('messages.search_placeholder') }}" class="w-36 xl:w-48 px-3 py-1.5 text-sm bg-surface border border-line rounded-xl focus:outline-none focus:border-accent">
                </form>

                <a href="{{ auth()->check() ? route('account.wishlist') : route('login') }}" class="p-2 rounded-xl hover:bg-surface text-ink transition" title="{{ __('messages.wishlist_title') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                </a>

                <a href="{{ auth()->check() ? route('account.index') : route('login') }}" class="p-2 rounded-xl hover:bg-surface text-ink transition" title="{{ auth()->check() ? __('messages.account_title') : __('messages.signin_title') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                </a>

                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-surface border border-line hover:border-powder transition text-sm font-medium">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
                    <span>{{ $cartCount ?? 0 }}</span>
                </a>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-collapse x-cloak class="lg:hidden border-t border-line bg-bg px-4 py-4 space-y-3">
            <form action="{{ route('search') }}" method="GET">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search SKU, name, or scent..." class="w-full px-3 py-2 text-sm bg-surface border border-line rounded-xl">
            </form>
            <div class="grid grid-cols-1 gap-1 text-sm font-medium">
                <a href="{{ route('catalog.index') }}" class="py-2 px-3 rounded-xl hover:bg-surface">Catalog</a>
                <a href="{{ route('wholesale') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_wholesale') }}</a>
                <a href="{{ route('hotels') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_hotels') }}</a>
                <a href="{{ route('private-label') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_private_label') }}</a>
                <a href="{{ route('about') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_about_us') }}</a>
                <a href="{{ route('delivery') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_delivery') }}</a>
                <a href="{{ route('payment') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_payment') }}</a>
                <a href="{{ route('returns') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_returns') }}</a>
                <a href="{{ route('faq') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_faq') }}</a>
                <a href="{{ route('contacts') }}" class="py-2 px-3 rounded-xl hover:bg-surface">{{ __('messages.nav_contacts') }}</a>
            </div>
        </div>
    </header>

    {{-- Verification reminder banner for unverified authenticated users (Section 9.2) --}}
    @auth
        @if(! auth()->user()->hasVerifiedEmail())
            <div class="bg-pale border-b border-powder text-ink text-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-2">
                    <span>{{ __('messages.verify_banner', ['email' => auth()->user()->email]) }}</strong></span>
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1 rounded-lg bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.resend_confirmation') }}</button>
                    </form>
                </div>
            </div>
        @endif
    @endauth

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="p-4 rounded-xl bg-success/10 border border-success/30 text-ink text-sm">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="p-4 rounded-xl bg-danger/10 border border-danger/30 text-danger text-sm">{{ session('error') }}</div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer (Section 6.1) --}}
    <footer class="bg-surface border-t border-line mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
            <div>
                <div class="font-serif text-2xl font-semibold text-ink mb-3">{{ $company['brand_name'] }}</div>
                <p class="text-muted leading-relaxed">{{ __('messages.footer_about') }}</p>
            </div>
            <div>
                <h4 class="font-serif text-lg font-semibold mb-3">{{ __('messages.footer_for_buyers') }}</h4>
                <ul class="space-y-2 text-muted">
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-accent">{{ __('messages.nav_catalog') }}</a></li>
                    <li><a href="{{ route('delivery') }}" class="hover:text-accent">{{ __('messages.nav_delivery') }}</a></li>
                    <li><a href="{{ route('payment') }}" class="hover:text-accent">{{ __('messages.nav_payment') }}</a></li>
                    <li><a href="{{ route('returns') }}" class="hover:text-accent">{{ __('messages.nav_returns') }}</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-accent">{{ __('messages.nav_faq') }}</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-accent">{{ __('messages.nav_blog') }}</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-serif text-lg font-semibold mb-3">{{ __('messages.footer_for_wholesale') }}</h4>
                <ul class="space-y-2 text-muted">
                    <li><a href="{{ route('wholesale') }}" class="hover:text-accent">{{ __('messages.page_how_to_title') }}</a></li>
                    <li><a href="{{ route('hotels') }}" class="hover:text-accent">{{ __('messages.nav_hotels') }}</a></li>
                    <li><a href="{{ route('private-label') }}" class="hover:text-accent">{{ __('messages.nav_private_label') }}</a></li>
                    <li><a href="{{ auth()->check() ? route('account.pricelist') : route('login') }}" class="hover:text-accent">{{ __('messages.footer_download_pricelist') }}</a></li>
                    <li><a href="{{ route('company-card.pdf') }}" class="hover:text-accent">{{ __('messages.footer_company_card') }}</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-serif text-lg font-semibold mb-3">{{ __('messages.footer_contacts') }}</h4>
                <ul class="space-y-2 text-muted">
                    <li>{{ $company['legal_address'] }}</li>
                    <li>{{ __('messages.footer_tel') }} {{ $company['phone'] }}</li>
                    <li>{{ __('messages.footer_wholesale') }} <a href="mailto:{{ $company['email_sales'] }}" class="hover:text-accent">{{ $company['email_sales'] }}</a></li>
                    <li>{{ __('messages.footer_orders') }} <a href="mailto:{{ $company['email_orders'] }}" class="hover:text-accent">{{ $company['email_orders'] }}</a></li>
                    <li>{{ __('messages.footer_general') }} <a href="mailto:{{ $company['email_info'] }}" class="hover:text-accent">{{ $company['email_info'] }}</a></li>
                    <li>{{ $company['working_hours'] }}</li>
                </ul>
            </div>
        </div>

        {{-- Mandatory Legal Bottom Line (Section 6.1 & 15.1) --}}
        <div class="border-t border-line bg-pale/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-xs text-muted space-y-2">
                <div class="flex flex-wrap gap-x-4 gap-y-1">
                    <span><strong class="text-ink">{{ $company['legal_name'] }}</strong></span>
                    <span>{{ __('messages.tax_id') }} {{ $company['unp_inn'] }}</span>
                    <span>{{ __('messages.legal_address') }} {{ $company['legal_address'] }}</span>
                    <span>{{ __('messages.state_registration') }} {{ $company['registration_info'] }}</span>
                    <span>{{ __('messages.trade_register') }} {{ $company['trade_register_info'] }}</span>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                    <div class="flex flex-wrap gap-x-4 gap-y-1">
                        <a href="{{ route('legal.show', 'offer') }}" class="hover:text-ink underline">{{ __('messages.legal_offer') }}</a>
                        <a href="{{ route('legal.show', 'wholesale-terms') }}" class="hover:text-ink underline">{{ __('messages.legal_wholesale_terms') }}</a>
                        <a href="{{ route('legal.show', 'privacy') }}" class="hover:text-ink underline">{{ __('messages.legal_privacy') }}</a>
                        <a href="{{ route('legal.show', 'cookies') }}" class="hover:text-ink underline">{{ __('messages.legal_cookies') }}</a>
                        <span>{{ __('messages.complaint_book') }} {{ $company['complaint_book_info'] }}</span>
                    </div>
                    <div>© {{ date('Y') }} {{ $company['brand_name'] }} ({{ $company['domain'] }})</div>
                </div>
            </div>
        </div>
    </footer>

    {{-- Cookie Banner (Section 6.1 & 16) --}}
    <div x-data="{
        show: !localStorage.getItem('cookie_consent'),
        configure: false,
        analytics: true,
        acceptAll() {
            localStorage.setItem('cookie_consent', JSON.stringify({essential: true, analytics: true}));
            this.show = false;
        },
        savePrefs() {
            localStorage.setItem('cookie_consent', JSON.stringify({essential: true, analytics: this.analytics}));
            this.show = false;
        }
    }" x-show="show" x-cloak class="fixed bottom-4 left-4 right-4 md:left-auto md:right-6 md:max-w-md z-50 bg-white border border-powder rounded-2xl shadow-xl p-5 text-sm">
        <div class="font-serif text-lg font-semibold mb-1">{{ __('messages.cookie_title') }}</div>
        <p class="text-muted text-xs leading-relaxed mb-3">
            {{ __('messages.cookie_text') }}
            <a href="{{ route('legal.show', 'cookies') }}" class="underline text-accent">{{ __('messages.cookie_read') }}</a>.
        </p>
        <div x-show="configure" class="mb-3 p-3 rounded-xl bg-surface space-y-2 text-xs">
            <label class="flex items-center gap-2"><input type="checkbox" checked disabled class="accent-accent"> {{ __('messages.cookie_essential') }}</label>
            <label class="flex items-center gap-2"><input type="checkbox" x-model="analytics" class="accent-accent"> {{ __('messages.cookie_analytics') }}</label>
        </div>
        <div class="flex flex-wrap gap-2">
            <button @click="acceptAll()" type="button" class="px-4 py-2 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.cookie_accept') }}</button>
            <button @click="configure ? savePrefs() : (configure = true)" type="button" class="px-4 py-2 rounded-xl border border-line text-ink text-xs font-medium hover:bg-surface transition" x-text="configure ? '{{ __('messages.cookie_save_prefs') }}' : '{{ __('messages.cookie_configure') }}'"></button>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
