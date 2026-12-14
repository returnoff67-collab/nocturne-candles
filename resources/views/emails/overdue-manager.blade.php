@extends('emails.layout')
@section('content')
<h2 style="margin-top:0;color:#C2565B;">{{ __('messages.email_overdue_title') }}</h2>
<p>{{ __('messages.email_overdue_desc') }}</p>
<ul>
@foreach($orders as $order)
    <li><strong>{{ $order->number }}</strong> — {{ $order->contact_name }} ({{ number_format((float)$order->total, 2) }} {{ $order->currency }}, due {{ $order->payment_due_at?->format('d.m.Y') }})</li>
@endforeach
</ul>
@endsection
