{{ __('messages.email_order_received_title', ['number' => $order->number]) }}
{{ __('messages.email_order_received') }}
{{ __('messages.email_order_total') }} {{ number_format((float)$order->total, 2) }} {{ $order->currency }}
{{ __('messages.email_view_order') }}: {{ url('/account/orders/' . $order->number) }}
