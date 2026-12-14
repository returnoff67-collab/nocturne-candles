@extends('layouts.app')
@section('title', __('messages.nav_private_label') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <h1 class="font-serif text-4xl font-semibold">{{ __('messages.page_pl_title') }}</h1>
    <p class="text-muted leading-relaxed">{{ __('messages.page_pl_sub') }}</p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-line rounded-2xl p-6"><h3 class="font-serif text-xl font-semibold mb-2">{{ __('messages.page_pl_labels_title') }}</h3><p class="text-sm text-muted">{{ __('messages.page_pl_labels_desc') }}</p></div>
        <div class="bg-white border border-line rounded-2xl p-6"><h3 class="font-serif text-xl font-semibold mb-2">{{ __('messages.page_pl_gift_title') }}</h3><p class="text-sm text-muted">{{ __('messages.page_pl_gift_desc') }}</p></div>
        <div class="bg-white border border-line rounded-2xl p-6"><h3 class="font-serif text-xl font-semibold mb-2">{{ __('messages.page_pl_engraving_title') }}</h3><p class="text-sm text-muted">{{ __('messages.page_pl_engraving_desc') }}</p></div>
    </div>
    <a href="{{ route('wholesale') }}#wholesale-request" class="inline-block px-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:bg-accent-hover transition">{{ __('messages.page_pl_btn') }}</a>
</div>
@endsection
