@extends('layouts.app')
@section('title', __('messages.footer_contacts') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <h1 class="font-serif text-4xl font-semibold">{{ __('messages.page_contacts_title') }}</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white border border-line rounded-2xl p-8 space-y-4 text-sm">
            <h2 class="font-serif text-2xl font-semibold">{{ __('messages.page_contacts_info') }}</h2>
            <div><strong>{{ __('messages.page_office_address') }}</strong> {{ $company['postal_address'] }}</div>
            <div><strong>{{ __('messages.page_phones') }}</strong> {{ $company['phone'] }}</div>
            <div><strong>{{ __('messages.page_wholesale_dept') }}</strong> <a href="mailto:{{ $company['email_sales'] }}" class="text-accent underline">{{ $company['email_sales'] }}</a></div>
            <div><strong>{{ __('messages.page_orders_dept') }}</strong> <a href="mailto:{{ $company['email_orders'] }}" class="text-accent underline">{{ $company['email_orders'] }}</a></div>
            <div><strong>{{ __('messages.page_general_inquiries') }}</strong> <a href="mailto:{{ $company['email_info'] }}" class="text-accent underline">{{ $company['email_info'] }}</a></div>
            <div><strong>{{ __('messages.page_working_hours') }}</strong> {{ $company['working_hours'] }}</div>

            <div class="pt-4 border-t border-line space-y-1.5">
                <h3 class="font-serif text-xl font-semibold mb-2">{{ __('messages.page_company_details') }}</h3>
                <div><strong>{{ __('messages.page_legal_name') }}</strong> {{ $company['legal_name'] }}</div>
                <div><strong>{{ __('messages.tax_id') }}</strong> {{ $company['unp_inn'] }}</div>
                <div><strong>{{ __('messages.legal_address') }}</strong> {{ $company['legal_address'] }}</div>
                <div><strong>{{ __('messages.acc_iban') }}</strong> {{ $company['iban'] }}</div>
                <div><strong>{{ __('messages.page_bank') }}</strong> {{ $company['bank_name'] }} (BIC: {{ $company['bic'] }})</div>
                <div><strong>{{ __('messages.trade_register') }}</strong> {{ $company['trade_register_info'] }}</div>
                <div class="pt-3">
                    <a href="{{ route('company-card.pdf') }}" class="inline-block px-5 py-2.5 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.page_download_company_card') }}</a>
                </div>
            </div>
        </div>

        <div class="bg-white border border-powder rounded-2xl p-8">
            <h2 class="font-serif text-2xl font-semibold mb-4">{{ __('messages.page_send_message') }}</h2>
            <form action="{{ route('leads.store') }}" method="POST" class="space-y-4 text-sm">
                @csrf
                <input type="hidden" name="type" value="contact">
                <input type="text" name="name" required placeholder="{{ __('messages.page_your_name') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <input type="email" name="email" required placeholder="E-mail *" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <input type="text" name="phone" placeholder="Phone" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                <textarea name="message" rows="4" required placeholder="{{ __('messages.page_your_message') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line"></textarea>
                <label class="flex items-start gap-2 text-xs text-muted">
                    <input type="checkbox" name="consent" value="1" required class="mt-0.5 accent-accent">
                    <span>{!! __('messages.page_privacy_consent', ['privacy' => e(route('legal.show', 'privacy'))]) !!}</span>
                </label>
                <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.page_send_btn') }}</button>
            </form>
        </div>
    </div>

    @if($yandexMap)
        <div class="rounded-2xl overflow-hidden border border-line">{!! $yandexMap !!}</div>
    @endif
</div>
@endsection
