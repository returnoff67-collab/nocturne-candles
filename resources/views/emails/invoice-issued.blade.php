@extends('emails.layout')
@section('content')
<h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.email_invoice_title', ['number' => $invoice->number]) }}</h2>
<p>{!! __('messages.email_invoice_attached', ['order' => e($order->number)]) !!}</p>
<p><strong>{{ __('messages.email_amount_due') }}</strong> {{ number_format((float)$order->total, 2) }} {{ $order->currency }}<br>
<strong>{{ __('messages.email_payment_due_by') }}</strong> {{ $invoice->due_at->format('d.m.Y') }}</p>
<p><strong>{{ __('messages.email_supplier_bank') }}</strong><br>
{{ $company['legal_name'] }} · {{ __('messages.tax_id') }} {{ $company['unp_inn'] }}<br>
IBAN: {{ $company['iban'] }} · {{ $company['bank_name'] }} (BIC: {{ $company['bic'] }})</p>
<p><a href="{{ url('/account/orders/' . $order->number) }}" style="display:inline-block;padding:10px 20px;background:#C9879A;color:#fff;text-decoration:none;border-radius:8px;">{{ __('messages.email_download_invoice') }}</a></p>
@endsection
