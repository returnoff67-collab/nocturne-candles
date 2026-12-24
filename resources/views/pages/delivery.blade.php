@extends('layouts.app')
@section('title', __('messages.nav_delivery') . ' — ' . $company['brand_name'])
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <h1 class="font-serif text-4xl font-semibold">{{ __('messages.page_delivery_title') }}</h1>
    <p class="text-muted">{!! __('messages.page_delivery_sub', ['amount' => e($freeThreshold), 'currency' => e($currency)]) !!}</p>

    <div class="p-4 rounded-2xl bg-surface border border-powder text-sm text-ink">
        <strong>Postal Delivery Weight Limit:</strong> Maximum weight per parcel for postal delivery across Europe is <strong>{{ $maxParcelWeight }} kg</strong>. Heavier wholesale orders are automatically split into multiple parcels or shipped via pallet freight.
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($methods as $m)
            @if(!empty($m['enabled']))
                <div class="bg-white border border-line rounded-2xl p-6">
                    <h2 class="font-serif text-xl font-semibold mb-2">{{ $m['name'] }}</h2>
                    <p class="text-sm text-muted mb-3">{{ $m['description'] }}</p>
                    @if(!empty($m['max_weight_kg']) || ($m['code'] ?? '') === 'eu_post')
                        <div class="text-xs text-muted mb-2">
                            Maximum weight per parcel: <strong class="text-ink">{{ $m['max_weight_kg'] ?? $maxParcelWeight }} kg</strong>
                        </div>
                    @endif
                    <div class="text-sm font-semibold text-accent">
                        {{ (float)($m['cost'] ?? 0) > 0 ? number_format((float)$m['cost'], 2) . ' ' . $currency : __('messages.page_delivery_free') }}
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection
