@extends('layouts.app')
@section('title', __('messages.nav_faq') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-serif text-4xl font-semibold mb-8">{{ __('messages.page_faq_title') }}</h1>
    <div class="space-y-8">
        @foreach($faqs as $section => $items)
            <div>
                <h2 class="font-serif text-2xl font-semibold mb-4">{{ $section }}</h2>
                <div class="space-y-3">
                    @foreach($items as $faq)
                        <div x-data="{ open: false }" class="bg-white border border-line rounded-2xl">
                            <button @click="open = !open" type="button" class="w-full px-6 py-4 text-left font-medium text-sm flex items-center justify-between gap-4">
                                <span>{{ $faq->question }}</span>
                                <span class="text-accent" x-text="open ? '−' : '+'"></span>
                            </button>
                            <div x-show="open" x-collapse x-cloak class="px-6 pb-4 text-sm text-muted leading-relaxed">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
