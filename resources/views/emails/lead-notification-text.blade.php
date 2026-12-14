@if($forManager)
{{ __('messages.email_new_lead_title', ['type' => $lead->type]) }} {{ __('messages.email_name') }} {{ $lead->name }} ({{ $lead->email }}, {{ $lead->phone }}).
{{ __('messages.email_company') }} {{ $lead->company }}
{{ __('messages.email_message') }} {{ $lead->message }}
@else
{{ __('messages.email_thank_request_title') }}, {{ $lead->name }}. {{ __('messages.email_thank_request_title') }} {{ __('messages.email_name') }} {{ $lead->name }}.
@endif
