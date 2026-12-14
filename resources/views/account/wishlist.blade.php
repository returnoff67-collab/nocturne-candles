@extends('account.layout')
@section('title', __('messages.acc_wishlist') . ' — ' . $company['brand_name'])
@section('account_content')
<div class="bg-white border border-line rounded-2xl p-6">
    <h1 class="font-serif text-3xl font-semibold mb-6">{{ __('messages.acc_wishlist_title') }}</h1>
    @if($items->isEmpty())
        <p class="text-sm text-muted">{{ __('messages.acc_wishlist_empty') }}</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $w)
                @if($w->product)<x-product-card :product="$w->product" />@endif
            @endforeach
        </div>
    @endif
</div>
@endsection
