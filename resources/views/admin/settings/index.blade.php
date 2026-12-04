@extends('layouts.admin')

@section('content')
    <form action="{{ Route::has('admin.settings.update') ? route('admin.settings.update') : '#' }}" method="POST" class="max-w-3xl space-y-6">
        @csrf
        <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-ink">Storefront Identity</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Site Name</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'The Secret Boutique') }}"
                           class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Currency Symbol</label>
                    <input type="text" name="cur_sym" value="{{ old('cur_sym', $settings['cur_sym'] ?? '₹') }}"
                           class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-ink">Checkout &amp; Integrations</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="cod" value="1" @checked($settings['cod'] ?? true) class="rounded border-border-subtle text-plum">
                    <span>Enable Cash on Delivery (COD)</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="guest_checkout" value="1" @checked($settings['guest_checkout'] ?? true) class="rounded border-border-subtle text-plum">
                    <span>Enable Guest Checkout</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="gokwik_enabled" value="1" @checked($settings['gokwik_enabled'] ?? true) class="rounded border-border-subtle text-plum">
                    <span>Enable GoKwik Smart Cart</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="shiprocket_enabled" value="1" @checked($settings['shiprocket_enabled'] ?? true) class="rounded border-border-subtle text-plum">
                    <span>Enable Shiprocket Dispatch</span>
                </label>
            </div>
        </div>

        <button type="submit" class="rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium px-6 py-2.5 transition-colors cursor-pointer">
            Save Settings
        </button>
    </form>
@endsection
