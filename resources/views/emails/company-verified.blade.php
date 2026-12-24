@extends('emails.layout')
@section('content')
<h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.email_company_verified_title') }}</h2>
<p>{!! __('messages.email_company_verified_1', ['name' => e($companyModel->legal_name), 'tax' => e($companyModel->unp_inn)]) !!}</p>
<p>{{ __('messages.email_company_verified_2') }}</p>
<p><a href="{{ url('/account') }}" style="display:inline-block;padding:10px 20px;background:#C9879A;color:#fff;text-decoration:none;border-radius:8px;">{{ __('messages.email_go_account') }}</a></p>
@endsection
