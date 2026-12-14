{{ __('messages.email_new_order_title', ['number' => $order->number]) }}
{{ __('messages.email_order_client') }} {{ $order->contact_name }} ({{ $order->user?->email }})
{{ __('messages.email_order_total') }} {{ number_format((float)$order->total, 2) }} {{ $order->currency }}
{{ __('messages.email_open_admin') }} {{ url(''/' . config('app.admin_path', 'manage-cnd-portal') . '/orders/' . $order->id) }}
