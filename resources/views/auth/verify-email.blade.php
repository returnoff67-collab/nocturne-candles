@extends('layouts.app')
@section('title', __('messages.auth_verify_title') . ' — ' . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-lg mx-auto px-4 py-16">
    <div class="bg-white border border-powder rounded-2xl p-8 text-center space-y-4">
        <h1 class="font-serif text-3xl font-semibold">{{ __('messages.auth_verify_title') }}</h1>
        <p class="text-sm text-muted leading-relaxed">
            {!! __('messages.auth_verify_desc', ['email' => e(auth()->user()->email)]) !!}
        </p>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.resend_confirmation') }}</button>
        </form>
    </div>
</div>
@endsection
