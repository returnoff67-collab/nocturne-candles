{{ __('messages.email_overdue_title') }}:
@foreach($orders as $order)
- {{ $order->number }} ({{ $order->total }} {{ $order->currency }}, due {{ $order->payment_due_at?->format('d.m.Y') }})
@endforeach
