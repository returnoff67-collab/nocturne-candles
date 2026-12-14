@extends('layouts.app')
@section('title', __('messages.err_404_title') . ' — ' . ($company['brand_name'] ?? '[BRAND]'))
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-24 text-center">
    <div class="font-serif text-6xl text-accent mb-4">404</div>
    <h1 class="font-serif text-3xl font-semibold mb-3">{{ __('messages.err_404_title') }}</h1>
    <p class="text-muted mb-8">{{ __('messages.err_404_desc') }}</p>
    <div class="flex justify-center gap-3">
        <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.err_404_home') }}</a>
        <a href="{{ route('catalog.index') }}" class="px-6 py-3 rounded-xl border border-line text-ink text-sm font-medium hover:bg-surface transition">{{ __('messages.err_404_catalog') }}</a>
    </div>
</div>
@endsection
