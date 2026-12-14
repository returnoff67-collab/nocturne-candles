@extends('emails.layout')
@section('content')
<h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.email_order_updated_title', ['number' => $order->number]) }}</h2>
<p>{{ __('messages.email_order_updated') }}</p>
@if($comment)<p><strong>{{ __('messages.email_manager_note') }}</strong> {{ $comment }}</p>@endif
<h4 style="margin-bottom:4px;">{{ __('messages.email_was') }}</h4>
<ul>
@foreach($diff['was'] ?? [] as $row)
    <li>{{ $row['name'] }} ({{ $row['sku'] }}) — {{ $row['qty'] }} pcs × {{ number_format($row['unit_price'], 2) }} = {{ number_format($row['total'], 2) }} {{ $order->currency }}</li>
@endforeach
</ul>
<h4 style="margin-bottom:4px;">{{ __('messages.email_now') }}</h4>
<ul>
@foreach($diff['now'] ?? [] as $row)
    <li>{{ $row['name'] }} ({{ $row['sku'] }}) — {{ $row['qty'] }} pcs × {{ number_format($row['unit_price'], 2) }} = {{ number_format($row['total'], 2) }} {{ $order->currency }}</li>
@endforeach
</ul>
<p><strong>{{ __('messages.email_order_total') }} {{ number_format((float)$order->total, 2) }} {{ $order->currency }}</strong></p>
@endsection
