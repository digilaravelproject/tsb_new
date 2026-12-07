@extends('layouts.admin')

@section('content')
    <form action="{{ Route::has('admin.settings.update') ? route('admin.settings.update') : '#' }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Clickable Settings Navigation --}}
            <div class="lg:col-span-4 xl:col-span-3 bg-surface border border-border-subtle rounded-2xl p-3 space-y-1.5">
                <p class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Settings Menu</p>

                <button type="button" data-settings-tab="identity" onclick="switchSettingsTab('identity')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Storefront Identity</p>
                        <p class="text-xs text-ink-muted mt-0.5">Site name, currency &amp; login</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="checkout" onclick="switchSettingsTab('checkout')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Checkout &amp; Integrations</p>
                        <p class="text-xs text-ink-muted mt-0.5">COD, Guest, GoKwik &amp; Shiprocket</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="shiprocket" onclick="switchSettingsTab('shiprocket')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Shiprocket API</p>
                        <p class="text-xs text-ink-muted mt-0.5">Email, password &amp; pickup</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="sms" onclick="switchSettingsTab('sms')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">SMS &amp; OTP Gateway</p>
                        <p class="text-xs text-ink-muted mt-0.5">Driver, sender ID &amp; API URL</p>
                    </div>
                </button>
            </div>

            {{-- Right Column: Active Setting Panel --}}
            <div class="lg:col-span-8 xl:col-span-9 space-y-6">
                {{-- 1. Storefront Identity --}}
                <div id="tab-panel-identity" class="settings-tab-panel bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    <div class="border-b border-border-subtle pb-4">
                        <h2 class="text-base font-bold text-ink">Storefront Identity</h2>
                        <p class="text-sm text-ink-muted mt-0.5">Manage your store name, currency symbol, and customer login experience.</p>
                    </div>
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

                {{-- 2. Checkout & Integrations --}}
                <div id="tab-panel-checkout" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    <div class="border-b border-border-subtle pb-4">
                        <h2 class="text-base font-bold text-ink">Checkout &amp; Integrations</h2>
                        <p class="text-sm text-ink-muted mt-0.5">Enable or disable checkout modes, GoKwik Smart Cart, and Shiprocket dispatch.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40">
                            <input type="checkbox" name="cod" value="1" @checked($settings['cod'] ?? true) class="rounded border-border-subtle text-plum">
                            <span class="font-medium text-ink">Enable Cash on Delivery (COD)</span>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40">
                            <input type="checkbox" name="guest_checkout" value="1" @checked($settings['guest_checkout'] ?? true) class="rounded border-border-subtle text-plum">
                            <span class="font-medium text-ink">Enable Guest Checkout</span>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40">
                            <input type="checkbox" name="gokwik_enabled" value="1" @checked($settings['gokwik_enabled'] ?? true) class="rounded border-border-subtle text-plum">
                            <span class="font-medium text-ink">Enable GoKwik Smart Cart</span>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40">
                            <input type="hidden" name="shiprocket_enabled" value="0">
                            <input type="checkbox" name="shiprocket_enabled" value="1" @checked((bool) ($settings['shiprocket_enabled'] ?? true)) class="rounded border-border-subtle text-plum">
                            <span class="font-medium text-ink">Enable Shiprocket Dispatch</span>
                        </label>
                    </div>
                </div>

                {{-- 3. Shiprocket API Configuration --}}
                <div id="tab-panel-shiprocket" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-bold text-ink">Shiprocket API Configuration</h2>
                            <p class="text-sm text-ink-muted mt-0.5">Enter your Shiprocket API user email, password, and pickup location nickname.</p>
                        </div>
                        <span class="text-xs font-semibold text-purple-700 bg-purple-50 border border-purple-200 px-2.5 py-0.5 rounded-full">Courier &amp; AWB</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="shiprocket_email" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Shiprocket Email</label>
                            <input id="shiprocket_email" type="email" name="shiprocket_email" value="{{ old('shiprocket_email', $settings['shiprocket_email'] ?? '') }}"
                                   placeholder="api-user@yourstore.com"
                                   class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                        </div>
                        <div>
                            <label for="shiprocket_password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Shiprocket Password</label>
                            <input id="shiprocket_password" type="password" name="shiprocket_password" value="{{ old('shiprocket_password', $settings['shiprocket_password'] ?? '') }}"
                                   placeholder="Enter API password"
                                   class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="shiprocket_pickup_location" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Pickup Location Name</label>
                            <input id="shiprocket_pickup_location" type="text" name="shiprocket_pickup_location" value="{{ old('shiprocket_pickup_location', $settings['shiprocket_pickup_location'] ?? 'Primary') }}"
                                   placeholder="Primary"
                                   class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                        </div>
                    </div>
                </div>

                {{-- 4. SMS & OTP Gateway --}}
                <div id="tab-panel-sms" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    <div class="border-b border-border-subtle pb-4">
                        <h2 class="text-base font-bold text-ink">SMS &amp; OTP Gateway</h2>
                        <p class="text-sm text-ink-muted mt-0.5">Configure your live SMS provider here. Use "Log / Local Testing" for OTP <span class="font-mono font-semibold text-ink">123456</span> without sending real SMS.</p>
                    </div>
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

                <div class="flex justify-end">
                    <button type="submit" class="rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-semibold px-7 py-2.5 transition-colors cursor-pointer shadow-sm">
                        Save Settings
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        function switchSettingsTab(tab) {
            document.querySelectorAll('.settings-tab-panel').forEach(p => p.classList.add('hidden'));
            const panel = document.getElementById('tab-panel-' + tab);
            if (panel) panel.classList.remove('hidden');

            document.querySelectorAll('.settings-tab-btn').forEach(btn => {
                const active = btn.dataset.settingsTab === tab;
                btn.classList.toggle('bg-plum-soft', active);
                btn.classList.toggle('text-plum', active);
                btn.classList.toggle('text-ink', !active);
                btn.classList.toggle('hover:bg-canvas', !active);

                const dot = btn.querySelector('.tab-dot');
                if (dot) {
                    dot.classList.toggle('bg-plum', active);
                    dot.classList.toggle('bg-border-subtle', !active);
                }
            });

            try { localStorage.setItem('tsb_settings_tab', tab); } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', () => {
            const hashMap = {
                '#identity': 'identity',
                '#checkout': 'checkout',
                '#shiprocket-config': 'shiprocket',
                '#shiprocket': 'shiprocket',
                '#sms': 'sms',
            };
            const fromHash = hashMap[window.location.hash];
            let saved = null;
            try { saved = localStorage.getItem('tsb_settings_tab'); } catch (e) {}
            const initial = fromHash || (document.getElementById('tab-panel-' + saved) ? saved : 'identity');
            switchSettingsTab(initial);
        });
    </script>
@endsection
