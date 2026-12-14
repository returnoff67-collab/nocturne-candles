@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-3">
            <div class="bg-white border border-line rounded-2xl p-5 space-y-1 text-sm">
                <div class="px-3 pb-3 mb-2 border-b border-line">
                    <div class="font-serif text-xl font-semibold">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-muted">{{ auth()->user()->email }}</div>
                </div>
                <a href="{{ route('account.index') }}" class="block px-3 py-2 rounded-xl hover:bg-surface {{ request()->routeIs('account.index') ? 'bg-surface font-semibold text-accent' : '' }}">{{ __('messages.acc_profile_security') }}</a>
                <a href="{{ route('account.orders') }}" class="block px-3 py-2 rounded-xl hover:bg-surface {{ request()->routeIs('account.orders*') ? 'bg-surface font-semibold text-accent' : '' }}">{{ __('messages.acc_my_orders') }}</a>
                <a href="{{ route('account.companies') }}" class="block px-3 py-2 rounded-xl hover:bg-surface {{ request()->routeIs('account.companies') ? 'bg-surface font-semibold text-accent' : '' }}">{{ __('messages.acc_companies_details') }}</a>
                <a href="{{ route('account.addresses') }}" class="block px-3 py-2 rounded-xl hover:bg-surface {{ request()->routeIs('account.addresses') ? 'bg-surface font-semibold text-accent' : '' }}">{{ __('messages.acc_delivery_addresses') }}</a>
                <a href="{{ route('account.wishlist') }}" class="block px-3 py-2 rounded-xl hover:bg-surface {{ request()->routeIs('account.wishlist') ? 'bg-surface font-semibold text-accent' : '' }}">{{ __('messages.acc_wishlist') }}</a>
                @if(auth()->user()->isVerifiedWholesale())
                    <a href="{{ route('account.pricelist') }}" class="block px-3 py-2 rounded-xl bg-pale/60 text-ink font-medium hover:bg-pale">{{ __('messages.acc_download_pricelist') }}</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-3 border-t border-line mt-2">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-danger hover:bg-danger/10">{{ __('messages.acc_signout') }}</button>
                </form>
            </div>
        </aside>
        <div class="lg:col-span-9">
            @yield('account_content')
        </div>
    </div>
</div>
@endsection
