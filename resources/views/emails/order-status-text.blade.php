{{ __('messages.acc_order_title', ['number' => $order->number]) }} — {{ $order->statusLabel() }}.
@if($order->tracking_number){{ __('messages.email_tracking') }} {{ $order->tracking_number }}@endif
@if($note){{ __('messages.email_note') }} {{ $note }}@endif
{{ __('messages.email_view_order') }}: {{ url('/account/orders/' . $order->number) }}
