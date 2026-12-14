@extends('layouts.app')
@section('title', __('messages.auth_reset_title') . ' — ' . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white border border-line rounded-2xl p-8">
        <h1 class="font-serif text-3xl font-semibold mb-2">{{ __('messages.auth_forgot_title') }}</h1>
        <p class="text-xs text-muted mb-6">{{ __('messages.auth_forgot_sub') }}</p>
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4 text-sm">
            @csrf
            <input type="email" name="email" required placeholder="{{ __('messages.auth_email') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <button type="submit" class="w-full py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.auth_send_reset') }}</button>
        </form>
    </div>
</div>
@endsection
