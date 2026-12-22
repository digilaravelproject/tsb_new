@extends('layouts.admin')

@section('content')
    <form action="{{ Route::has('admin.settings.update') ? route('admin.settings.update') : '#' }}" method="POST" enctype="multipart/form-data">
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
                        <p class="text-xs text-ink-muted mt-0.5">Site name, contact &amp; login</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="home_marquee" onclick="switchSettingsTab('home_marquee')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Home Marquee</p>
                        <p class="text-xs text-ink-muted mt-0.5">Categories banner scrolling text</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="home_latest" onclick="switchSettingsTab('home_latest')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Our Latest Arrivals</p>
                        <p class="text-xs text-ink-muted mt-0.5">Manage category tabs &amp; order</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="home_fresh_arrivals" onclick="switchSettingsTab('home_fresh_arrivals')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Fresh Arrivals</p>
                        <p class="text-xs text-ink-muted mt-0.5">Background, text, link &amp; products</p>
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

                <button type="button" data-settings-tab="smart_cart" onclick="switchSettingsTab('smart_cart')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Smart Cart &amp; Offers</p>
                        <p class="text-xs text-ink-muted mt-0.5">BOGO, coupons &amp; free shipping</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="razorpay" onclick="switchSettingsTab('razorpay')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Razorpay Payments</p>
                        <p class="text-xs text-ink-muted mt-0.5">Key ID, secret &amp; webhook</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="shiprocket" onclick="switchSettingsTab('shiprocket')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">Shiprocket API</p>
                        <p class="text-xs text-ink-muted mt-0.5">Credentials, pickup &amp; auto-push</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="sms" onclick="switchSettingsTab('sms')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">SMS &amp; OTP Gateway</p>
                        <p class="text-xs text-ink-muted mt-0.5">OTP channel, driver &amp; API URL</p>
                    </div>
                </button>

                <button type="button" data-settings-tab="gokwik" onclick="switchSettingsTab('gokwik')"
                        class="settings-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition-colors cursor-pointer flex items-start gap-3">
                    <span class="mt-0.5 w-2 h-2 rounded-full shrink-0 tab-dot"></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">GoKwik &amp; KwikPass</p>
                        <p class="text-xs text-ink-muted mt-0.5">Master switch, keys &amp; smart cart</p>
                    </div>
                </button>
            </div>

            {{-- Right Column: Active Setting Panel --}}
            <div class="lg:col-span-8 xl:col-span-9 space-y-6">
                {{-- 1. Storefront Identity --}}
                <div id="tab-panel-identity" class="settings-tab-panel bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    <div class="border-b border-border-subtle pb-4">
                        <h2 class="font-serif text-lg font-semibold text-ink">Storefront Identity</h2>
                        <p class="text-sm text-ink-muted mt-0.5">Manage your store name, tagline, contact details, currency, and customer login experience.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="site_name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Site Name</label>
                            <input id="site_name" type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'The Secret Boutique') }}"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="cur_sym" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Currency Symbol</label>
                            <input id="cur_sym" type="text" name="cur_sym" value="{{ old('cur_sym', $settings['cur_sym'] ?? '₹') }}"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="site_tagline" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Site Tagline</label>
                            <input id="site_tagline" type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                                   placeholder="Luxury Intimate Wellness &amp; Lingerie"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="contact_email" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Contact Email</label>
                            <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                                   placeholder="concierge@thesecretboutique.in"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="contact_phone" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Contact Phone</label>
                            <input id="contact_phone" type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                                   placeholder="+91 98765 43210"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="store_address" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Store Address</label>
                            <textarea id="store_address" name="store_address" rows="2"
                                      placeholder="Atelier address for invoices &amp; footer"
                                      class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="user_login_mode" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Customer Login Method</label>
                            @php
                                $loginMode = old('user_login_mode', $settings['user_login_mode'] ?? 'otp_only');
                            @endphp
                            <select id="user_login_mode" name="user_login_mode"
                                    class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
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
                        <h2 class="font-serif text-lg font-semibold text-ink">Checkout &amp; Integrations</h2>
                        <p class="text-sm text-ink-muted mt-0.5">Enable or disable checkout modes, Razorpay, GoKwik Smart Cart, and Shiprocket dispatch.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40">
                            <input type="hidden" name="cod" value="0">
                            <input type="checkbox" name="cod" value="1" @checked(filter_var($settings['cod'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="mt-0.5 rounded border-border-subtle text-plum">
                            <div>
                                <span class="font-medium text-ink block">Enable Cash on Delivery (COD)</span>
                                <span class="text-xs text-ink-muted">Allow customers to pay in cash upon delivery.</span>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40">
                            <input type="hidden" name="guest_checkout" value="0">
                            <input type="checkbox" name="guest_checkout" value="1" @checked(filter_var($settings['guest_checkout'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="mt-0.5 rounded border-border-subtle text-plum">
                            <div>
                                <span class="font-medium text-ink block">Enable Guest Checkout</span>
                                <span class="text-xs text-ink-muted">Allow shoppers to complete orders without creating an account.</span>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 p-4 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40">
                            <input type="hidden" name="shiprocket_enabled" value="0">
                            <input type="checkbox" name="shiprocket_enabled" value="1" @checked(filter_var($settings['shiprocket_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="mt-0.5 rounded border-border-subtle text-plum">
                            <div>
                                <span class="font-medium text-ink block">Enable Shiprocket Dispatch</span>
                                <span class="text-xs text-ink-muted">Sync orders and generate AWBs via Shiprocket.</span>
                            </div>
                        </label>
                        <div class="flex flex-col gap-2">
                            <button type="button" onclick="switchSettingsTab('razorpay')" class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-plum/25 bg-plum-soft/40 cursor-pointer hover:bg-plum-soft text-left">
                                <span class="font-medium text-plum">Razorpay Payment Gateway</span>
                                <span class="text-xs font-semibold text-plum">Configure &rarr;</span>
                            </button>
                            <button type="button" onclick="switchSettingsTab('gokwik')" class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-plum/25 bg-plum-soft/40 cursor-pointer hover:bg-plum-soft text-left">
                                <span class="font-medium text-plum">GoKwik &amp; KwikPass Settings</span>
                                <span class="text-xs font-semibold text-plum">Open Tab &rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 2b. Razorpay Payments --}}
                <div id="tab-panel-razorpay" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-lg font-semibold text-ink">Razorpay Payments</h2>
                            <p class="text-sm text-ink-muted mt-0.5">Configure Razorpay API credentials for UPI, cards, netbanking, and webhook verification.</p>
                        </div>
                        <span class="text-xs font-semibold text-plum bg-plum-soft border border-plum/20 px-2.5 py-0.5 rounded-full">Prepaid Gateway</span>
                    </div>
                    <div>
                        <label class="flex items-center gap-3 p-4 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40 text-sm">
                            <input type="hidden" name="razorpay_enabled" value="0">
                            <input type="checkbox" name="razorpay_enabled" value="1" @checked(filter_var($settings['razorpay_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                            <div>
                                <span class="font-semibold text-ink block">Enable Razorpay Checkout</span>
                                <span class="text-xs text-ink-muted">Show Razorpay online payment option on storefront checkout.</span>
                            </div>
                        </label>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="razorpay_key_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Razorpay Key ID</label>
                            <input id="razorpay_key_id" type="text" name="razorpay_key_id" value="{{ old('razorpay_key_id', $settings['razorpay_key_id'] ?? '') }}"
                                   placeholder="rzp_live_xxxxxxxxxxxxxx"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="razorpay_key_secret" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Razorpay Key Secret</label>
                            <input id="razorpay_key_secret" type="password" name="razorpay_key_secret" value="{{ old('razorpay_key_secret', $settings['razorpay_key_secret'] ?? '') }}"
                                   placeholder="Enter Razorpay Key Secret"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="razorpay_webhook_secret" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Razorpay Webhook Secret</label>
                            <input id="razorpay_webhook_secret" type="password" name="razorpay_webhook_secret" value="{{ old('razorpay_webhook_secret', $settings['razorpay_webhook_secret'] ?? '') }}"
                                   placeholder="Enter Webhook Signing Secret"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div class="sm:col-span-2 rounded-xl border border-border-subtle bg-canvas/50 p-4 space-y-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Razorpay Webhook URL (Copy &amp; Paste in Razorpay Dashboard)</label>
                            <div class="flex items-center gap-2">
                                <input type="text" readonly value="{{ route('webhooks.razorpay') }}" id="razorpay_webhook_url"
                                       class="flex-1 min-w-0 rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-xs font-mono text-ink focus:outline-none">
                                <button type="button" onclick="navigator.clipboard?.writeText(document.getElementById('razorpay_webhook_url').value); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy URL', 1500);"
                                        class="px-3.5 py-2 rounded-xl bg-plum-soft text-plum border border-plum/20 text-xs font-semibold hover:bg-plum hover:text-white transition-colors cursor-pointer shrink-0">
                                    Copy URL
                                </button>
                            </div>
                            <p class="text-xs text-ink-muted">In Razorpay Dashboard &rarr; Settings &rarr; Webhooks, add this URL, enter the same Webhook Secret above, and enable <span class="font-mono text-ink">payment.captured</span>, <span class="font-mono text-ink">order.paid</span>, and <span class="font-mono text-ink">payment.failed</span>.</p>
                        </div>
                    </div>
                </div>

                {{-- 3. Shiprocket API Configuration --}}
                <div id="tab-panel-shiprocket" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-lg font-semibold text-ink">Shiprocket API Configuration</h2>
                            <p class="text-sm text-ink-muted mt-0.5">Enter your Shiprocket API user email, password, pickup location, and webhook token.</p>
                        </div>
                        <span class="text-xs font-semibold text-plum bg-plum-soft border border-plum/20 px-2.5 py-0.5 rounded-full">Courier &amp; AWB</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="shiprocket_email" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Shiprocket Email</label>
                            <input id="shiprocket_email" type="email" name="shiprocket_email" value="{{ old('shiprocket_email', $settings['shiprocket_email'] ?? '') }}"
                                   placeholder="api-user@yourstore.com"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="shiprocket_password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Shiprocket Password</label>
                            <input id="shiprocket_password" type="password" name="shiprocket_password" value="{{ old('shiprocket_password', $settings['shiprocket_password'] ?? '') }}"
                                   placeholder="Enter API password"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="shiprocket_pickup_location" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Pickup Location Name</label>
                            <input id="shiprocket_pickup_location" type="text" name="shiprocket_pickup_location" value="{{ old('shiprocket_pickup_location', $settings['shiprocket_pickup_location'] ?? 'Primary') }}"
                                   placeholder="Primary"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="shiprocket_webhook_token" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Shiprocket Webhook Token</label>
                            <input id="shiprocket_webhook_token" type="text" name="shiprocket_webhook_token" value="{{ old('shiprocket_webhook_token', $settings['shiprocket_webhook_token'] ?? '') }}"
                                   placeholder="x-api-key webhook secret"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div class="sm:col-span-2 rounded-xl border border-border-subtle bg-canvas/50 p-4 space-y-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Shiprocket Webhook URL (Copy &amp; Paste in Shiprocket)</label>
                            <div class="flex items-center gap-2">
                                <input type="text" readonly value="{{ route('webhooks.shiprocket') }}" id="shiprocket_webhook_url"
                                       class="flex-1 min-w-0 rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-xs font-mono text-ink focus:outline-none">
                                <button type="button" onclick="navigator.clipboard?.writeText(document.getElementById('shiprocket_webhook_url').value); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy URL', 1500);"
                                        class="px-3.5 py-2 rounded-xl bg-plum-soft text-plum border border-plum/20 text-xs font-semibold hover:bg-plum hover:text-white transition-colors cursor-pointer shrink-0">
                                    Copy URL
                                </button>
                            </div>
                            <p class="text-xs text-ink-muted">Paste this URL in Shiprocket &rarr; Settings &rarr; API &rarr; Webhooks and set the same <span class="font-mono text-ink">x-api-key</span> token above.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40 text-sm">
                                <input type="hidden" name="shiprocket_auto_push" value="0">
                                <input type="checkbox" name="shiprocket_auto_push" value="1" @checked(filter_var($settings['shiprocket_auto_push'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                <div>
                                    <span class="font-medium text-ink block">Auto-Push Paid Orders to Shiprocket</span>
                                    <span class="text-xs text-ink-muted">Automatically create a Shiprocket shipment as soon as an order is confirmed.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- 4. SMS & OTP Gateway --}}
                <div id="tab-panel-sms" class="settings-tab-panel hidden space-y-5">
                    <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                        <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="font-serif text-lg font-semibold text-ink">SMS &amp; OTP Gateway</h2>
                                <p class="text-sm text-ink-muted mt-0.5">Choose your OTP delivery channel and configure your live SMS provider. Use "Log / Local Testing" for OTP <span class="font-mono font-semibold text-ink">123456</span> without sending real SMS.</p>
                            </div>
                            <button type="button" onclick="fillDtasitUrlTemplate()"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-plum/30 bg-plum-soft hover:bg-plum hover:text-white text-plum text-xs font-semibold px-3.5 py-2 transition-colors cursor-pointer">
                                Use dtasit.ai URL Format
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="otp_channel" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">OTP Delivery Channel</label>
                                @php $otpChannel = old('otp_channel', $settings['otp_channel'] ?? 'sms'); @endphp
                                <select id="otp_channel" name="otp_channel" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                                    <option value="sms" @selected($otpChannel === 'sms')>SMS OTP</option>
                                    <option value="email" @selected($otpChannel === 'email')>Email OTP</option>
                                    <option value="both" @selected($otpChannel === 'both')>Email &amp; SMS</option>
                                </select>
                            </div>
                            <div>
                                <label for="sms_driver" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">SMS Driver</label>
                                @php $smsDriver = old('sms_driver', $settings['sms_driver'] ?? 'log'); @endphp
                                <select id="sms_driver" name="sms_driver" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                                    <option value="log" @selected($smsDriver === 'log')>Log / Local Testing (Default OTP: 123456)</option>
                                    <option value="custom" @selected($smsDriver === 'custom')>Custom HTTP API (dtasit.ai / MSG91 / etc.)</option>
                                    <option value="twilio" @selected($smsDriver === 'twilio')>Twilio</option>
                                </select>
                            </div>
                            <div>
                                <label for="sms_custom_method" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">HTTP Method</label>
                                @php $smsMethod = old('sms_custom_method', $settings['sms_custom_method'] ?? 'GET'); @endphp
                                <select id="sms_custom_method" name="sms_custom_method" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                                    <option value="GET" @selected($smsMethod === 'GET')>GET</option>
                                    <option value="POST" @selected($smsMethod === 'POST')>POST</option>
                                </select>
                            </div>
                            <div>
                                <label for="sms_sender_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sender ID</label>
                                <input id="sms_sender_id" type="text" name="sms_sender_id" value="{{ old('sms_sender_id', $settings['sms_sender_id'] ?? 'SECBTQ') }}"
                                       placeholder="SECBTQ"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="sms_entity_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">DLT Entity ID</label>
                                <input id="sms_entity_id" type="text" name="sms_entity_id" value="{{ old('sms_entity_id', $settings['sms_entity_id'] ?? '') }}"
                                       placeholder="1201176855087092844"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="sms_api_token" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">API Token / Key</label>
                                <input id="sms_api_token" type="text" name="sms_api_token" value="{{ old('sms_api_token', $settings['sms_api_token'] ?? '') }}"
                                       placeholder="e.g. 105|r0mFsERlNR6q..."
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="sms_dlt_template_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Default DLT Template ID (Fallback)</label>
                                <input id="sms_dlt_template_id" type="text" name="sms_dlt_template_id" value="{{ old('sms_dlt_template_id', $settings['sms_dlt_template_id'] ?? '') }}"
                                       placeholder="1207177035383444921"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="sms_custom_url" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Custom API URL</label>
                                <input id="sms_custom_url" type="text" name="sms_custom_url" value="{{ old('sms_custom_url', $settings['sms_custom_url'] ?? '') }}"
                                       placeholder="https://dtasit.ai/backend/api/http/sms/send?recipient=@{{number}}&message=@{{message}}&api_token=@{{api_token}}&sender_id=@{{sender_id}}&entity_id=@{{entity_id}}&type=plain&dlt_template_id=@{{dlt_template_id}}"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                                <p class="text-xs text-ink-muted mt-1.5">
                                    Placeholders: <code>@{{number}}</code>, <code>@{{message}}</code>, <code>@{{dlt_template_id}}</code>, <code>@{{sender_id}}</code>, <code>@{{entity_id}}</code>, <code>@{{api_token}}</code>
                                </p>
                            </div>
                        </div>

                        {{-- Quick Test SMS --}}
                        <div class="rounded-xl border border-border-subtle bg-canvas/50 p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-ink">Test SMS Delivery</p>
                                    <p class="text-xs text-ink-muted">Save settings first, then send a test SMS to verify your gateway &amp; DLT template.</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <input id="test_sms_phone" type="text" placeholder="10-digit mobile (e.g. 9876543210)"
                                       class="flex-1 min-w-[200px] rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                <select id="test_sms_template_key" class="rounded-xl border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                    @foreach($smsTemplates ?? [] as $tpl)
                                        <option value="{{ $tpl['key'] }}">{{ $tpl['name'] }}</option>
                                    @endforeach
                                </select>
                                <button type="button" id="test-sms-btn" onclick="sendTestSms()"
                                        class="rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold px-4 py-2.5 transition-colors cursor-pointer shrink-0">
                                    Send Test SMS
                                </button>
                            </div>
                            <div id="sms-test-result" class="hidden rounded-xl border border-border-subtle bg-white p-3 text-xs"></div>
                        </div>
                    </div>

                    {{-- DLT SMS Templates Manager --}}
                    <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                        <input type="hidden" name="sms_templates_present" value="1">
                        <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="font-serif text-lg font-semibold text-ink">DLT SMS Templates</h3>
                                <p class="text-sm text-ink-muted mt-0.5">Add your approved DLT Template IDs and exact message texts. Variables like <code class="font-mono text-xs">{#var#}</code>, <code class="font-mono text-xs">{#number#}</code>, <code class="font-mono text-xs">{#alp#}</code> are replaced automatically.</p>
                            </div>
                            <button type="button" onclick="addSmsTemplateRow()"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-plum-soft hover:bg-plum hover:text-white text-plum border border-plum/20 text-xs font-semibold px-3.5 py-2 transition-colors cursor-pointer">
                                + Add Template
                            </button>
                        </div>

                        <div id="sms-templates-list" class="space-y-3">
                            @foreach(($smsTemplates ?? []) as $idx => $tpl)
                                <div class="sms-template-row rounded-xl border border-border-subtle bg-canvas/40 p-4 space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                                        <div class="sm:col-span-4">
                                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Template Name</label>
                                            <input type="text" name="sms_templates_items[{{ $idx }}][name]" value="{{ $tpl['name'] ?? '' }}"
                                                   placeholder="e.g. Login OTP"
                                                   class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                        </div>
                                        <div class="sm:col-span-3">
                                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Event Key</label>
                                            <input type="text" name="sms_templates_items[{{ $idx }}][key]" value="{{ $tpl['key'] ?? '' }}"
                                                   placeholder="e.g. login_otp"
                                                   class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-xs font-mono text-ink focus:border-plum focus:outline-none">
                                        </div>
                                        <div class="sm:col-span-3">
                                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">DLT Template ID</label>
                                            <input type="text" name="sms_templates_items[{{ $idx }}][template_id]" value="{{ $tpl['template_id'] ?? '' }}"
                                                   placeholder="1207177..."
                                                   class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-xs font-mono text-ink focus:border-plum focus:outline-none">
                                        </div>
                                        <div class="sm:col-span-2 flex items-center justify-between gap-2 pb-1">
                                            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer">
                                                <input type="hidden" name="sms_templates_items[{{ $idx }}][active]" value="0">
                                                <input type="checkbox" name="sms_templates_items[{{ $idx }}][active]" value="1" @checked(! empty($tpl['active'])) class="rounded border-border-subtle text-plum">
                                                <span>Active</span>
                                            </label>
                                            <button type="button" onclick="this.closest('.sms-template-row').remove()"
                                                    class="text-xs font-semibold text-rose-700 hover:text-rose-900 cursor-pointer">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Approved DLT Message Body</label>
                                        <textarea name="sms_templates_items[{{ $idx }}][message]" rows="2"
                                                  placeholder="Exact DLT approved message..."
                                                  class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-xs font-mono text-ink focus:border-plum focus:outline-none">{{ $tpl['message'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- 5. GoKwik & KwikPass Integration --}}
                <div id="tab-panel-gokwik" class="settings-tab-panel hidden space-y-5">
                    <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                        <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="font-serif text-lg font-semibold text-ink">GoKwik Checkout &amp; KwikPass Configuration</h2>
                                <p class="text-sm text-ink-muted mt-0.5">Everything from your GoKwik Setup Hub / Merchant Dashboard is managed dynamically here.</p>
                            </div>
                            <button type="button" id="test-gokwik-btn" onclick="runGoKwikDiagnostics()"
                                    class="inline-flex items-center gap-2 rounded-xl border border-plum/30 bg-plum-soft hover:bg-plum hover:text-white text-plum text-xs font-semibold px-4 py-2 transition-colors cursor-pointer">
                                <span>Test Connection</span>
                            </button>
                        </div>

                        {{-- Single-Click GoKwik Master Disable --}}
                        <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-4 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold text-rose-900">Disable All GoKwik &amp; KwikPass Services in One Click</p>
                                <p class="text-xs text-rose-800/80 mt-0.5">When enabled, this master kill-switch immediately disables GoKwik Checkout, KwikPass SSO, and GoKwik scripts across the entire storefront.</p>
                            </div>
                            <label class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-white border border-rose-200 cursor-pointer text-xs font-semibold text-rose-900 shrink-0">
                                <input type="hidden" name="gokwik_master_disabled" value="0">
                                <input type="checkbox" name="gokwik_master_disabled" value="1" @checked(filter_var($settings['gokwik_master_disabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded border-rose-300 text-rose-700">
                                <span>Master Disable Active</span>
                            </label>
                        </div>

                        <div id="gokwik-test-results" class="hidden rounded-xl border border-border-subtle bg-canvas/60 p-4 space-y-2 text-xs"></div>

                        {{-- Master Toggles + Environment --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40 text-sm">
                                <input type="hidden" name="gokwik_enabled" value="0">
                                <input type="checkbox" name="gokwik_enabled" value="1" @checked(filter_var($settings['gokwik_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                <span class="font-semibold text-ink">Enable GoKwik Checkout</span>
                            </label>
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40 text-sm">
                                <input type="hidden" name="kwikpass_enabled" value="0">
                                <input type="checkbox" name="kwikpass_enabled" value="1" @checked(filter_var($settings['kwikpass_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                <span class="font-semibold text-ink">Enable KwikPass Login / SSO</span>
                            </label>
                            <div>
                                <label for="gokwik_environment" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Environment</label>
                                @php $gkEnv = old('gokwik_environment', $settings['gokwik_environment'] ?? 'sandbox'); @endphp
                                <select id="gokwik_environment" name="gokwik_environment" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                    <option value="sandbox" @selected($gkEnv === 'sandbox')>Sandbox (Testing)</option>
                                    <option value="production" @selected($gkEnv === 'production')>Production (Live)</option>
                                </select>
                            </div>
                        </div>

                        {{-- Credentials --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-border-subtle">
                            <div>
                                <label for="gokwik_merchant_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Merchant ID (mid)</label>
                                <input id="gokwik_merchant_id" type="text" name="gokwik_merchant_id" value="{{ old('gokwik_merchant_id', $settings['gokwik_merchant_id'] ?? '') }}"
                                       placeholder="e.g. 19g6ilix86if5"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="gokwik_app_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">App ID</label>
                                <input id="gokwik_app_id" type="text" name="gokwik_app_id" value="{{ old('gokwik_app_id', $settings['gokwik_app_id'] ?? '') }}"
                                       placeholder="GoKwik App ID"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="gokwik_app_secret" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">App Secret</label>
                                <input id="gokwik_app_secret" type="password" name="gokwik_app_secret" value="{{ old('gokwik_app_secret', $settings['gokwik_app_secret'] ?? '') }}"
                                       placeholder="GoKwik App Secret"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="gokwik_webhook_secret" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Webhook / HMAC Secret (V3)</label>
                                <input id="gokwik_webhook_secret" type="password" name="gokwik_webhook_secret" value="{{ old('gokwik_webhook_secret', $settings['gokwik_webhook_secret'] ?? '') }}"
                                       placeholder="Webhook SHA-512 Secret"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="kwikpass_jwt_secret" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">KwikPass JWT Secret (/user/login auth)</label>
                                <input id="kwikpass_jwt_secret" type="password" name="kwikpass_jwt_secret" value="{{ old('kwikpass_jwt_secret', $settings['kwikpass_jwt_secret'] ?? '') }}"
                                       placeholder="Shared JWT secret from KwikPass"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="kwikpass_jwe_secret" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">KwikPass JWE Secret (SSO kpToken, optional)</label>
                                <input id="kwikpass_jwe_secret" type="password" name="kwikpass_jwe_secret" value="{{ old('kwikpass_jwe_secret', $settings['kwikpass_jwe_secret'] ?? '') }}"
                                       placeholder="Base64URL JWE key"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                        </div>

                        {{-- Optional Endpoint Overrides --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-border-subtle">
                            <div>
                                <label for="gokwik_api_url" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">API Base URL (Optional Override)</label>
                                <input id="gokwik_api_url" type="text" name="gokwik_api_url" value="{{ old('gokwik_api_url', $settings['gokwik_api_url'] ?? '') }}"
                                       placeholder="Auto: sandbox.gokwik.co/v1"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="gokwik_checkout_js_url" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Checkout JS SDK URL (Optional)</label>
                                <input id="gokwik_checkout_js_url" type="text" name="gokwik_checkout_js_url" value="{{ old('gokwik_checkout_js_url', $settings['gokwik_checkout_js_url'] ?? '') }}"
                                       placeholder="Auto: .../v1/checkout.js"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="kwikpass_pdp_base_url" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">KwikPass PDP Host (Optional)</label>
                                <input id="kwikpass_pdp_base_url" type="text" name="kwikpass_pdp_base_url" value="{{ old('kwikpass_pdp_base_url', $settings['kwikpass_pdp_base_url'] ?? '') }}"
                                       placeholder="Auto: sandbox.pdp.gokwik.co"
                                       class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                        </div>

                        {{-- Storefront Placements & Automations --}}
                        <div class="pt-2 border-t border-border-subtle space-y-2.5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Placements &amp; Fulfillment Automations</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                                    <input type="hidden" name="gokwik_show_in_cart_drawer" value="0">
                                    <input type="checkbox" name="gokwik_show_in_cart_drawer" value="1" @checked(filter_var($settings['gokwik_show_in_cart_drawer'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                    <span class="font-medium text-ink">Show Button in Cart Drawer</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                                    <input type="hidden" name="gokwik_show_in_cart_page" value="0">
                                    <input type="checkbox" name="gokwik_show_in_cart_page" value="1" @checked(filter_var($settings['gokwik_show_in_cart_page'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                    <span class="font-medium text-ink">Show Button on Cart Page</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                                    <input type="hidden" name="gokwik_show_in_checkout" value="0">
                                    <input type="checkbox" name="gokwik_show_in_checkout" value="1" @checked(filter_var($settings['gokwik_show_in_checkout'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                    <span class="font-medium text-ink">Show Option on Checkout</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                                    <input type="hidden" name="gokwik_cod_enabled" value="0">
                                    <input type="checkbox" name="gokwik_cod_enabled" value="1" @checked(filter_var($settings['gokwik_cod_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                    <span class="font-medium text-ink">Allow COD in GoKwik</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                                    <input type="hidden" name="gokwik_auto_shiprocket" value="0">
                                    <input type="checkbox" name="gokwik_auto_shiprocket" value="1" @checked(filter_var($settings['gokwik_auto_shiprocket'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                    <span class="font-medium text-ink">Auto-Push to Shiprocket</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                                    <input type="hidden" name="gokwik_send_sms" value="0">
                                    <input type="checkbox" name="gokwik_send_sms" value="1" @checked(filter_var($settings['gokwik_send_sms'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="rounded border-border-subtle text-plum">
                                    <span class="font-medium text-ink">Send Confirm SMS (dtasit.ai)</span>
                                </label>
                            </div>
                        </div>

                        {{-- Copyable Endpoints for GoKwik Dashboard --}}
                        <div class="pt-2 border-t border-border-subtle space-y-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Your Store Callback &amp; Webhook URLs (Paste in GoKwik Dashboard)</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs font-mono">
                                <div class="p-2.5 rounded-lg bg-canvas border border-border-subtle">
                                    <span class="block text-[10px] font-sans font-semibold uppercase text-ink-muted">Payment &amp; Order Webhook (POST)</span>
                                    <span class="select-all text-ink break-all">{{ route('webhooks.gokwik') }}</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-canvas border border-border-subtle">
                                    <span class="block text-[10px] font-sans font-semibold uppercase text-ink-muted">KwikPass User Login API (POST)</span>
                                    <span class="select-all text-ink break-all">{{ url('/api/gokwik/user/login') }}</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-canvas border border-border-subtle">
                                    <span class="block text-[10px] font-sans font-semibold uppercase text-ink-muted">KwikPass User Create API (POST)</span>
                                    <span class="select-all text-ink break-all">{{ url('/api/gokwik/user/create') }}</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-canvas border border-border-subtle">
                                    <span class="block text-[10px] font-sans font-semibold uppercase text-ink-muted">Cart Details API (GET)</span>
                                    <span class="select-all text-ink break-all">{{ url('/api/gokwik/cart/{cart_token}') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Panel 6: Smart Cart & Offers --}}
                <div id="tab-panel-smart_cart" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                    <div class="px-6 py-4 border-b border-border-subtle flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-lg font-semibold text-ink">Smart Cart &amp; Offers</h2>
                            <p class="text-xs text-ink-muted mt-0.5">Configure cart drawer offers, Buy X Get Y Free progress bar, coupon promo, free shipping threshold, and upsell carousel.</p>
                        </div>
                        <label class="flex items-center gap-2.5 text-xs font-medium text-ink cursor-pointer">
                            <input type="hidden" name="smart_cart_enabled" value="0">
                            <input type="checkbox" name="smart_cart_enabled" value="1" @checked(filter_var($settings['smart_cart_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN))>
                            <span>Enable Smart Cart Drawer</span>
                        </label>
                    </div>
                    <div class="p-6 space-y-5">
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                            <input type="hidden" name="smart_cart_bogo_enabled" value="0">
                            <input type="checkbox" name="smart_cart_bogo_enabled" value="1" @checked(filter_var($settings['smart_cart_bogo_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN))>
                            <div>
                                <p class="text-sm font-medium text-ink">Enable "Pick Any X, Get Y Free" Offer Bar</p>
                                <p class="text-xs text-ink-muted">Automatically discounts cheapest item(s) when customer hits the item count.</p>
                            </div>
                        </label>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="smart_cart_offer_type" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Offer Type</label>
                                @php $offerType = old('smart_cart_offer_type', $settings['smart_cart_offer_type'] ?? 'bogo'); @endphp
                                <select id="smart_cart_offer_type" name="smart_cart_offer_type" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                                    <option value="bogo" @selected($offerType === 'bogo')>Buy X Get Y Free (BOGO)</option>
                                    <option value="free_gift_threshold" @selected($offerType === 'free_gift_threshold')>Free Gift Above Threshold</option>
                                    <option value="coupon_promo" @selected($offerType === 'coupon_promo')>Coupon Promo Banner</option>
                                </select>
                            </div>
                            <div>
                                <label for="smart_cart_bogo_buy_qty" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Total Items to Pick (X)</label>
                                <input id="smart_cart_bogo_buy_qty" type="number" min="2" max="20" name="smart_cart_bogo_buy_qty" value="{{ old('smart_cart_bogo_buy_qty', $settings['smart_cart_bogo_buy_qty'] ?? 3) }}" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="smart_cart_bogo_free_qty" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Free Items Count (Y)</label>
                                <input id="smart_cart_bogo_free_qty" type="number" min="1" max="10" name="smart_cart_bogo_free_qty" value="{{ old('smart_cart_bogo_free_qty', $settings['smart_cart_bogo_free_qty'] ?? 1) }}" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="smart_cart_offer_badge" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Offer Badge Text</label>
                                <input id="smart_cart_offer_badge" type="text" name="smart_cart_offer_badge" value="{{ old('smart_cart_offer_badge', $settings['smart_cart_offer_badge'] ?? 'PICK ANY 3 · 1 FREE') }}" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="smart_cart_coupon_code" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Promo Coupon Code</label>
                                <input id="smart_cart_coupon_code" type="text" name="smart_cart_coupon_code" value="{{ old('smart_cart_coupon_code', $settings['smart_cart_coupon_code'] ?? '') }}" placeholder="e.g. LUXE10" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm font-mono uppercase text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label for="free_shipping_threshold" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Free Shipping Threshold (&#8377;)</label>
                                <input id="free_shipping_threshold" type="number" min="0" step="1" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold'] ?? 999) }}" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end pt-2 border-t border-border-subtle">
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer">
                                <input type="hidden" name="smart_cart_upsell_enabled" value="0">
                                <input type="checkbox" name="smart_cart_upsell_enabled" value="1" @checked(filter_var($settings['smart_cart_upsell_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN))>
                                <span class="text-xs font-medium text-ink">Show Upsell Product Carousel in Smart Cart</span>
                            </label>
                            <div>
                                <label for="smart_cart_upsell_title" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Upsell Section Title</label>
                                <input id="smart_cart_upsell_title" type="text" name="smart_cart_upsell_title" value="{{ old('smart_cart_upsell_title', $settings['smart_cart_upsell_title'] ?? 'Pick any 3 — the 3rd one is FREE') }}" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 6. Home Marquee Text --}}
                <div id="tab-panel-home_marquee" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    @php
                        $mqEnabledVal = filter_var(old('home_marquee_enabled', $settings['home_marquee_enabled'] ?? '1'), FILTER_VALIDATE_BOOLEAN);
                        $mqSolidVal = old('home_marquee_solid_text', $settings['home_marquee_solid_text'] ?? 'EVERYDAY ESSENTIALS');
                        $mqStrokeVal = old('home_marquee_stroke_text', $settings['home_marquee_stroke_text'] ?? 'SEASONAL EDITS');
                    @endphp
                    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-lg font-semibold text-ink">Home Marquee Text</h2>
                            <p class="text-sm text-ink-muted mt-0.5">Customize the scrolling headline row shown above the category pills on the homepage.</p>
                        </div>
                        <span class="text-xs font-semibold text-plum bg-plum-soft border border-plum/20 px-2.5 py-0.5 rounded-full">Homepage</span>
                    </div>

                    <label class="flex items-start gap-3 p-4 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40 text-sm">
                        <input type="hidden" name="home_marquee_enabled" value="0">
                        <input type="checkbox" name="home_marquee_enabled" value="1" @checked($mqEnabledVal) class="mt-0.5 rounded border-border-subtle text-plum">
                        <div>
                            <span class="font-semibold text-ink block">Enable Homepage Marquee Text</span>
                            <span class="text-xs text-ink-muted">Turn off to hide the scrolling headline row while keeping category pills visible.</span>
                        </div>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="home_marquee_solid_text" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Solid Heading Text</label>
                            <input id="home_marquee_solid_text" type="text" name="home_marquee_solid_text" maxlength="80"
                                   value="{{ $mqSolidVal }}"
                                   placeholder="EVERYDAY ESSENTIALS"
                                   oninput="updateMarqueePreview()"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1">Displayed in bold solid dark lettering. Max 80 characters.</p>
                        </div>
                        <div>
                            <label for="home_marquee_stroke_text" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Outlined / Stroke Heading Text</label>
                            <input id="home_marquee_stroke_text" type="text" name="home_marquee_stroke_text" maxlength="80"
                                   value="{{ $mqStrokeVal }}"
                                   placeholder="SEASONAL EDITS"
                                   oninput="updateMarqueePreview()"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1">Displayed in outlined lettering beside the solid heading. Max 80 characters.</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-border-subtle overflow-hidden">
                        <div class="px-4 py-2 bg-canvas/70 border-b border-border-subtle flex items-center justify-between">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Live Preview</span>
                            <span class="text-[11px] text-ink-muted">Lime-green banner strip</span>
                        </div>
                        <div class="px-5 py-6 overflow-hidden whitespace-nowrap text-center" style="background-color: #c2fb36;">
                            <span id="marquee-preview-solid" class="text-xl sm:text-2xl font-extrabold uppercase tracking-wide" style="color: #001018;">{{ $mqSolidVal }}</span>
                            <span class="mx-3 text-xl" style="color: #001018;" aria-hidden="true">&#9734;</span>
                            <span id="marquee-preview-stroke" class="text-xl sm:text-2xl font-extrabold uppercase tracking-wide" style="color: transparent; -webkit-text-stroke: 1.5px #001018;">{{ $mqStrokeVal }}</span>
                            <span class="mx-3 text-xl" style="color: #001018;" aria-hidden="true">&#9734;</span>
                        </div>
                    </div>

                    {{-- Trust Highlights Scrolling Strip --}}
                    @php
                        $trustEnabledVal = filter_var(old('home_trust_marquee_enabled', $settings['home_trust_marquee_enabled'] ?? '1'), FILTER_VALIDATE_BOOLEAN);
                        $trustItemsList = old('home_trust_marquee_items_list', $homeTrustMarqueeItems ?? []);
                        if (! is_array($trustItemsList)) {
                            $trustItemsList = [];
                        }
                    @endphp
                    <div class="pt-5 border-t border-border-subtle space-y-4">
                        <input type="hidden" name="home_trust_marquee_present" value="1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="font-serif text-base font-semibold text-ink">Trust Highlights Marquee Strip</h3>
                                <p class="text-xs text-ink-muted mt-0.5">Manage the thin scrolling bar with lines between phrases (e.g. <em>FLEXIBLE PAYMENT</em>, FREE SHIPPING).</p>
                            </div>
                            <button type="button" onclick="addTrustMarqueeRow()"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-plum-soft hover:bg-plum hover:text-white text-plum border border-plum/20 text-xs font-semibold px-3.5 py-2 transition-colors cursor-pointer">
                                + Add Text Item
                            </button>
                        </div>

                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-border-subtle bg-canvas/40 cursor-pointer hover:border-plum/40 text-sm">
                            <input type="hidden" name="home_trust_marquee_enabled" value="0">
                            <input type="checkbox" name="home_trust_marquee_enabled" value="1" @checked($trustEnabledVal) class="mt-0.5 rounded border-border-subtle text-plum">
                            <div>
                                <span class="font-semibold text-ink block">Enable Trust Highlights Strip</span>
                                <span class="text-xs text-ink-muted">Turn off to hide this scrolling strip from the homepage.</span>
                            </div>
                        </label>

                        <div id="trust-marquee-list" class="space-y-2.5">
                            @forelse($trustItemsList as $tIdx => $tItem)
                                <div class="trust-marquee-row rounded-xl border border-border-subtle bg-canvas/40 p-3 flex flex-wrap sm:flex-nowrap items-center gap-3">
                                    <input type="text" name="home_trust_marquee_items_list[{{ $tIdx }}][text]" maxlength="60"
                                           value="{{ $tItem['text'] ?? '' }}"
                                           placeholder="e.g. FREE SHIPPING"
                                           class="flex-1 min-w-[180px] rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                    <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer shrink-0">
                                        <input type="hidden" name="home_trust_marquee_items_list[{{ $tIdx }}][italic]" value="0">
                                        <input type="checkbox" name="home_trust_marquee_items_list[{{ $tIdx }}][italic]" value="1"
                                               @checked(filter_var($tItem['italic'] ?? false, FILTER_VALIDATE_BOOLEAN))
                                               class="rounded border-border-subtle text-plum">
                                        <span>Italic</span>
                                    </label>
                                    <button type="button" onclick="removeTrustMarqueeRow(this)"
                                            class="text-xs font-semibold text-rose-700 hover:text-rose-900 cursor-pointer shrink-0">
                                        Remove
                                    </button>
                                </div>
                            @empty
                                <div id="trust-marquee-empty" class="rounded-xl border border-dashed border-border-subtle bg-canvas/30 p-4 text-center text-xs text-ink-muted">
                                    No items configured. Click <strong>+ Add Text Item</strong> to add scrolling phrases.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- 7. Our Latest Arrivals Category Tabs --}}
                <div id="tab-panel-home_latest" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                    @php
                        $latestCatsList = old('home_latest_categories_items', $homeLatestCategories ?? []);
                        if (! is_array($latestCatsList)) {
                            $latestCatsList = [];
                        }
                        $rootCatOptions = collect($allRootCategories ?? []);
                    @endphp
                    <input type="hidden" name="home_latest_categories_present" value="1">
                    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-lg font-semibold text-ink">Our Latest Arrivals &mdash; Heading &amp; Category Tabs</h2>
                            <p class="text-sm text-ink-muted mt-0.5">Customize the section title and add, remove, enable/disable, or reorder the category tabs shown beside <strong>New</strong> and <strong>Best Sellers</strong>.</p>
                        </div>
                        <button type="button" onclick="addLatestCategoryRow()"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-plum-soft hover:bg-plum hover:text-white text-plum border border-plum/20 text-xs font-semibold px-3.5 py-2 transition-colors cursor-pointer">
                            + Add Category Tab
                        </button>
                    </div>

                    @php
                        $latestHeadingVal = old('home_latest_heading', $settings['home_latest_heading'] ?? 'Our Latest');
                        $latestHeadingAccentVal = old('home_latest_heading_accent', $settings['home_latest_heading_accent'] ?? 'Arrivals');
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-2 border-b border-border-subtle">
                        <div>
                            <label for="home_latest_heading" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Section Heading</label>
                            <input id="home_latest_heading" type="text" name="home_latest_heading" maxlength="60"
                                   value="{{ $latestHeadingVal }}"
                                   placeholder="Our Latest"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1">Main title text (normal style). Max 60 characters.</p>
                        </div>
                        <div>
                            <label for="home_latest_heading_accent" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Highlighted Word (Italic)</label>
                            <input id="home_latest_heading_accent" type="text" name="home_latest_heading_accent" maxlength="60"
                                   value="{{ $latestHeadingAccentVal }}"
                                   placeholder="Arrivals"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1">Shown in italic next to the main title (optional). Max 60 characters.</p>
                        </div>
                    </div>

                    <div id="latest-categories-list" class="space-y-3">
                        @forelse($latestCatsList as $idx => $catConfig)
                            <div class="latest-category-row rounded-xl border border-border-subtle bg-canvas/40 p-4 flex flex-wrap sm:flex-nowrap items-end gap-3" data-index="{{ $idx }}">
                                <div class="flex-1 min-w-[200px]">
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Category</label>
                                    <select name="home_latest_categories_items[{{ $idx }}][id]"
                                            class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                        <option value="">Select a category</option>
                                        @foreach($rootCatOptions as $rootCat)
                                            <option value="{{ $rootCat->id }}" @selected((int) ($catConfig['id'] ?? 0) === (int) $rootCat->id)>
                                                {{ $rootCat->name }} ({{ (int) ($rootCat->products_count ?? 0) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="w-24">
                                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Order</label>
                                    <input type="number" min="0" max="999" name="home_latest_categories_items[{{ $idx }}][sort_order]"
                                           value="{{ $catConfig['sort_order'] ?? $idx }}"
                                           class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                </div>
                                <div class="flex items-center gap-3 pb-2 shrink-0">
                                    <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer">
                                        <input type="hidden" name="home_latest_categories_items[{{ $idx }}][enabled]" value="0">
                                        <input type="checkbox" name="home_latest_categories_items[{{ $idx }}][enabled]" value="1"
                                               @checked(filter_var($catConfig['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN))
                                               class="rounded border-border-subtle text-plum">
                                        <span>Enabled</span>
                                    </label>
                                    <button type="button" onclick="removeLatestCategoryRow(this)"
                                            class="text-xs font-semibold text-rose-700 hover:text-rose-900 cursor-pointer">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div id="latest-categories-empty" class="rounded-xl border border-dashed border-border-subtle bg-canvas/30 p-6 text-center">
                                <p class="text-sm text-ink-muted">No custom category tabs configured.</p>
                                <p class="text-xs text-ink-muted mt-1">If never saved, the homepage automatically falls back to the first 3 categories with published products. Click <strong>+ Add Category Tab</strong> above to customize.</p>
                            </div>
                        @endforelse
                    </div>

                    <p class="text-[11px] text-ink-muted">Note: Categories with 0 published products are automatically hidden on the storefront. Saving an empty list hides all category tabs (leaving only <strong>New</strong> and <strong>Best Sellers</strong>).</p>
                </div>

                {{-- 8. Fresh Arrivals Section --}}
                <div id="tab-panel-home_fresh_arrivals" class="settings-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-6">
                    @php
                        $faSolidVal = old('home_fresh_arrivals_heading_solid', $settings['home_fresh_arrivals_heading_solid'] ?? 'Fresh');
                        $faStrokeVal = old('home_fresh_arrivals_heading_stroke', $settings['home_fresh_arrivals_heading_stroke'] ?? 'Arrivals');
                        $faSubtitleVal = old('home_fresh_arrivals_subtitle', $settings['home_fresh_arrivals_subtitle'] ?? 'Two columns, always moving. Add anything to your bag without leaving the page.');
                        $faCtaTextVal = old('home_fresh_arrivals_cta_text', $settings['home_fresh_arrivals_cta_text'] ?? 'View all products');
                        $faCtaUrlVal = old('home_fresh_arrivals_cta_url', $settings['home_fresh_arrivals_cta_url'] ?? '');
                        $faCustomBg = trim((string) ($settings['home_fresh_arrivals_bg_image'] ?? ''));
                        $faDefaultBgUrl = asset('assets/templates/basic/images/fresh-arrivals-bg.jpg');
                        $faPreviewBgUrl = $faCustomBg !== '' ? asset($faCustomBg) : $faDefaultBgUrl;
                        $faSourceMode = old('home_fresh_arrivals_source_mode', $settings['home_fresh_arrivals_source_mode'] ?? 'products');
                        if (! in_array($faSourceMode, ['products', 'category'], true)) {
                            $faSourceMode = 'products';
                        }
                        $faSelectedCategoryId = (int) old('home_fresh_arrivals_category_id', $settings['home_fresh_arrivals_category_id'] ?? 0);
                        $faSelectedProductIds = old('home_fresh_arrivals_product_ids_list', $homeFreshProductIds ?? []);
                        if (! is_array($faSelectedProductIds)) {
                            $faSelectedProductIds = [];
                        }
                        $faSelectedProductIds = array_map('intval', $faSelectedProductIds);
                        $faCategories = collect($allFreshCategories ?? []);
                        $faProducts = collect($allFreshProducts ?? []);
                    @endphp
                    <input type="hidden" name="home_fresh_arrivals_products_present" value="1">

                    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-lg font-semibold text-ink">Fresh Arrivals Section</h2>
                            <p class="text-sm text-ink-muted mt-0.5">Customize the background image, headings, subtitle, button link, and which products scroll in this homepage section.</p>
                        </div>
                        <span class="text-xs font-semibold text-plum bg-plum-soft border border-plum/20 px-2.5 py-0.5 rounded-full">Homepage</span>
                    </div>

                    {{-- Background Image Upload --}}
                    <div class="rounded-xl border border-border-subtle bg-canvas/40 p-4 space-y-4">
                        <div class="flex flex-wrap items-start gap-4">
                            <div class="w-44 sm:w-52 aspect-[16/10] rounded-xl overflow-hidden border border-border-subtle bg-[#020714] shrink-0 relative">
                                <img id="fa-bg-preview" src="{{ $faPreviewBgUrl }}" alt="Fresh Arrivals background preview" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-[#020714]/45 flex items-end p-2">
                                    <span id="fa-bg-badge" class="text-[10px] font-semibold text-white bg-black/50 backdrop-blur-sm px-2 py-0.5 rounded-full">
                                        {{ $faCustomBg !== '' ? 'Custom Image' : 'Default Image' }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-[220px] space-y-2">
                                <label for="home_fresh_arrivals_bg_file" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Background Image</label>
                                <input id="home_fresh_arrivals_bg_file" type="file" name="home_fresh_arrivals_bg_file"
                                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                       onchange="previewFreshArrivalsBg(this)"
                                       class="block w-full text-xs text-ink file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:cursor-pointer cursor-pointer">
                                <p class="text-[11px] text-ink-muted leading-relaxed">
                                    <strong>Recommended size:</strong> 1920 &times; 950 px (landscape, ~2:1 aspect ratio; minimum 1440 &times; 950 px). Accepts JPG, PNG, or WebP up to 4 MB. Darker or moody visuals look sharpest beneath the dark overlay.
                                </p>
                                @if($faCustomBg !== '')
                                    <label class="inline-flex items-center gap-2 text-xs text-rose-700 font-medium cursor-pointer pt-1">
                                        <input type="checkbox" name="home_fresh_arrivals_remove_bg" value="1" class="rounded border-border-subtle text-rose-600">
                                        <span>Remove custom image &amp; revert to default</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Editable Text Content & CTA --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="home_fresh_arrivals_heading_solid" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Heading (Solid Line)</label>
                            <input id="home_fresh_arrivals_heading_solid" type="text" name="home_fresh_arrivals_heading_solid" maxlength="60"
                                   value="{{ $faSolidVal }}"
                                   placeholder="Fresh"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1">Top bold solid heading line. Max 60 characters.</p>
                        </div>
                        <div>
                            <label for="home_fresh_arrivals_heading_stroke" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Heading (Outlined Line)</label>
                            <input id="home_fresh_arrivals_heading_stroke" type="text" name="home_fresh_arrivals_heading_stroke" maxlength="60"
                                   value="{{ $faStrokeVal }}"
                                   placeholder="Arrivals"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1">Second outlined/stroke heading line. Max 60 characters.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="home_fresh_arrivals_subtitle" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Subtext / Description</label>
                            <textarea id="home_fresh_arrivals_subtitle" name="home_fresh_arrivals_subtitle" rows="2" maxlength="300"
                                      placeholder="Two columns, always moving. Add anything to your bag without leaving the page."
                                      class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ $faSubtitleVal }}</textarea>
                            <p class="text-[11px] text-ink-muted mt-1">Short supporting copy displayed under the heading. Max 300 characters.</p>
                        </div>
                        <div>
                            <label for="home_fresh_arrivals_cta_text" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Button Text</label>
                            <input id="home_fresh_arrivals_cta_text" type="text" name="home_fresh_arrivals_cta_text" maxlength="80"
                                   value="{{ $faCtaTextVal }}"
                                   placeholder="View all products"
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label for="home_fresh_arrivals_cta_url" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Button Link / URL</label>
                            <input id="home_fresh_arrivals_cta_url" type="text" name="home_fresh_arrivals_cta_url" maxlength="255"
                                   value="{{ $faCtaUrlVal }}"
                                   placeholder="/products or https://..."
                                   class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1">Leave blank to use the default <strong>All Products</strong> page link.</p>
                        </div>
                    </div>

                    {{-- Product Source Selector --}}
                    <div class="pt-4 border-t border-border-subtle space-y-4">
                        <div>
                            <h3 class="font-serif text-base font-semibold text-ink">Product Source</h3>
                            <p class="text-xs text-ink-muted mt-0.5">Choose whether to hand-pick specific products or pull products automatically from a single category.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="fa-mode-card flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition-colors {{ $faSourceMode === 'products' ? 'border-plum bg-plum-soft/40' : 'border-border-subtle bg-canvas/40 hover:border-plum/40' }}">
                                <input type="radio" name="home_fresh_arrivals_source_mode" value="products"
                                       @checked($faSourceMode === 'products')
                                       onchange="toggleFreshArrivalsSourceMode('products')"
                                       class="mt-0.5 text-plum focus:ring-plum">
                                <div>
                                    <span class="font-semibold text-sm text-ink block">Option A &mdash; Specific Products</span>
                                    <span class="text-xs text-ink-muted">Manually pick exact products to display in the scrolling columns.</span>
                                </div>
                            </label>
                            <label class="fa-mode-card flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition-colors {{ $faSourceMode === 'category' ? 'border-plum bg-plum-soft/40' : 'border-border-subtle bg-canvas/40 hover:border-plum/40' }}">
                                <input type="radio" name="home_fresh_arrivals_source_mode" value="category"
                                       @checked($faSourceMode === 'category')
                                       onchange="toggleFreshArrivalsSourceMode('category')"
                                       class="mt-0.5 text-plum focus:ring-plum">
                                <div>
                                    <span class="font-semibold text-sm text-ink block">Option B &mdash; Single Category</span>
                                    <span class="text-xs text-ink-muted">Pick one category and display its latest published products automatically.</span>
                                </div>
                            </label>
                        </div>

                        {{-- Option A Panel: Specific Products Multi-Select --}}
                        <div id="fa-source-products-panel" class="{{ $faSourceMode === 'products' ? '' : 'hidden' }} rounded-xl border border-border-subtle bg-canvas/30 p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label for="fa-product-search" class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Select Products</label>
                                <span id="fa-selected-products-count" class="text-xs font-semibold text-plum bg-plum-soft px-2.5 py-0.5 rounded-full">
                                    {{ count($faSelectedProductIds) }} selected
                                </span>
                            </div>
                            <input id="fa-product-search" type="search" oninput="filterFreshArrivalsProducts(this.value)"
                                   placeholder="Search products by name or SKU..."
                                   class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                            <div id="fa-products-list" class="max-h-64 overflow-y-auto rounded-lg border border-border-subtle bg-white divide-y divide-border-subtle/60">
                                @forelse($faProducts as $prod)
                                    @php $isChecked = in_array((int) $prod->id, $faSelectedProductIds, true); @endphp
                                    <label class="fa-product-item flex items-center gap-3 px-3 py-2.5 hover:bg-canvas/50 cursor-pointer text-sm"
                                           data-search="{{ strtolower($prod->name.' '.($prod->sku ?? '')) }}">
                                        <input type="checkbox" name="home_fresh_arrivals_product_ids_list[]" value="{{ $prod->id }}"
                                               @checked($isChecked)
                                               onchange="updateFreshArrivalsProductCount()"
                                               class="rounded border-border-subtle text-plum">
                                        <span class="flex-1 min-w-0">
                                            <span class="block text-ink font-medium truncate">{{ $prod->name }}</span>
                                            @if(!empty($prod->sku))
                                                <span class="block text-[11px] font-mono text-ink-muted">{{ $prod->sku }}</span>
                                            @endif
                                        </span>
                                    </label>
                                @empty
                                    <p class="p-4 text-xs text-ink-muted text-center">No visible products found in catalog.</p>
                                @endforelse
                            </div>
                            <p class="text-[11px] text-ink-muted">If no products are selected, the section safely falls back to the latest New Arrivals.</p>
                        </div>

                        {{-- Option B Panel: Single Category Dropdown --}}
                        <div id="fa-source-category-panel" class="{{ $faSourceMode === 'category' ? '' : 'hidden' }} rounded-xl border border-border-subtle bg-canvas/30 p-4 space-y-2">
                            <label for="home_fresh_arrivals_category_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Select Category</label>
                            <select id="home_fresh_arrivals_category_id" name="home_fresh_arrivals_category_id"
                                    class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                                <option value="">Choose a category...</option>
                                @foreach($faCategories as $cat)
                                    <option value="{{ $cat->id }}" @selected($faSelectedCategoryId === (int) $cat->id)>
                                        {{ $cat->parent_id ? '— ' : '' }}{{ $cat->name }} ({{ (int) ($cat->products_count ?? 0) }} products)
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-ink-muted">Shows up to 12 latest published products from this category. Falls back to New Arrivals if the category is empty or unselected.</p>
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

        async function runGoKwikDiagnostics() {
            const btn = document.getElementById('test-gokwik-btn');
            const box = document.getElementById('gokwik-test-results');
            btn.disabled = true;
            btn.innerHTML = '<span>Testing...</span>';
            box.classList.remove('hidden');
            box.innerHTML = '<p class="text-ink-muted">Running GoKwik diagnostics...</p>';

            try {
                const res = await fetch(@json(route('admin.settings.gokwik.test')), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json();
                box.innerHTML = (data.checks || []).map(c => `
                    <div class="flex items-start justify-between gap-3 py-1.5 border-b border-border-subtle/60 last:border-0">
                        <div>
                            <span class="font-semibold ${c.ok ? 'text-emerald-700' : 'text-amber-700'}">${c.ok ? '✓' : '⚠'} ${c.name}</span>
                            <p class="text-ink-muted mt-0.5">${c.detail}</p>
                        </div>
                    </div>
                `).join('') + `<p class="pt-1 font-semibold ${data.ok ? 'text-emerald-700' : 'text-amber-700'}">${data.ok ? 'All GoKwik checks passed (save settings first if you just typed keys).' : 'Some items need attention — save settings and re-test.'}</p>`;
            } catch (err) {
                box.innerHTML = `<p class="text-rose-700 font-semibold">Error running test: ${err.message}</p>`;
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<span>Test Connection</span>';
            }
        }

        function fillDtasitUrlTemplate() {
            const input = document.getElementById('sms_custom_url');
            if (!input) return;
            input.value = 'https://dtasit.ai/backend/api/http/sms/send?recipient=@{{number}}&message=@{{message}}&api_token=@{{api_token}}&sender_id=@{{sender_id}}&entity_id=@{{entity_id}}&type=plain&dlt_template_id=@{{dlt_template_id}}';
        }

        let smsTemplateNextIndex = {{ count($smsTemplates ?? []) }};
        function addSmsTemplateRow() {
            const list = document.getElementById('sms-templates-list');
            if (!list) return;
            const i = smsTemplateNextIndex++;
            const row = document.createElement('div');
            row.className = 'sms-template-row rounded-xl border border-border-subtle bg-canvas/40 p-4 space-y-3';
            row.innerHTML = `
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-4">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Template Name</label>
                        <input type="text" name="sms_templates_items[${i}][name]" placeholder="e.g. Custom Alert"
                               class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Event Key</label>
                        <input type="text" name="sms_templates_items[${i}][key]" placeholder="e.g. custom_alert"
                               class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-xs font-mono text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">DLT Template ID</label>
                        <input type="text" name="sms_templates_items[${i}][template_id]" placeholder="1207177..."
                               class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-xs font-mono text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="sm:col-span-2 flex items-center justify-between gap-2 pb-1">
                        <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer">
                            <input type="hidden" name="sms_templates_items[${i}][active]" value="0">
                            <input type="checkbox" name="sms_templates_items[${i}][active]" value="1" checked class="rounded border-border-subtle text-plum">
                            <span>Active</span>
                        </label>
                        <button type="button" onclick="this.closest('.sms-template-row').remove()"
                                class="text-xs font-semibold text-rose-700 hover:text-rose-900 cursor-pointer">
                            Remove
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Approved DLT Message Body</label>
                    <textarea name="sms_templates_items[${i}][message]" rows="2" placeholder="Exact DLT approved message..."
                              class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-xs font-mono text-ink focus:border-plum focus:outline-none"></textarea>
                </div>
            `;
            list.appendChild(row);
        }

        async function sendTestSms() {
            const phone = document.getElementById('test_sms_phone')?.value?.trim() || '';
            const templateKey = document.getElementById('test_sms_template_key')?.value || 'login_otp';
            const btn = document.getElementById('test-sms-btn');
            const box = document.getElementById('sms-test-result');
            if (!phone) {
                box.classList.remove('hidden');
                box.innerHTML = '<p class="text-rose-700 font-semibold">Please enter a 10-digit mobile number first.</p>';
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Sending...';
            box.classList.remove('hidden');
            box.innerHTML = '<p class="text-ink-muted">Sending test SMS...</p>';

            try {
                const res = await fetch(@json(route('admin.settings.sms.test')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ phone, template_key: templateKey }),
                });
                const data = await res.json();
                const payload = data.log?.response_payload ? JSON.stringify(data.log.response_payload) : '';
                box.innerHTML = `
                    <p class="font-semibold ${data.status ? 'text-emerald-700' : 'text-rose-700'}">${data.message || 'Done'}</p>
                    ${payload ? `<pre class="mt-1.5 text-[11px] font-mono text-ink-muted whitespace-pre-wrap break-all">${payload}</pre>` : ''}
                `;
            } catch (err) {
                box.innerHTML = `<p class="text-rose-700 font-semibold">Error: ${err.message}</p>`;
            } finally {
                btn.disabled = false;
                btn.textContent = 'Send Test SMS';
            }
        }

        function updateMarqueePreview() {
            const solidInput = document.getElementById('home_marquee_solid_text');
            const strokeInput = document.getElementById('home_marquee_stroke_text');
            const solidPrev = document.getElementById('marquee-preview-solid');
            const strokePrev = document.getElementById('marquee-preview-stroke');
            if (solidPrev && solidInput) solidPrev.textContent = solidInput.value || '';
            if (strokePrev && strokeInput) strokePrev.textContent = strokeInput.value || '';
        }

        const latestRootCategories = @json(collect($allRootCategories ?? [])->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'products_count' => (int) ($c->products_count ?? 0)])->values());
        let latestCategoryNextIndex = {{ count(old('home_latest_categories_items', $homeLatestCategories ?? [])) }};

        function buildLatestCategoryOptionsHtml() {
            let html = '<option value="">Select a category</option>';
            latestRootCategories.forEach(cat => {
                const safeName = String(cat.name)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
                html += `<option value="${cat.id}">${safeName} (${cat.products_count})</option>`;
            });
            return html;
        }

        function addLatestCategoryRow() {
            const list = document.getElementById('latest-categories-list');
            if (!list) return;

            const emptyState = document.getElementById('latest-categories-empty');
            if (emptyState) emptyState.remove();

            const i = latestCategoryNextIndex++;
            const currentCount = list.querySelectorAll('.latest-category-row').length;
            const row = document.createElement('div');
            row.className = 'latest-category-row rounded-xl border border-border-subtle bg-canvas/40 p-4 flex flex-wrap sm:flex-nowrap items-end gap-3';
            row.dataset.index = i;
            row.innerHTML = `
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Category</label>
                    <select name="home_latest_categories_items[${i}][id]"
                            class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        ${buildLatestCategoryOptionsHtml()}
                    </select>
                </div>
                <div class="w-24">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Order</label>
                    <input type="number" min="0" max="999" name="home_latest_categories_items[${i}][sort_order]"
                           value="${currentCount}"
                           class="w-full rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div class="flex items-center gap-3 pb-2 shrink-0">
                    <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer">
                        <input type="hidden" name="home_latest_categories_items[${i}][enabled]" value="0">
                        <input type="checkbox" name="home_latest_categories_items[${i}][enabled]" value="1" checked class="rounded border-border-subtle text-plum">
                        <span>Enabled</span>
                    </label>
                    <button type="button" onclick="removeLatestCategoryRow(this)"
                            class="text-xs font-semibold text-rose-700 hover:text-rose-900 cursor-pointer">
                        Remove
                    </button>
                </div>
            `;
            list.appendChild(row);
        }

        function removeLatestCategoryRow(btn) {
            const list = document.getElementById('latest-categories-list');
            const row = btn.closest('.latest-category-row');
            if (row) row.remove();
            if (list && list.querySelectorAll('.latest-category-row').length === 0) {
                list.innerHTML = `
                    <div id="latest-categories-empty" class="rounded-xl border border-dashed border-border-subtle bg-canvas/30 p-6 text-center">
                        <p class="text-sm text-ink-muted">No custom category tabs configured.</p>
                        <p class="text-xs text-ink-muted mt-1">Click <strong>Save Settings</strong> to hide all category tabs, or <strong>+ Add Category Tab</strong> above to add one.</p>
                    </div>
                `;
            }
        }

        let trustMarqueeNextIndex = {{ count(old('home_trust_marquee_items_list', $homeTrustMarqueeItems ?? [])) }};
        function addTrustMarqueeRow() {
            const list = document.getElementById('trust-marquee-list');
            if (!list) return;
            const emptyState = document.getElementById('trust-marquee-empty');
            if (emptyState) emptyState.remove();
            const i = trustMarqueeNextIndex++;
            const row = document.createElement('div');
            row.className = 'trust-marquee-row rounded-xl border border-border-subtle bg-canvas/40 p-3 flex flex-wrap sm:flex-nowrap items-center gap-3';
            row.innerHTML = `
                <input type="text" name="home_trust_marquee_items_list[${i}][text]" maxlength="60"
                       placeholder="e.g. FREE SHIPPING"
                       class="flex-1 min-w-[180px] rounded-lg border border-[#DEC8C3] bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer shrink-0">
                    <input type="hidden" name="home_trust_marquee_items_list[${i}][italic]" value="0">
                    <input type="checkbox" name="home_trust_marquee_items_list[${i}][italic]" value="1" class="rounded border-border-subtle text-plum">
                    <span>Italic</span>
                </label>
                <button type="button" onclick="removeTrustMarqueeRow(this)"
                        class="text-xs font-semibold text-rose-700 hover:text-rose-900 cursor-pointer shrink-0">
                    Remove
                </button>
            `;
            list.appendChild(row);
        }

        function removeTrustMarqueeRow(btn) {
            const list = document.getElementById('trust-marquee-list');
            const row = btn.closest('.trust-marquee-row');
            if (row) row.remove();
            if (list && list.querySelectorAll('.trust-marquee-row').length === 0) {
                list.innerHTML = `
                    <div id="trust-marquee-empty" class="rounded-xl border border-dashed border-border-subtle bg-canvas/30 p-4 text-center text-xs text-ink-muted">
                        No items configured. Click <strong>Save Settings</strong> to hide the strip, or <strong>+ Add Text Item</strong> to add phrases.
                    </div>
                `;
            }
        }

        function previewFreshArrivalsBg(input) {
            const file = input.files && input.files[0];
            if (!file) return;
            const preview = document.getElementById('fa-bg-preview');
            const badge = document.getElementById('fa-bg-badge');
            const reader = new FileReader();
            reader.onload = e => {
                if (preview) preview.src = e.target.result;
                if (badge) badge.textContent = 'Unsaved Preview';
            };
            reader.readAsDataURL(file);
        }

        function toggleFreshArrivalsSourceMode(mode) {
            const productsPanel = document.getElementById('fa-source-products-panel');
            const categoryPanel = document.getElementById('fa-source-category-panel');
            if (productsPanel) productsPanel.classList.toggle('hidden', mode !== 'products');
            if (categoryPanel) categoryPanel.classList.toggle('hidden', mode !== 'category');
            document.querySelectorAll('.fa-mode-card').forEach(card => {
                const radio = card.querySelector('input[type="radio"]');
                const active = radio && radio.value === mode;
                card.classList.toggle('border-plum', active);
                card.classList.toggle('bg-plum-soft/40', active);
                card.classList.toggle('border-border-subtle', !active);
                card.classList.toggle('bg-canvas/40', !active);
            });
        }

        function filterFreshArrivalsProducts(query) {
            const q = String(query || '').trim().toLowerCase();
            document.querySelectorAll('#fa-products-list .fa-product-item').forEach(item => {
                const hay = item.dataset.search || '';
                item.classList.toggle('hidden', q !== '' && !hay.includes(q));
            });
        }

        function updateFreshArrivalsProductCount() {
            const checked = document.querySelectorAll('#fa-products-list input[type="checkbox"]:checked').length;
            const badge = document.getElementById('fa-selected-products-count');
            if (badge) badge.textContent = `${checked} selected`;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const hashMap = {
                '#identity': 'identity',
                '#home-marquee': 'home_marquee',
                '#home-latest': 'home_latest',
                '#home-fresh-arrivals': 'home_fresh_arrivals',
                '#checkout': 'checkout',
                '#razorpay': 'razorpay',
                '#shiprocket-config': 'shiprocket',
                '#shiprocket': 'shiprocket',
                '#sms': 'sms',
                '#gokwik': 'gokwik',
            };
            const fromHash = hashMap[window.location.hash];
            let saved = null;
            try { saved = localStorage.getItem('tsb_settings_tab'); } catch (e) {}
            const initial = fromHash || (document.getElementById('tab-panel-' + saved) ? saved : 'identity');
            switchSettingsTab(initial);
        });
    </script>
@endsection
