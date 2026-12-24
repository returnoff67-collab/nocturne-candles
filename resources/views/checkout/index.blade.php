@extends('layouts.app')
@section('title', __('messages.checkout_title') . $company['brand_name'])
@section('robots', 'noindex,nofollow')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
    step: 1,
    customerType: '{{ old('customer_type', $user->type) }}',
    companyId: '{{ old('company_id', $user->companies->first()?->id ?? '') }}',
    deliveryMethod: '{{ old('delivery_method', $deliveryMethods->first()['code'] ?? 'pickup') }}',
    paymentMethod: '{{ old('payment_method', $user->type === 'company' ? 'bank_transfer' : 'invoice_individual') }}'
}">
    <h1 class="font-serif text-4xl font-semibold mb-2">{{ __('messages.checkout_4step_title') }}</h1>
    <p class="text-sm text-muted mb-8">{{ __('messages.checkout_intro', ['email' => $user->email]) }}</p>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-danger/10 border border-danger/30 text-danger text-xs space-y-1">
            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
        </div>
    @endif

    {{-- Step Indicators --}}
    <div class="grid grid-cols-4 gap-2 mb-8 text-xs font-medium">
        @foreach([1 => __('messages.checkout_step_buyer'), 2 => __('messages.checkout_step_delivery'), 3 => __('messages.checkout_step_payment'), 4 => __('messages.checkout_step_confirmation')] as $s => $label)
            <button @click="step = {{ $s }}" type="button" class="py-3 px-2 rounded-xl border text-center transition" :class="step === {{ $s }} ? 'bg-accent text-white border-accent' : (step > {{ $s }} ? 'bg-pale border-powder text-ink' : 'bg-white border-line text-muted')">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="space-y-6">
        @csrf

        {{-- Step 1: Buyer --}}
        <div x-show="step === 1" class="bg-white border border-line rounded-2xl p-6 sm:p-8 space-y-4 text-sm">
            <h2 class="font-serif text-2xl font-semibold">{{ __('messages.checkout_step1_title') }}</h2>
            <div class="grid grid-cols-2 gap-3 max-w-md">
                <button @click="customerType = 'person'" type="button" class="py-2.5 rounded-xl border text-xs font-medium" :class="customerType === 'person' ? 'bg-accent text-white border-accent' : 'bg-bg border-line'">{{ __('messages.checkout_individual') }}</button>
                <button @click="customerType = 'company'; paymentMethod = 'bank_transfer'" type="button" class="py-2.5 rounded-xl border text-xs font-medium" :class="customerType === 'company' ? 'bg-accent text-white border-accent' : 'bg-bg border-line'">{{ __('messages.checkout_company') }}</button>
                <input type="hidden" name="customer_type" :value="customerType">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.checkout_contact_person') }}</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.checkout_phone') }}</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $user->phone) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
            </div>
            <div class="text-xs text-muted">{{ __('messages.checkout_account_email') }} <strong>{{ $user->email }}</strong></div>

            <div x-show="customerType === 'company'" x-cloak class="p-4 rounded-xl bg-surface border border-powder space-y-3">
                @if($user->companies->isNotEmpty())
                    <div>
                        <label class="block text-xs font-medium mb-1">{{ __('messages.checkout_select_company') }}</label>
                        <select name="company_id" x-model="companyId" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-line">
                            @foreach($user->companies as $comp)
                                <option value="{{ $comp->id }}">{{ $comp->legal_name }} (Tax ID: {{ $comp->unp_inn }})</option>
                            @endforeach
                            <option value="">{{ __('messages.checkout_new_company') }}</option>
                        </select>
                    </div>
                @endif

                <div x-show="!companyId" class="space-y-3">
                    <input type="text" name="legal_name" value="{{ old('legal_name') }}" placeholder="{{ __('messages.checkout_legal_name') }}" :required="customerType === 'company' && !companyId" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                    <input type="text" name="unp_inn" value="{{ old('unp_inn') }}" placeholder="{{ __('messages.checkout_tax_id') }}" :required="customerType === 'company' && !companyId" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                    <input type="text" name="legal_address" value="{{ old('legal_address') }}" placeholder="{{ __('messages.checkout_legal_address') }}" :required="customerType === 'company' && !companyId" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                    <input type="text" name="iban" value="{{ old('iban') }}" placeholder="{{ __('messages.checkout_iban') }}" :required="customerType === 'company' && !companyId" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="{{ __('messages.checkout_bank_name') }}" :required="customerType === 'company' && !companyId" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                        <input type="text" name="bic" value="{{ old('bic') }}" placeholder="{{ __('messages.checkout_bic') }}" :required="customerType === 'company' && !companyId" class="w-full px-3.5 py-2 rounded-xl bg-white border border-line">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button @click="step = 2" type="button" class="px-6 py-2.5 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.checkout_next_delivery') }}</button>
            </div>
        </div>

        {{-- Step 2: Delivery --}}
        <div x-show="step === 2" x-cloak class="bg-white border border-line rounded-2xl p-6 sm:p-8 space-y-4 text-sm">
            <h2 class="font-serif text-2xl font-semibold">{{ __('messages.checkout_step2_title') }}</h2>
            <div class="space-y-2.5">
                @foreach($deliveryMethods as $dm)
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-line bg-bg cursor-pointer">
                        <input type="radio" name="delivery_method" value="{{ $dm['code'] }}" x-model="deliveryMethod" class="mt-1 accent-accent">
                        <div class="flex-1">
                            <div class="font-semibold">{{ $dm['name'] }}</div>
                            <div class="text-xs text-muted">{{ $dm['description'] }}</div>
                        </div>
                        <div class="text-xs font-semibold text-accent">{{ (float)($dm['cost'] ?? 0) > 0 ? number_format((float)$dm['cost'], 2) . ' ' . $currency : __('messages.checkout_free_tbd') }}</div>
                    </label>
                @endforeach
            </div>

            <div x-show="deliveryMethod === 'eu_post'" x-cloak class="p-3.5 rounded-xl bg-surface border border-powder text-xs text-ink">
                <strong>Postal parcel limit:</strong> Maximum <strong>{{ $summary['post_max_parcel_weight_kg'] }} kg</strong> per parcel.
                Order gross weight: <strong>{{ $summary['total_weight_kg'] }} kg</strong>@if($summary['total_weight_kg'] > $summary['post_max_parcel_weight_kg']) (split into {{ $summary['postal_parcels'] }} parcels)@endif.
            </div>

            <div>
                <label class="block text-xs font-medium mb-1">{{ __('messages.checkout_delivery_address') }}</label>
                <input type="text" name="delivery_address" value="{{ old('delivery_address', $user->addresses->first()?->formatted()) }}" placeholder="{{ __('messages.checkout_delivery_placeholder') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.checkout_desired_date') }}</label>
                    <input type="date" name="desired_delivery_date" value="{{ old('desired_delivery_date') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">{{ __('messages.checkout_warehouse_comment') }}</label>
                    <input type="text" name="warehouse_comment" value="{{ old('warehouse_comment') }}" placeholder="{{ __('messages.checkout_warehouse_placeholder') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
                </div>
            </div>

            <div class="flex justify-between pt-2">
                <button @click="step = 1" type="button" class="px-5 py-2.5 rounded-xl border border-line font-medium">{{ __('messages.checkout_back') }}</button>
                <button @click="step = 3" type="button" class="px-6 py-2.5 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.checkout_next_payment') }}</button>
            </div>
        </div>

        {{-- Step 3: Payment --}}
        <div x-show="step === 3" x-cloak class="bg-white border border-line rounded-2xl p-6 sm:p-8 space-y-4 text-sm">
            <h2 class="font-serif text-2xl font-semibold">{{ __('messages.checkout_step3_title') }}</h2>
            <div class="space-y-2.5">
                @foreach($paymentMethods as $pm)
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-line {{ empty($pm['enabled']) ? 'opacity-50 bg-surface cursor-not-allowed' : 'bg-bg cursor-pointer' }}">
                        <input type="radio" name="payment_method" value="{{ $pm['code'] }}" x-model="paymentMethod" @disabled(empty($pm['enabled'])) class="mt-1 accent-accent">
                        <div>
                            <div class="font-semibold">{{ $pm['name'] }}</div>
                            <div class="text-xs text-muted">{{ $pm['description'] }}</div>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-between pt-2">
                <button @click="step = 2" type="button" class="px-5 py-2.5 rounded-xl border border-line font-medium">{{ __('messages.checkout_back') }}</button>
                <button @click="step = 4" type="button" class="px-6 py-2.5 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.checkout_next_confirmation') }}</button>
            </div>
        </div>

        {{-- Step 4: Confirmation --}}
        <div x-show="step === 4" x-cloak class="bg-white border border-powder rounded-2xl p-6 sm:p-8 space-y-5 text-sm">
            <h2 class="font-serif text-2xl font-semibold">{{ __('messages.checkout_step4_title') }}</h2>

            <div class="p-4 rounded-xl bg-surface space-y-2">
                @foreach($summary['lines'] as $line)
                    <div class="flex justify-between text-xs">
                        <span>{{ $line['product']->name }} ({{ $line['variant']->sku }}) × {{ $line['qty'] }}</span>
                        <span class="font-semibold">{{ number_format($line['line_total'], 2) }} {{ $summary['currency'] }}</span>
                    </div>
                @endforeach
                <div class="border-t border-line pt-2 flex justify-between font-semibold">
                    <span>{{ __('messages.checkout_order_total') }}</span>
                    <span>{{ number_format($summary['total'], 2) }} {{ $summary['currency'] }}</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium mb-1">{{ __('messages.checkout_order_comment') }}</label>
                <textarea name="comment" rows="2" class="w-full px-3.5 py-2 rounded-xl bg-bg border border-line">{{ old('comment', $summary['cart']->comment) }}</textarea>
            </div>

            <div class="space-y-2 text-xs text-muted">
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="accept_offer" value="1" required class="mt-0.5 accent-accent">
                    <span>{!! __('messages.checkout_accept_offer', ['offer' => e(route('legal.show', 'offer')), 'wholesale' => e(route('legal.show', 'wholesale-terms'))]) !!}</span>
                </label>
                <label class="flex items-start gap-2">
                    <input type="checkbox" name="accept_privacy" value="1" required class="mt-0.5 accent-accent">
                    <span>{!! __('messages.checkout_accept_privacy', ['privacy' => e(route('legal.show', 'privacy'))]) !!}</span>
                </label>
            </div>

            <div class="flex justify-between pt-2">
                <button @click="step = 3" type="button" class="px-5 py-2.5 rounded-xl border border-line font-medium">{{ __('messages.checkout_back') }}</button>
                <button type="submit" class="px-8 py-3 rounded-xl bg-accent text-white font-medium hover:bg-accent-hover transition">{{ __('messages.checkout_submit') }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
