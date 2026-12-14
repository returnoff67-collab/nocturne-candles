@extends('layouts.app')
@section('title', __('messages.nav_blog') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-serif text-4xl font-semibold mb-8">{{ __('messages.page_blog_title') }}</h1>
    @if($posts->isEmpty())
        <div class="bg-white border border-line rounded-2xl p-10 text-center text-muted text-sm">{{ __('messages.page_blog_empty') }}</div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="bg-white border border-line rounded-2xl overflow-hidden hover:border-powder transition">
                    <div class="p-6">
                        <div class="text-xs text-muted mb-2">{{ $post->published_at?->format('d.m.Y') }}</div>
                        <h2 class="font-serif text-xl font-semibold mb-2">{{ $post->title }}</h2>
                        <p class="text-xs text-muted line-clamp-3">{{ $post->excerpt }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
