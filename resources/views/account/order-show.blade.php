@extends('account.layout')
@section('title', __('messages.acc_order_title', ['number' => $order->number]) . ' — ' . $company['brand_name'])
@section('account_content')
<div class="space-y-6">
    <div class="bg-white border border-line rounded-2xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-serif text-3xl font-semibold">{{ __('messages.acc_order_title', ['number' => $order->number]) }}</h1>
                <div class="text-xs text-muted mt-1">{{ __('messages.acc_status') }} <strong class="text-ink">{{ $order->statusLabel() }}</strong> · {{ __('messages.acc_placed') }} {{ $order->created_at->format('d.m.Y H:i') }}</div>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($order->activeInvoice)
                    <a href="{{ route('account.orders.invoice', $order->number) }}" class="px-4 py-2 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.acc_download_invoice') }}</a>
                @endif
                <form method="POST" action="{{ route('account.orders.reorder', $order->number) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl border border-line text-xs font-medium hover:bg-surface">{{ __('messages.acc_reorder') }}</button>
                </form>
                @if($order->canClientCancel())
                    <form method="POST" action="{{ route('account.orders.cancel', $order->number) }}" onsubmit="return confirm('{{ __('messages.acc_cancel_confirm', ['number' => $order->number]) }}')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl border border-danger text-danger text-xs font-medium hover:bg-danger/10">{{ __('messages.acc_cancel_order') }}</button>
                    </form>
                @endif
            </div>
        </div>

        @if($order->tracking_number)
            <div class="mb-6 p-4 rounded-xl bg-surface border border-powder text-sm">
                <strong>Shipment Tracking:</strong> {{ $order->carrier ?: 'Carrier' }} · Tracking № <strong>{{ $order->tracking_number }}</strong>
                @if($order->waybill_number) · Waybill: {{ $order->waybill_number }} @endif
            </div>
        @endif

        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="border-b border-line text-xs text-muted text-left">
                    <th class="py-2">{{ __('messages.acc_order_table_sku') }}</th>
                    <th class="py-2">{{ __('messages.acc_order_table_product') }}</th>
                    <th class="py-2 text-right">{{ __('messages.acc_order_table_qty') }}</th>
                    <th class="py-2 text-right">{{ __('messages.acc_order_table_unit') }}</th>
                    <th class="py-2 text-right">{{ __('messages.acc_order_table_total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b border-line">
                        <td class="py-2.5 text-xs text-muted">{{ $item->sku }}</td>
                        <td class="py-2.5">{{ $item->name }} @if($item->variant_label)<span class="text-xs text-muted">({{ $item->variant_label }})</span>@endif</td>
                        <td class="py-2.5 text-right">{{ $item->qty }}</td>
                        <td class="py-2.5 text-right">{{ number_format((float)$item->unit_price, 2) }}</td>
                        <td class="py-2.5 text-right font-medium">{{ number_format((float)$item->total, 2) }} {{ $order->currency }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 text-right text-sm space-y-1">
            @if((float)$order->discount > 0)<div class="text-muted">{{ __('messages.acc_discount') }} -{{ number_format((float)$order->discount, 2) }} {{ $order->currency }}</div>@endif
            @if((float)$order->shipping > 0)<div class="text-muted">{{ __('messages.acc_shipping') }} {{ number_format((float)$order->shipping, 2) }} {{ $order->currency }}</div>@endif
            <div class="text-muted">{{ __('messages.acc_vat', ['rate' => $order->vat_rate]) }} {{ number_format((float)$order->vat, 2) }} {{ $order->currency }}</div>
            <div class="text-lg font-semibold text-ink">{{ __('messages.acc_order_total') }} {{ number_format((float)$order->total, 2) }} {{ $order->currency }}</div>
        </div>
    </div>

    <div class="bg-white border border-line rounded-2xl p-6">
        <h2 class="font-serif text-2xl font-semibold mb-4">{{ __('messages.acc_status_history') }}</h2>
        <div class="space-y-3 text-xs">
            @foreach($order->statusHistory as $h)
                <div class="flex items-start justify-between border-b border-line pb-2">
                    <div>
                        <strong>{{ \App\Models\Order::STATUS_LABELS[$h->to_status] ?? $h->to_status }}</strong>
                        @if($h->comment)<div class="text-muted mt-0.5">{{ $h->comment }}</div>@endif
                    </div>
                    <div class="text-muted">{{ $h->created_at?->format('d.m.Y H:i') }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
