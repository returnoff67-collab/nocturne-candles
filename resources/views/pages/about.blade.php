@extends('layouts.app')
@section('title', __('messages.nav_about_us') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6">
    <h1 class="font-serif text-4xl font-semibold">{{ __('messages.page_about_title', ['brand' => $company['brand_name']]) }}</h1>
    <p class="text-muted leading-relaxed">{{ __('messages.page_about_sub', ['legal' => $company['legal_name']]) }}</p>
    <div class="bg-white border border-line rounded-2xl p-6 text-sm space-y-2">
        <h2 class="font-serif text-2xl font-semibold mb-3">{{ __('messages.page_legal_info') }}</h2>
        <div><strong>{{ __('messages.page_legal_name') }}</strong> {{ $company['legal_name'] }}</div>
        <div><strong>{{ __('messages.tax_id') }}</strong> {{ $company['unp_inn'] }}</div>
        <div><strong>{{ __('messages.page_oked') }}</strong> {{ $company['oked'] }}</div>
        <div><strong>{{ __('messages.legal_address') }}</strong> {{ $company['legal_address'] }}</div>
        <div><strong>{{ __('messages.state_registration') }}</strong> {{ $company['registration_info'] }}</div>
        <div><strong>{{ __('messages.trade_register') }}</strong> {{ $company['trade_register_info'] }}</div>
    </div>
</div>
@endsection
