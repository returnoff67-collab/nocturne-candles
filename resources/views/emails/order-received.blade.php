@extends('emails.layout')
@section('content')
<h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.email_order_received_title', ['number' => $order->number]) }}</h2>
<p>{{ __('messages.email_order_received') }}</p>
<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;margin:16px 0;font-size:13px;">
    <tr style="background:#FBEFF2;"><th align="left">{{ __('messages.email_product') }}</th><th align="right">Qty</th><th align="right">Total</th></tr>
    @foreach($order->items as $item)
    <tr style="border-bottom:1px solid #EADADF;">
        <td>{{ $item->name }} ({{ $item->sku }})</td>
        <td align="right">{{ $item->qty }}</td>
        <td align="right">{{ number_format((float)$item->total, 2) }} {{ $order->currency }}</td>
    </tr>
    @endforeach
</table>
<p><strong>{{ __('messages.email_order_total') }} {{ number_format((float)$order->total, 2) }} {{ $order->currency }}</strong></p>
<p><a href="{{ url('/account/orders/' . $order->number) }}" style="display:inline-block;padding:10px 20px;background:#C9879A;color:#fff;text-decoration:none;border-radius:8px;">{{ __('messages.email_view_order') }}</a></p>
@endsection
