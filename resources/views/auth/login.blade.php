@extends('layouts.app')
@section('title', __('messages.auth_signin_title') . ' — ' . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white border border-line rounded-2xl p-8">
        <h1 class="font-serif text-3xl font-semibold mb-2">{{ __('messages.auth_signin_title') }}</h1>
        <p class="text-xs text-muted mb-6">{{ __('messages.auth_signin_sub') }}</p>
        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-danger/10 text-danger text-xs">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-medium mb-1">{{ __('messages.auth_email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">{{ __('messages.auth_password') }}</label>
                <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="accent-accent"> {{ __('messages.auth_remember') }}</label>
                <a href="{{ route('password.request') }}" class="text-accent hover:underline">{{ __('messages.auth_forgot') }}</a>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.auth_signin_btn') }}</button>
        </form>
        <div class="mt-6 pt-5 border-t border-line text-center text-xs text-muted">
            {{ __('messages.auth_new_client') }} <a href="{{ route('register') }}" class="text-accent font-medium hover:underline">{{ __('messages.auth_create_account') }}</a>
        </div>
    </div>
</div>
@endsection
