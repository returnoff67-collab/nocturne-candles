@extends('layouts.app')
@section('title', __('messages.nav_payment') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <h1 class="font-serif text-4xl font-semibold">{{ __('messages.page_payment_title') }}</h1>
    <p class="text-muted">{!! __('messages.page_payment_sub', ['currency' => e($currency), 'days' => e($paymentDays)]) !!}</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($methods as $m)
            <div class="bg-white border border-line rounded-2xl p-6 {{ empty($m['enabled']) ? 'opacity-60' : '' }}">
                <h2 class="font-serif text-xl font-semibold mb-2">{{ $m['name'] }}</h2>
                <p class="text-sm text-muted">{{ $m['description'] }}</p>
                @if(empty($m['enabled']))
                    <span class="inline-block mt-3 px-2.5 py-0.5 rounded-full bg-pale text-xs">{{ __('messages.page_payment_coming') }}</span>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
