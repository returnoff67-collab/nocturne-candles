@extends('account.layout')
@section('title', __('messages.acc_delivery_addresses') . ' — ' . $company['brand_name'])
@section('account_content')
<div class="space-y-6">
    <div class="bg-white border border-line rounded-2xl p-6">
        <h1 class="font-serif text-3xl font-semibold mb-4">{{ __('messages.acc_addresses_title') }}</h1>
        @if($addresses->isEmpty())
            <p class="text-sm text-muted">{{ __('messages.acc_no_addresses') }}</p>
        @else
            <div class="space-y-3">
                @foreach($addresses as $addr)
                    <div class="p-4 rounded-xl bg-bg border border-line flex items-center justify-between text-sm">
                        <div>
                            <div class="font-semibold">{{ $addr->label ?: $addr->city }}</div>
                            <div class="text-xs text-muted">{{ $addr->formatted() }}</div>
                        </div>
                        <form method="POST" action="{{ route('account.addresses.delete', $addr) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-danger hover:underline">{{ __('messages.acc_delete') }}</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white border border-line rounded-2xl p-6">
        <h2 class="font-serif text-2xl font-semibold mb-4">{{ __('messages.acc_add_address') }}</h2>
        <form method="POST" action="{{ route('account.addresses.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            @csrf
            <input type="text" name="label" placeholder="{{ __('messages.acc_address_label') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="city" required placeholder="{{ __('messages.acc_address_city') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="address" required placeholder="{{ __('messages.acc_address_street') }}" class="sm:col-span-2 px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="postcode" placeholder="{{ __('messages.acc_address_postcode') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="comment" placeholder="{{ __('messages.acc_address_comment') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <div class="sm:col-span-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.acc_save_address') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
