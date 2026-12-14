{{ __('messages.email_invoice_for_order', ['number' => $invoice->number, 'order' => $order->number]) }}
{{ __('messages.email_amount_due_line') }} {{ number_format((float)$order->total, 2) }} {{ $order->currency }}
{{ __('messages.email_payment_due_by_line') }} {{ $invoice->due_at->format('d.m.Y') }}
{{ __('messages.email_account_link') }} {{ url(''/account/orders/' . $order->number) }}
