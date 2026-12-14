<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head><meta charset="UTF-8"><title>{{ $company['brand_name'] }}</title></head>
<body style="margin:0;padding:0;background:#FFF9FA;font-family:Arial,Helvetica,sans-serif;color:#3B2F33;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#FFF9FA;padding:24px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border:1px solid #EADADF;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="background:#F6DDE3;padding:20px 28px;border-bottom:1px solid #EADADF;">
                            <div style="font-size:20px;font-weight:bold;color:#3B2F33;letter-spacing:0.5px;">{{ $company['brand_name'] }}</div>
                            <div style="font-size:12px;color:#7A6A70;margin-top:4px;">{{ __('messages.email_tagline') }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;font-size:14px;line-height:1.6;color:#3B2F33;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#FBEFF2;padding:18px 28px;border-top:1px solid #EADADF;font-size:11px;color:#7A6A70;line-height:1.5;">
                            <strong>{{ $company['legal_name'] }}</strong> · Tax ID: {{ $company['unp_inn'] }}<br>
                            {{ $company['legal_address'] }}<br>
                            {{ __('messages.pdf_tel') }} {{ $company['phone'] }} · {{ __('messages.auth_email') }}: {{ $company['email_sales'] }} · {{ $company['working_hours'] }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
