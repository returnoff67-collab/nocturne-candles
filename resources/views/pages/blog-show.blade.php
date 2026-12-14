@extends('layouts.app')
@section('title', ($post->seo_title ?: $post->title) . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('blog.index') }}" class="text-xs text-accent hover:underline">{{ __('messages.page_back_to_blog') }}</a>
    <h1 class="font-serif text-4xl font-semibold mt-4 mb-2">{{ $post->title }}</h1>
    <div class="text-xs text-muted mb-8">{{ $post->published_at?->format('d.m.Y') }}</div>
    <div class="bg-white border border-line rounded-2xl p-8 prose max-w-none text-sm leading-relaxed">
        {!! $post->content !!}
    </div>
</div>
@endsection
