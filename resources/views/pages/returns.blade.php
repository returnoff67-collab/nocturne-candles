@extends('layouts.app')
@section('title', __('messages.nav_returns') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <h1 class="font-serif text-4xl font-semibold">{{ __('messages.page_returns_title') }}</h1>
    <div class="bg-white border border-line rounded-2xl p-8 space-y-4 text-sm text-ink leading-relaxed">
        <h2 class="font-serif text-2xl font-semibold">{{ __('messages.page_returns_retail_title') }}</h2>
        <p>{{ __('messages.page_returns_retail_desc') }}</p>
        <h2 class="font-serif text-2xl font-semibold pt-4">{{ __('messages.page_returns_wholesale_title') }}</h2>
        <p>{{ __('messages.page_returns_wholesale_desc') }}</p>
        <p class="text-muted">{{ __('messages.page_returns_contact') }} <a href="mailto:{{ $company['email_orders'] }}" class="text-accent underline">{{ $company['email_orders'] }}</a>.</p>
    </div>
</div>
@endsection
