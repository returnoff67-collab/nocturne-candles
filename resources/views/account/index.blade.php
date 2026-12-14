@extends('account.layout')
@section('title', __('messages.account_title') . ' — ' . $company['brand_name'])
@section('account_content')
<div class="space-y-6">
    <div class="bg-white border border-line rounded-2xl p-6">
        <h1 class="font-serif text-3xl font-semibold mb-4">{{ __('messages.acc_profile_title') }}</h1>
        <form method="POST" action="{{ route('account.profile') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-medium mb-1">{{ __('messages.acc_full_name') }}</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">{{ __('messages.auth_phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium mb-1">{{ __('messages.acc_email_note') }}</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-accent text-white text-xs font-medium hover:bg-accent-hover transition">{{ __('messages.acc_save_profile') }}</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-line rounded-2xl p-6">
        <h2 class="font-serif text-2xl font-semibold mb-4">{{ __('messages.acc_change_password') }}</h2>
        <form method="POST" action="{{ route('account.password') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            @csrf
            <input type="password" name="current_password" required placeholder="{{ __('messages.acc_current_password') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="password" name="password" required placeholder="{{ __('messages.acc_new_password') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <input type="password" name="password_confirmation" required placeholder="{{ __('messages.auth_reset_confirm') }}" class="px-3.5 py-2.5 rounded-xl bg-bg border border-line">
            <div class="sm:col-span-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl border border-line text-xs font-medium hover:bg-surface">{{ __('messages.acc_update_password') }}</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-line rounded-2xl p-6 flex items-center justify-between">
        <div>
            <div class="font-semibold text-sm">{{ __('messages.acc_delete_account') }}</div>
            <div class="text-xs text-muted">{{ __('messages.acc_delete_account_desc') }}</div>
        </div>
        <form method="POST" action="{{ route('account.delete') }}" onsubmit="return confirm('{{ __('messages.acc_delete_confirm') }}')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-xl border border-danger text-danger text-xs font-medium hover:bg-danger/10">{{ __('messages.acc_delete_account') }}</button>
        </form>
    </div>
</div>
@endsection
