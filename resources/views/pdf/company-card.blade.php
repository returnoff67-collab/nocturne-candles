<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.pdf_company_card_title') }} — {{ $company['brand_name'] }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #3B2F33; line-height: 1.5; }
        .header { border-bottom: 2px solid #C9879A; padding-bottom: 10px; margin-bottom: 18px; }
        h1 { font-size: 18px; color: #3B2F33; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; width: 35%; padding: 8px; background: #FBEFF2; border: 1px solid #EADADF; font-size: 10px; }
        td { padding: 8px; border: 1px solid #EADADF; font-size: 10.5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $company['brand_name'] }} — {{ __('messages.pdf_company_card_title') }}</h1>
        <div style="color: #7A6A70; font-size: 10px;">Generated {{ $generatedAt->format('d.m.Y H:i') }} · {{ $company['domain'] }}</div>
    </div>
    <table>
        <tr><th>{{ __('messages.pdf_card_full_name') }}</th><td>{{ $company['legal_name'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_tax_id') }}</th><td>{{ $company['unp_inn'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_oked') }}</th><td>{{ $company['oked'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_legal_address') }}</th><td>{{ $company['legal_address'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_postal_address') }}</th><td>{{ $company['postal_address'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_state_reg') }}</th><td>{{ $company['registration_info'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_trade_reg') }}</th><td>{{ $company['trade_register_info'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_iban') }}</th><td>{{ $company['iban'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_bank') }}</th><td>{{ $company['bank_name'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_bic') }}</th><td>{{ $company['bic'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_director') }}</th><td>{{ $company['director_name'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_accountant') }}</th><td>{{ $company['accountant_name'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_phone') }}</th><td>{{ $company['phone'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_sales_email') }}</th><td>{{ $company['email_sales'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_orders_email') }}</th><td>{{ $company['email_orders'] }}</td></tr>
        <tr><th>{{ __('messages.pdf_card_hours') }}</th><td>{{ $company['working_hours'] }}</td></tr>
    </table>
</body>
</html>
