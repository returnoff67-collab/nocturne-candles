@extends('layouts.app')
@section('title', __('messages.auth_register_title') . ' — ' . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-xl mx-auto px-4 py-14" x-data="{ type: '{{ old('type', 'person') }}' }">
    <div class="bg-white border border-line rounded-2xl p-8">
        <h1 class="font-serif text-3xl font-semibold mb-2">{{ __('messages.auth_register_title') }}</h1>
        <p class="text-xs text-muted mb-6">{{ __('messages.auth_register_sub') }}</p>
        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-danger/10 text-danger text-xs space-y-1">
                @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('register') }}" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-medium mb-2">{{ __('messages.auth_account_type') }}</label>
                <div class="grid grid-cols-2 gap-3">
                    <button @click="type = 'person'" type="button" class="py-2.5 rounded-xl border text-xs font-medium transition" :class="type === 'person' ? 'bg-accent text-white border-accent' : 'bg-bg border-line text-ink'">{{ __('messages.auth_type_person') }}</button>
                    <button @click="type = 'company'" type="button" class="py-2.5 rounded-xl border text-xs font-medium transition" :class="type === 'company' ? 'bg-accent text-white border-accent' : 'bg-bg border-line text-ink'">{{ __('messages.auth_type_company') }}</button>
                </div>
                <input type="hidden" name="type" :value="type">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.auth_full_name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.auth_phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">{{ __('messages.auth_email') }} *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            </div>

            <div x-show="type === 'company'" x-cloak class="p-4 rounded-xl bg-surface border border-powder space-y-3">
                <div class="text-xs font-semibold text-ink">{{ __('messages.auth_company_details') }}</div>
                <input type="text" name="legal_name" value="{{ old('legal_name') }}" placeholder="{{ __('messages.checkout_legal_name') }}" :required="type === 'company'" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="unp_inn" value="{{ old('unp_inn') }}" placeholder="{{ __('messages.tax_id') }} *" :required="type === 'company'" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                    <input type="text" name="contact_position" value="{{ old('contact_position') }}" placeholder="{{ __('messages.auth_contact_position') }}" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                </div>
                <input type="text" name="legal_address" value="{{ old('legal_address') }}" placeholder="{{ __('messages.checkout_legal_address') }}" :required="type === 'company'" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                <input type="text" name="iban" value="{{ old('iban') }}" placeholder="{{ __('messages.checkout_iban') }}" :required="type === 'company'" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="{{ __('messages.checkout_bank_name') }}" :required="type === 'company'" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                    <input type="text" name="bic" value="{{ old('bic') }}" placeholder="{{ __('messages.checkout_bic') }}" :required="type === 'company'" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.auth_password_label') }}</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.auth_confirm_password') }}</label>
                    <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
            </div>

            <label class="flex items-start gap-2 text-xs text-muted">
                <input type="checkbox" name="consent" value="1" required class="mt-0.5 accent-accent">
                <span>{!! __('messages.auth_consent', ['privacy' => e(route('legal.show', 'privacy'))]) !!}</span>
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.auth_register_btn') }}</button>
        </form>
    </div>
</div>
@endsection
