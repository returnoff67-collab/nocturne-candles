@extends('layouts.app')
@section('title', __('messages.auth_reset_title') . ' — ' . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white border border-line rounded-2xl p-8">
        <h1 class="font-serif text-3xl font-semibold mb-4">{{ __('messages.auth_reset_title') }}</h1>
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4 text-sm">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="email" name="email" value="{{ old('email', $email) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="password" name="password" required placeholder="{{ __('messages.auth_reset_new') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="password" name="password_confirmation" required placeholder="{{ __('messages.auth_reset_confirm') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <button type="submit" class="w-full py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.auth_reset_btn') }}</button>
        </form>
    </div>
</div>
@endsection
