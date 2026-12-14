@extends('account.layout')
@section('title', __('messages.acc_companies_details') . ' — ' . $company['brand_name'])
@section('account_content')
<div class="space-y-6">
    <div class="bg-white border border-line rounded-2xl p-6">
        <h1 class="font-serif text-3xl font-semibold mb-4">{{ __('messages.acc_companies_title') }}</h1>
        @if($companies->isEmpty())
            <p class="text-sm text-muted">{{ __('messages.acc_no_companies') }}</p>
        @else
            <div class="space-y-4">
                @foreach($companies as $comp)
                    <div class="p-4 rounded-xl bg-bg border border-line flex flex-wrap justify-between gap-4 text-sm">
                        <div>
                            <div class="font-semibold">{{ $comp->legal_name }}</div>
                            <div class="text-xs text-muted">{{ __('messages.acc_tax_id') }} {{ $comp->unp_inn }} · {{ __('messages.acc_iban') }} {{ $comp->iban }} · {{ $comp->bank_name }} ({{ $comp->bic }})</div>
                            <div class="text-xs text-muted">{{ $comp->legal_address }}</div>
                        </div>
                        <div>
                            @if($comp->is_verified)
                                <span class="px-3 py-1 rounded-full bg-success/15 text-success text-xs font-medium">{{ __('messages.acc_verified_wholesale') }}</span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-pale text-ink text-xs font-medium">{{ __('messages.acc_pending_verification') }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white border border-line rounded-2xl p-6">
        <h2 class="font-serif text-2xl font-semibold mb-4">{{ __('messages.acc_add_company') }}</h2>
        <form method="POST" action="{{ route('account.companies.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            @csrf
            <input type="text" name="legal_name" required placeholder="{{ __('messages.checkout_legal_name') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="unp_inn" required placeholder="{{ __('messages.tax_id') }} *" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="legal_address" required placeholder="{{ __('messages.checkout_legal_address') }}" class="sm:col-span-2 px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="iban" required placeholder="{{ __('messages.checkout_iban') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="bank_name" required placeholder="{{ __('messages.checkout_bank_name') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="bic" required placeholder="{{ __('messages.checkout_bic') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="text" name="contact_position" placeholder="{{ __('messages.acc_contact_person_position') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <div class="sm:col-span-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.acc_save_company') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
