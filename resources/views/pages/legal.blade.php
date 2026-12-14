@extends('layouts.app')
@section('title', ($page->seo_title ?: $page->title) . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-serif text-4xl font-semibold mb-6">{{ $page->title }}</h1>
    <div class="bg-white border border-line rounded-2xl p-8 prose max-w-none text-sm text-ink leading-relaxed">
        {!! $page->content !!}
    </div>
</div>
@endsection
