@extends('layouts.app')
@section('title', __('messages.err_500_title') . ' — ' . ($company['brand_name'] ?? '[BRAND]'))
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-24 text-center">
    <div class="font-serif text-6xl text-accent mb-4">500</div>
    <h1 class="font-serif text-3xl font-semibold mb-3">{{ __('messages.err_500_title') }}</h1>
    <p class="text-muted mb-8">{{ __('messages.err_500_desc', ['email' => $company['email_info'] ?? 'info@[domain].com']) }}</p>
    <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.err_404_home') }}</a>
</div>
@endsection
