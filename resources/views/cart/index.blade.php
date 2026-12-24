@extends('layouts.app')
@section('title', __('messages.cart_title') . ' — ' . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="font-serif text-4xl font-semibold mb-8">{{ __('messages.cart_title') }}</h1>

    @if(empty($summary['lines']))
        <div class="bg-white border border-line rounded-2xl p-12 text-center space-y-4">
            <h2 class="font-serif text-2xl font-semibold">{{ __('messages.cart_empty_title') }}</h2>
            <p class="text-sm text-muted">{{ __('messages.cart_empty_desc') }}</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.cart_go_catalog') }}</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-4">
                {{-- Wholesale Minimum Progress Bar (Section 10) --}}
                <div class="bg-surface border border-powder rounded-2xl p-5">
                    <div class="flex items-center justify-between text-xs font-medium mb-2">
                        <span>{{ __('messages.cart_wholesale_progress', ['amount' => $summary['min_wholesale_amount'], 'currency' => $summary['currency']]) }}</span>
                        <span>{{ $summary['wholesale_progress'] }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-white overflow-hidden">
                        <div class="h-full bg-accent transition-all" style="width: {{ $summary['wholesale_progress'] }}%"></div>
                    </div>
                    <div class="text-xs text-muted mt-2">
                        @if($summary['wholesale_eligible'])
                            <span class="text-success font-medium">{{ __('messages.cart_wholesale_active') }}</span>
                        @else
                            {!! __('messages.cart_wholesale_add_more', ['amount' => e(number_format($summary['amount_to_wholesale'], 2)), 'currency' => e($summary['currency'])]) !!}
                        @endif
                    </div>
                </div>

                @if($summary['is_large_order'])
                    <div class="p-4 rounded-xl bg-pale border border-powder text-sm text-ink">
                        {{ __('messages.cart_large_order_notice') }}
                    </div>
                @endif

                <div class="bg-white border border-line rounded-2xl divide-y divide-line">
                    @foreach($summary['lines'] as $line)
                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="font-serif text-xl font-semibold">{{ $line['product']->name }}</div>
                                <div class="text-xs text-muted">SKU: {{ $line['variant']->sku }} · {{ $line['variant']->displayLabel() }}</div>
                                <div class="text-xs">
                                    {{ __('messages.cart_unit_price') }} <strong>{{ number_format($line['unit_price'], 2) }} {{ $summary['currency'] }}</strong>
                                    @if($line['discount_percent'] > 0)
                                        <span class="line-through text-muted ml-1">{{ number_format($line['retail_price'], 2) }}</span>
                                        <span class="text-accent ml-1">(-{{ $line['discount_percent'] }}%)</span>
                                    @endif
                                </div>
                                @if($line['next_tier'])
                                    <div class="text-xs text-accent">
                                        {{ __('messages.cart_next_tier', ['n' => $line['next_tier']['needed_qty'], 'price' => number_format($line['next_tier']['unit_price'], 2), 'currency' => $summary['currency']]) }}
                                    </div>
                                @endif
                                @if($line['pack_qty'] > 1 && ! $line['multiple_ok'])
                                    <div class="text-xs text-muted">{{ __('messages.cart_hint_pack', ['n' => $line['pack_qty']]) }}</div>
                                @endif
                            </div>

                            <div class="flex items-center gap-4">
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $line['id'] }}">
                                    <input type="number" name="qty" value="{{ $line['qty'] }}" min="1" class="w-20 px-2.5 py-2 text-sm text-center bg-bg border border-line rounded-xl">
                                    <button type="submit" class="px-3 py-2 rounded-xl border border-line text-xs hover:bg-surface">{{ __('messages.cart_update') }}</button>
                                </form>

                                <div class="text-right min-w-24 font-semibold text-sm">
                                    {{ number_format($line['line_total'], 2) }} {{ $summary['currency'] }}
                                </div>

                                <form action="{{ route('cart.remove', $line['id']) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-danger hover:underline">{{ __('messages.cart_remove') }}</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form action="{{ route('cart.comment') }}" method="POST" class="bg-white border border-line rounded-2xl p-5 space-y-3 text-sm">
                    @csrf
                    <label class="block text-xs font-medium">{{ __('messages.cart_comment_label') }}</label>
                    <textarea name="comment" rows="2" placeholder="{{ __('messages.cart_comment_placeholder') }}" class="w-full px-3.5 py-2 rounded-xl bg-bg border border-line">{{ $summary['cart']->comment }}</textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl border border-line text-xs font-medium hover:bg-surface">{{ __('messages.cart_save_comment') }}</button>
                </form>
            </div>

            {{-- Summary Box --}}
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white border border-powder rounded-2xl p-6 space-y-3 text-sm">
                    <h2 class="font-serif text-2xl font-semibold">{{ __('messages.cart_summary_title') }}</h2>
                    <div class="flex justify-between text-muted"><span>{{ __('messages.cart_items', ['n' => $summary['total_qty']]) }}</span><span>{{ number_format($summary['subtotal'], 2) }} {{ $summary['currency'] }}</span></div>
                    @if($summary['discount'] > 0)
                        <div class="flex justify-between text-accent"><span>{{ __('messages.cart_wholesale_discount') }}</span><span>-{{ number_format($summary['discount'], 2) }} {{ $summary['currency'] }}</span></div>
                    @endif
                    <div class="flex justify-between text-muted"><span>{{ __('messages.cart_vat', ['rate' => $summary['vat_rate']]) }}</span><span>{{ number_format($summary['vat_amount'], 2) }} {{ $summary['currency'] }}</span></div>
                    <div class="border-t border-line pt-3 flex justify-between text-lg font-semibold">
                        <span>{{ __('messages.cart_total') }}</span>
                        <span>{{ number_format($summary['total'], 2) }} {{ $summary['currency'] }}</span>
                    </div>
                    <div class="text-xs text-muted">{{ __('messages.cart_shipping_note') }}</div>

                    <div class="pt-3 space-y-2.5">
                        @auth
                            @if(auth()->user()->hasVerifiedEmail())
                                <a href="{{ route('checkout.index') }}" class="block w-full text-center py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.cart_checkout') }}</a>
                            @else
                                <a href="{{ route('verification.notice') }}" class="block w-full text-center py-3 rounded-xl bg-pale text-ink font-medium">{{ __('messages.cart_verify_checkout') }}</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.cart_signin_checkout') }}</a>
                        @endauth

                        <a href="{{ route('cart.preliminary-pdf') }}" class="block w-full text-center py-2.5 rounded-xl border border-line text-xs font-medium hover:bg-surface transition">{{ __('messages.cart_preliminary_pdf') }}</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
