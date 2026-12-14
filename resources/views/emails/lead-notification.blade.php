@extends('emails.layout')
@section('content')
@if($forManager)
    <h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.email_new_lead_title', ['type' => ucfirst($lead->type)]) }}</h2>
    <p><strong>{{ __('messages.email_name') }}</strong> {{ $lead->name }}<br>
    <strong>{{ __('messages.email_e_mail') }}</strong> {{ $lead->email }}<br>
    <strong>{{ __('messages.email_phone') }}</strong> {{ $lead->phone ?: '—' }}<br>
    <strong>{{ __('messages.email_company') }}</strong> {{ $lead->company ?: '—' }}<br>
    <strong>{{ __('messages.email_business_type') }}</strong> {{ $lead->business_type ?: '—' }}<br>
    <strong>{{ __('messages.email_volume') }}</strong> {{ $lead->volume ?: '—' }}<br>
    <strong>{{ __('messages.email_message') }}</strong> {{ $lead->message ?: '—' }}</p>
@else
    <h2 style="margin-top:0;color:#3B2F33;">{{ __('messages.email_thank_request_title') }}</h2>
    <p>{{ __('messages.email_thank_request', ['name' => $lead->name, 'type' => $lead->type]) }}</p>
@endif
@endsection
