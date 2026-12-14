<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.pdf_invoice_title') }} {{ $invoice->number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #3B2F33; line-height: 1.4; }
        .header { border-bottom: 2px solid #C9879A; padding-bottom: 12px; margin-bottom: 16px; }
        .brand { font-size: 20px; font-weight: bold; color: #3B2F33; letter-spacing: 1px; }
        .invoice-title { font-size: 16px; font-weight: bold; color: #C9879A; margin-top: 6px; }
        .grid { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .grid td { vertical-align: top; width: 50%; padding: 8px; background: #FFF9FA; border: 1px solid #EADADF; }
        .label { font-size: 9px; text-transform: uppercase; color: #7A6A70; letter-spacing: 0.5px; margin-bottom: 4px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.items th { background: #FBEFF2; color: #3B2F33; font-size: 9.5px; text-align: left; padding: 6px 5px; border: 1px solid #EADADF; }
        table.items td { padding: 6px 5px; border: 1px solid #EADADF; font-size: 10px; }
        .num { text-align: right; }
        .totals { width: 45%; margin-left: auto; margin-top: 12px; border-collapse: collapse; }
        .totals td { padding: 4px 6px; border-bottom: 1px solid #EADADF; }
        .totals tr.grand td { font-weight: bold; font-size: 12px; border-top: 2px solid #C9879A; border-bottom: 2px solid #C9879A; background: #FBEFF2; }
        .box { background: #FFF9FA; border: 1px solid #EADADF; padding: 10px; margin-top: 14px; font-size: 10px; }
        .signatures { width: 100%; margin-top: 26px; border-collapse: collapse; }
        .signatures td { width: 50%; padding-top: 20px; vertical-align: bottom; }
        .line { border-bottom: 1px solid #3B2F33; width: 180px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">{{ $company['brand_name'] }}</div>
        <div class="invoice-title">
            {{ __('messages.pdf_invoice_no', ['number' => $invoice->number, 'date' => $invoice->issued_at->format('d.m.Y')]) }}
            @if($invoice->status === 'cancelled')
                <span style="color: #C2565B;">{{ __('messages.pdf_cancelled') }}</span>
            @endif
        </div>
        <div style="font-size: 10px; color: #7A6A70;">
            {{ __('messages.pdf_order_no') }} {{ $order->number }} · {{ __('messages.pdf_payment_due') }} {{ $invoice->due_at->format('d.m.Y') }}
        </div>
    </div>

    <table class="grid">
        <tr>
            <td>
                <div class="label">{{ __('messages.pdf_supplier') }}</div>
                <strong>{{ $company['legal_name'] }}</strong><br>
                {{ __('messages.tax_id') }} {{ $company['unp_inn'] }}<br>
                {{ __('messages.pdf_address') }} {{ $company['legal_address'] }}<br>
                {{ __('messages.acc_iban') }} {{ $company['iban'] }}<br>
                {{ __('messages.page_bank') }} {{ $company['bank_name'] }} (BIC: {{ $company['bic'] }})<br>
                {{ __('messages.pdf_tel') }} {{ $company['phone'] }} · {{ __('messages.auth_email') }}: {{ $company['email_sales'] }}
            </td>
            <td>
                <div class="label">{{ __('messages.pdf_buyer') }}</div>
                @if($order->company)
                    <strong>{{ $order->company->legal_name }}</strong><br>
                    {{ __('messages.tax_id') }} {{ $order->company->unp_inn }}<br>
                    {{ __('messages.pdf_address') }} {{ $order->company->legal_address }}<br>
                    {{ __('messages.acc_iban') }} {{ $order->company->iban }}<br>
                    {{ __('messages.page_bank') }} {{ $order->company->bank_name }} (BIC: {{ $order->company->bic }})<br>
                    {{ __('messages.page_contact_person') }}: {{ $order->contact_name }} ({{ $order->contact_phone }})
                @else
                    <strong>{{ $order->contact_name ?? $order->user?->name }}</strong><br>
                    {{ __('messages.auth_email') }}: {{ $order->user?->email }}<br>
                    {{ __('messages.pdf_tel') }} {{ $order->contact_phone ?? $order->user?->phone }}<br>
                    {{ __('messages.pdf_address') }} {{ $order->delivery_address ?: '—' }}
                @endif
            </td>
        </tr>
    </table>

    <div style="margin-bottom: 10px; font-size: 10px;">
        <strong>{{ __('messages.pdf_basis') }}</strong> {{ $invoice->basis }}
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>{{ __('messages.pdf_col_no') }}</th>
                <th>{{ __('messages.pdf_col_sku') }}</th>
                <th>{{ __('messages.pdf_col_product') }}</th>
                <th>{{ __('messages.pdf_col_unit') }}</th>
                <th class="num">{{ __('messages.pdf_col_qty') }}</th>
                <th class="num">{{ __('messages.pdf_col_unit_excl') }}</th>
                <th class="num">{{ __('messages.pdf_col_amount_excl') }}</th>
                <th class="num">{{ __('messages.pdf_col_vat_pct') }}</th>
                <th class="num">{{ __('messages.pdf_col_vat_amount') }}</th>
                <th class="num">{{ __('messages.pdf_col_total_incl') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $vatRate = (float) $order->vat_rate; @endphp
            @foreach($order->items as $idx => $item)
                @php
                    $lineIncl = (float) $item->total;
                    $lineVat = $vatRate > 0 ? round($lineIncl * $vatRate / (100 + $vatRate), 2) : 0;
                    $lineExcl = round($lineIncl - $lineVat, 2);
                    $unitExcl = $item->qty > 0 ? round($lineExcl / $item->qty, 2) : 0;
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->name }}@if($item->variant_label) ({{ $item->variant_label }})@endif</td>
                    <td>{{ $item->unit }}</td>
                    <td class="num">{{ $item->qty }}</td>
                    <td class="num">{{ number_format($unitExcl, 2, '.', ' ') }}</td>
                    <td class="num">{{ number_format($lineExcl, 2, '.', ' ') }}</td>
                    <td class="num">{{ $vatRate > 0 ? $vatRate . '%' : 'No VAT' }}</td>
                    <td class="num">{{ number_format($lineVat, 2, '.', ' ') }}</td>
                    <td class="num">{{ number_format($lineIncl, 2, '.', ' ') }}</td>
                </tr>
            @endforeach
            @if((float) $order->shipping > 0)
                @php
                    $shipIncl = (float) $order->shipping;
                    $shipVat = $vatRate > 0 ? round($shipIncl * $vatRate / (100 + $vatRate), 2) : 0;
                    $shipExcl = round($shipIncl - $shipVat, 2);
                @endphp
                <tr>
                    <td>{{ $order->items->count() + 1 }}</td>
                    <td>{{ __('messages.pdf_delivery', ['method' => $order->delivery_method]) }}</td>
                    <td>{{ __('messages.pdf_delivery', ['method' => $order->delivery_method]) }}</td>
                    <td>svc</td>
                    <td class="num">1</td>
                    <td class="num">{{ number_format($shipExcl, 2, '.', ' ') }}</td>
                    <td class="num">{{ number_format($shipExcl, 2, '.', ' ') }}</td>
                    <td class="num">{{ $vatRate > 0 ? $vatRate . '%' : 'No VAT' }}</td>
                    <td class="num">{{ number_format($shipVat, 2, '.', ' ') }}</td>
                    <td class="num">{{ number_format($shipIncl, 2, '.', ' ') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="totals">
        @if((float) $order->discount > 0)
            <tr>
                <td>{{ __('messages.pdf_discount_applied') }}</td>
                <td class="num">-{{ number_format((float) $order->discount, 2, '.', ' ') }} {{ $order->currency }}</td>
            </tr>
        @endif
        <tr>
            <td>{{ __('messages.pdf_vat', ['rate' => $vatRate > 0 ? $vatRate : __('messages.pdf_no_vat')]) }}:</td>
            <td class="num">{{ number_format((float) $order->vat, 2, '.', ' ') }} {{ $order->currency }}</td>
        </tr>
        <tr class="grand">
            <td>{{ __('messages.pdf_total_due', ['currency' => $order->currency]) }}:</td>
            <td class="num">{{ number_format((float) $order->total, 2, '.', ' ') }} {{ $order->currency }}</td>
        </tr>
    </table>

    <div class="box">
        <strong>{{ __('messages.pdf_amount_words') }}</strong> {{ $amountInWords }}<br>
        <strong>{{ __('messages.pdf_payment_reference') }}</strong> {{ __('messages.pdf_invoice_no', ['number' => $invoice->number, 'date' => $invoice->issued_at->format('d.m.Y')]) }} {{ __('messages.brand_tagline') }}<br>
        <strong>{{ __('messages.pdf_payment_term') }}</strong> {{ __('messages.pdf_payment_term_days', ['days' => \App\Models\Setting::get('invoice_payment_days', 5), 'date' => $invoice->due_at->format('d.m.Y')]) }}<br>
        <em>{{ __('messages.pdf_accept_note') }}</em>
    </div>

    <table class="signatures">
        <tr>
            <td>
                {{ __('messages.pdf_director') }} <span class="line"></span> {{ $company['director_name'] }}
            </td>
            <td>
                {{ __('messages.pdf_chief_accountant') }} <span class="line"></span> {{ $company['accountant_name'] }}
            </td>
        </tr>
    </table>
</body>
</html>
