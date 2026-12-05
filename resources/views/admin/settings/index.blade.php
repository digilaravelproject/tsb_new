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
                <div class="sm:col-span-2">
                    <label for="user_login_mode" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Customer Login Method</label>
                    @php
                        $loginMode = old('user_login_mode', $settings['user_login_mode'] ?? 'otp_only');
                    @endphp
                    <select id="user_login_mode" name="user_login_mode"
                            class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                        <option value="otp_only" @selected($loginMode === 'otp_only')>Mobile + OTP Only</option>
                        <option value="password_only" @selected($loginMode === 'password_only')>Email &amp; Password Only</option>
                        <option value="both" @selected($loginMode === 'both')>Both (OTP + Email/Password)</option>
                    </select>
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

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-ink">SMS &amp; OTP Gateway (DB Managed)</h2>
            <p class="text-xs text-ink-muted">Configure your live SMS provider here. Use "Log / Local Testing" for OTP <span class="font-mono font-semibold">123456</span> without sending real SMS.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="sms_driver" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">SMS Driver</label>
                    @php $smsDriver = old('sms_driver', $settings['sms_driver'] ?? 'log'); @endphp
                    <select id="sms_driver" name="sms_driver" class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm">
                        <option value="log" @selected($smsDriver === 'log')>Log / Local Testing (Default OTP: 123456)</option>
                        <option value="custom" @selected($smsDriver === 'custom')>Custom HTTP API (dtasit.ai / MSG91 / etc.)</option>
                        <option value="twilio" @selected($smsDriver === 'twilio')>Twilio</option>
                    </select>
                </div>
                <div>
                    <label for="sms_custom_method" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">HTTP Method</label>
                    @php $smsMethod = old('sms_custom_method', $settings['sms_custom_method'] ?? 'GET'); @endphp
                    <select id="sms_custom_method" name="sms_custom_method" class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm">
                        <option value="GET" @selected($smsMethod === 'GET')>GET</option>
                        <option value="POST" @selected($smsMethod === 'POST')>POST</option>
                    </select>
                </div>
                <div>
                    <label for="sms_sender_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sender ID</label>
                    <input id="sms_sender_id" type="text" name="sms_sender_id" value="{{ old('sms_sender_id', $settings['sms_sender_id'] ?? 'SECBTQ') }}"
                           class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="sms_dlt_template_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">DLT Template ID</label>
                    <input id="sms_dlt_template_id" type="text" name="sms_dlt_template_id" value="{{ old('sms_dlt_template_id', $settings['sms_dlt_template_id'] ?? '') }}"
                           class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm font-mono">
                </div>
                <div class="sm:col-span-2">
                    <label for="sms_custom_url" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Custom API URL</label>
                    <input id="sms_custom_url" type="text" name="sms_custom_url" value="{{ old('sms_custom_url', $settings['sms_custom_url'] ?? '') }}"
                           placeholder="https://provider.com/api/send?to=@{{number}}&msg=@{{message}}&template=@{{dlt_template_id}}"
                           class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm font-mono">
                    <p class="text-xs text-ink-muted mt-1">Placeholders: <code>@{{number}}</code>, <code>@{{message}}</code>, <code>@{{dlt_template_id}}</code></p>
                </div>
            </div>
        </div>

        <button type="submit" class="rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium px-6 py-2.5 transition-colors cursor-pointer">
            Save Settings
        </button>
    </form>
@endsection
