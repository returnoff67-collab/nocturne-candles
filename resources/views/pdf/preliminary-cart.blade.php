<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.pdf_preliminary_title') }} — {{ $company['brand_name'] }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #3B2F33; line-height: 1.4; }
        .header { border-bottom: 2px solid #C9879A; padding-bottom: 10px; margin-bottom: 14px; }
        h1 { font-size: 17px; margin: 0; color: #3B2F33; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #FBEFF2; padding: 6px; border: 1px solid #EADADF; text-align: left; font-size: 10px; }
        td { padding: 6px; border: 1px solid #EADADF; font-size: 10px; }
        .num { text-align: right; }
        .note { margin-top: 14px; padding: 10px; background: #FFF9FA; border: 1px solid #EADADF; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $company['brand_name'] }} — {{ __('messages.pdf_preliminary_title') }}</h1>
        <div style="font-size: 10px; color: #7A6A70;">
            {{ __('messages.pdf_preliminary_header') }} {{ $generatedAt->format('d.m.Y H:i') }} · {{ $company['legal_name'] }} · {{ $company['email_sales'] }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>{{ __('messages.pdf_col_no') }}</th>
                <th>{{ __('messages.pdf_col_sku') }}</th>
                <th>{{ __('messages.pdf_col_product') }}</th>
                <th class="num">{{ __('messages.pdf_col_qty') }}</th>
                <th class="num">{{ __('messages.pdf_preliminary_unit', ['currency' => $summary['currency']]) }}</th>
                <th class="num">{{ __('messages.pdf_preliminary_total', ['currency' => $summary['currency']]) }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary['lines'] as $i => $line)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $line['variant']->sku }}</td>
                    <td>{{ $line['product']->name }} ({{ $line['variant']->displayLabel() }})</td>
                    <td class="num">{{ $line['qty'] }}</td>
                    <td class="num">{{ number_format($line['unit_price'], 2, '.', ' ') }}</td>
                    <td class="num">{{ number_format($line['line_total'], 2, '.', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note">
        <strong>{{ __('messages.pdf_subtotal') }}</strong> {{ number_format($summary['subtotal'], 2, '.', ' ') }} {{ $summary['currency'] }}<br>
        <strong>{{ __('messages.pdf_discount') }}</strong> -{{ number_format($summary['discount'], 2, '.', ' ') }} {{ $summary['currency'] }}<br>
        <strong>{{ __('messages.pdf_vat_line', ['rate' => $summary['vat_rate']]) }}</strong> {{ number_format($summary['vat_amount'], 2, '.', ' ') }} {{ $summary['currency'] }}<br>
        <strong>{{ __('messages.pdf_estimated_total') }}</strong> {{ number_format($summary['total'], 2, '.', ' ') }} {{ $summary['currency'] }} ({{ $amountInWords }})<br>
        <em>{{ __('messages.pdf_preliminary_note') }}</em>
    </div>
</body>
</html>
