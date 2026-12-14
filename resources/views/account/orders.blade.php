@extends('account.layout')
@section('title', __('messages.acc_my_orders') . ' — ' . $company['brand_name'])
@section('account_content')
<div class="bg-white border border-line rounded-2xl p-6">
    <h1 class="font-serif text-3xl font-semibold mb-6">{{ __('messages.acc_orders_title') }}</h1>
    @if($orders->isEmpty())
        <p class="text-sm text-muted">{{ __('messages.acc_no_orders') }}</p>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="p-4 rounded-xl bg-bg border border-line flex flex-wrap items-center justify-between gap-4 text-sm">
                    <div>
                        <a href="{{ route('account.orders.show', $order->number) }}" class="font-semibold text-ink hover:text-accent">{{ $order->number }}</a>
                        <div class="text-xs text-muted">{{ $order->created_at->format('d.m.Y H:i') }} · {{ $order->statusLabel() }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="font-semibold">{{ number_format((float)$order->total, 2) }} {{ $order->currency }}</div>
                        @if($order->activeInvoice)
                            <a href="{{ route('account.orders.invoice', $order->number) }}" class="px-3 py-1.5 rounded-lg bg-pale text-ink text-xs font-medium hover:bg-powder">{{ __('messages.acc_invoice_pdf') }}</a>
                        @endif
                        <a href="{{ route('account.orders.show', $order->number) }}" class="px-3 py-1.5 rounded-lg border border-line text-xs font-medium hover:bg-white">{{ __('messages.acc_details') }}</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
