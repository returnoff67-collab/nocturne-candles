@extends('emails.layout')
@section('content')
<h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.acc_order_title', ['number' => $order->number]) }} — {{ $order->statusLabel() }}</h2>
@if($eventType === 'clarification')
    <p>{{ __('messages.email_order_status_clarification') }}</p>
@elseif($eventType === 'payment_received')
    <p>{{ __('messages.email_order_payment_received', ['number' => $order->number]) }}</p>
@elseif($eventType === 'shipped')
    <p>{{ __('messages.email_order_shipped', ['number' => $order->number]) }}</p>
    <p><strong>{{ __('messages.email_carrier') }}</strong> {{ $order->carrier ?: '—' }}<br>
    <strong>{{ __('messages.email_tracking') }}</strong> {{ $order->tracking_number ?: '—' }}<br>
    <strong>{{ __('messages.email_waybill') }}</strong> {{ $order->waybill_number ?: '—' }}</p>
@elseif($eventType === 'completed')
    <p>{{ __('messages.email_order_completed', ['brand' => $company['brand_name']]) }}</p>
@elseif($eventType === 'cancelled')
    <p>{{ __('messages.email_order_cancelled', ['number' => $order->number]) }}</p>
@elseif($eventType === 'payment_reminder')
    <p>{{ __('messages.email_payment_reminder', ['number' => $order->number, 'date' => $order->payment_due_at?->format('d.m.Y')]) }}</p>
@endif
@if($note)<p><strong>{{ __('messages.email_note') }}</strong> {{ $note }}</p>@endif
<p><a href="{{ url('/account/orders/' . $order->number) }}" style="display:inline-block;padding:10px 20px;background:#C9879A;color:#fff;text-decoration:none;border-radius:8px;">{{ __('messages.email_open_order') }}</a></p>
@endsection
