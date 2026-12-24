@extends('layouts.app')
@section('title', __('messages.checkout_success_title', ['number' => $order->number]) . ' — ' . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-16">
    <div class="bg-white border border-powder rounded-2xl p-8 sm:p-10 text-center space-y-5">
        <div class="w-14 h-14 rounded-full bg-success/15 text-success mx-auto flex items-center justify-center text-2xl">✓</div>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold">{{ __('messages.checkout_success_title', ['number' => $order->number]) }}</h1>
        <p class="text-sm text-muted leading-relaxed">
            {!! __('messages.checkout_success_desc', ['number' => e($order->number), 'email' => e(auth()->user()->email)]) !!}
        </p>
        <div class="p-4 rounded-xl bg-surface text-sm">
            {{ __('messages.checkout_success_total') }} <strong>{{ number_format((float)$order->total, 2) }} {{ $order->currency }}</strong> · {{ __('messages.checkout_success_status') }} <strong>{{ $order->statusLabel() }}</strong>
        </div>
        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="{{ route('account.orders.show', $order->number) }}" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.checkout_success_view') }}</a>
            <a href="{{ route('catalog.index') }}" class="px-6 py-3 rounded-xl border border-line text-sm font-medium hover:bg-surface">{{ __('messages.checkout_success_continue') }}</a>
        </div>
    </div>
</div>
@endsection
