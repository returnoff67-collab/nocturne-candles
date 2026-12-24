@extends('layouts.app')
@section('title', __('messages.nav_hotels') . ' — ' . $company['brand_name'])
@section('content')
<div class="bg-surface border-b border-line py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block px-3 py-1 rounded-full bg-pale text-xs font-medium mb-3">{{ __('messages.page_hotels_badge') }}</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-ink max-w-3xl">
            {{ __('messages.page_hotels_title') }}
        </h1>
        <p class="text-muted mt-4 max-w-2xl">{{ __('messages.page_hotels_sub') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([
            [__('messages.page_hotels_card1_title'), __('messages.page_hotels_card1_desc')],
            [__('messages.page_hotels_card2_title'), __('messages.page_hotels_card2_desc')],
            [__('messages.page_hotels_card3_title'), __('messages.page_hotels_card3_desc')],
        ] as [$title, $desc])
            <div class="bg-white border border-line rounded-2xl p-6">
                <h2 class="font-serif text-2xl font-semibold mb-2">{{ $title }}</h2>
                <p class="text-sm text-muted leading-relaxed">{{ $desc }}</p>
            </div>
        @endforeach
    </div>

    @if($clientLogos->isNotEmpty())
        <div class="bg-white border border-line rounded-2xl p-8">
            <h2 class="font-serif text-2xl font-semibold mb-6 text-center">{{ __('messages.page_partners') }}</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 items-center">
                @foreach($clientLogos as $logo)
                    <div class="p-4 rounded-xl bg-bg border border-line flex items-center justify-center">
                        <img src="{{ asset('storage/' . $logo->logo_path) }}" alt="{{ $logo->name }}" class="max-h-10 object-contain">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div id="hotel-offer" class="max-w-3xl mx-auto bg-white border border-powder rounded-2xl p-8">
        <h2 class="font-serif text-3xl font-semibold mb-2">{{ __('messages.page_hotel_offer_title') }}</h2>
        <p class="text-sm text-muted mb-6">{{ __('messages.page_hotel_offer_sub') }}</p>
        <form action="{{ route('leads.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            @csrf
            <input type="hidden" name="type" value="hotel">
            <input type="text" name="company" required placeholder="{{ __('messages.page_hotel_chain') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="name" required placeholder="{{ __('messages.page_hotel_contact') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="email" name="email" required placeholder="{{ __('messages.auth_email') }} *" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="phone" placeholder="{{ __('messages.auth_phone') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="number" name="properties_count" min="1" placeholder="{{ __('messages.page_hotel_properties') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="number" name="rooms_count" min="1" placeholder="{{ __('messages.page_hotel_rooms_count') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <div class="sm:col-span-2">
                <textarea name="message" rows="3" placeholder="{{ __('messages.page_hotel_items') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-start gap-2 text-xs text-muted">
                    <input type="checkbox" name="consent" value="1" required class="mt-0.5 accent-accent">
                    <span>{!! __('messages.page_privacy_consent', ['privacy' => e(route('legal.show', 'privacy'))]) !!}</span>
                </label>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.page_hotel_submit') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
