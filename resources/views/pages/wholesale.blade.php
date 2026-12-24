@extends('layouts.app')
@section('title', __('messages.nav_wholesale') . ' — ' . $company['brand_name'])
@section('content')
<div class="bg-surface border-b border-line py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block px-3 py-1 rounded-full bg-pale text-xs font-medium mb-3">{{ __('messages.page_wholesale_badge') }}</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-ink max-w-3xl">
            {{ __('messages.page_wholesale_title') }}
        </h1>
        <p class="text-muted mt-4 max-w-2xl">{{ __('messages.page_wholesale_sub') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white border border-line rounded-2xl p-6">
            <div class="text-xs text-muted mb-1">{{ __('messages.page_min_wholesale') }}</div>
            <div class="font-serif text-3xl font-semibold text-accent">{{ $minWholesale }} {{ $currency }}</div>
            <p class="text-xs text-muted mt-2">{{ __('messages.page_min_wholesale_note') }}</p>
        </div>
        <div class="bg-white border border-line rounded-2xl p-6">
            <div class="text-xs text-muted mb-1">{{ __('messages.page_max_order') }}</div>
            <div class="font-serif text-3xl font-semibold text-ink">{{ __('messages.page_unlimited') }}</div>
            <p class="text-xs text-muted mt-2">{{ __('messages.page_max_order_note') }}</p>
        </div>
        <div class="bg-white border border-line rounded-2xl p-6">
            <div class="text-xs text-muted mb-1">{{ __('messages.page_pack_multiples') }}</div>
            <div class="font-serif text-3xl font-semibold text-ink">{{ __('messages.page_master_cartons') }}</div>
            <p class="text-xs text-muted mt-2">{{ __('messages.page_pack_note') }}</p>
        </div>
        <div class="bg-white border border-line rounded-2xl p-6">
            <div class="text-xs text-muted mb-1">{{ __('messages.page_verification_time') }}</div>
            <div class="font-serif text-3xl font-semibold text-ink">{{ __('messages.page_one_business_day') }}</div>
            <p class="text-xs text-muted mt-2">{{ __('messages.page_verification_note') }}</p>
        </div>
    </div>

    <div class="bg-white border border-line rounded-2xl p-8">
        <h2 class="font-serif text-2xl font-semibold mb-4">{{ __('messages.page_volume_tiers') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach($tiers as $tier)
                <div class="p-4 rounded-xl bg-surface border border-powder text-center">
                    <div class="text-xs text-muted">From {{ $tier->min_qty }} pcs</div>
                    <div class="font-serif text-3xl font-semibold text-accent mt-1">−{{ rtrim(rtrim((string)$tier->discount_percent, '0'), '.') }}%</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white border border-line rounded-2xl p-8 space-y-4">
            <h2 class="font-serif text-2xl font-semibold">{{ __('messages.page_how_to_title') }}</h2>
            <ol class="list-decimal list-inside space-y-2 text-sm text-muted">
                <li>{{ __('messages.page_how_to_1') }}</li>
                <li>{{ __('messages.page_how_to_2') }}</li>
                <li>{{ __('messages.page_how_to_3') }}</li>
                <li>{{ __('messages.page_how_to_4') }}</li>
            </ol>
            <div class="pt-3 flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.page_register_company') }}</a>
                <a href="{{ route('legal.show', 'wholesale-terms') }}" class="px-5 py-2.5 rounded-xl border border-line text-sm font-medium hover:bg-surface">{{ __('messages.page_supply_contract') }}</a>
                <a href="{{ route('company-card.pdf') }}" class="px-5 py-2.5 rounded-xl border border-line text-sm font-medium hover:bg-surface">{{ __('messages.page_company_card') }}</a>
            </div>
        </div>

        <div id="wholesale-request" class="bg-white border border-powder rounded-2xl p-8">
            <h2 class="font-serif text-2xl font-semibold mb-4">{{ __('messages.page_request_pricelist') }}</h2>
            <form action="{{ route('leads.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <input type="hidden" name="type" value="wholesale">
                <input type="text" name="company" required placeholder="{{ __('messages.page_company_name') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <input type="text" name="name" required placeholder="{{ __('messages.page_contact_person') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <input type="email" name="email" required placeholder="E-mail *" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <input type="text" name="phone" placeholder="Phone" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <input type="text" name="volume" placeholder="{{ __('messages.page_estimated_volume') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <label class="flex items-start gap-2 text-xs text-muted">
                    <input type="checkbox" name="consent" value="1" required class="mt-0.5 accent-accent">
                    <span>{!! __('messages.page_privacy_consent', ['privacy' => e(route('legal.show', 'privacy'))]) !!}</span>
                </label>
                <button type="submit" class="w-full py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.page_submit_wholesale') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
