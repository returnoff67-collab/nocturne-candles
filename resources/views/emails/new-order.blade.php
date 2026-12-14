@extends('emails.layout')
@section('content')
<h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.email_new_order_title', ['number' => $order->number]) }}</h2>
<p><strong>{{ __('messages.email_order_client') }}</strong> {{ $order->contact_name }} ({{ $order->user?->email }}, {{ $order->contact_phone }})</p>
@if($order->company)
<p><strong>{{ __('messages.email_company') }}</strong> {{ $order->company->legal_name }} (Tax ID: {{ $order->company->unp_inn }})</p>
@endif
<p><strong>{{ __('messages.email_order_total') }}</strong> {{ number_format((float)$order->total, 2) }} {{ $order->currency }}</p>
<p><a href="{{ url('/' . config('app.admin_path', 'manage-cnd-portal') . '/orders/' . $order->id) }}" style="display:inline-block;padding:10px 20px;background:#C9879A;color:#fff;text-decoration:none;border-radius:8px;">{{ __('messages.email_open_admin') }}</a></p>
@endsection
