@extends('layouts.admin')

@section('header-actions')
    @if (Route::has('admin.products.create'))
        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-plum hover:bg-plum-dark text-white text-xs font-medium px-3.5 py-2 transition-colors">
            <span>+ New Product</span>
        </a>
    @endif
@endsection

@section('content')
    @php
        $stats = $stats ?? [
            'revenue' => $totalRevenue ?? 0,
            'orders' => $totalOrders ?? 0,
            'pending_orders' => $pendingOrders ?? 0,
            'processing_orders' => 0,
            'dispatched_orders' => 0,
            'delivered_orders' => 0,
            'cancelled_orders' => 0,
            'returned_orders' => 0,
            'products' => $totalProducts ?? 0,
            'customers' => $totalCustomers ?? 0,
        ];
        $orderStatuses = [
            'pending'     => ['label' => 'Pending',     'bg' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'processing'  => ['label' => 'Processing',  'bg' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'dispatched'  => ['label' => 'Dispatched',  'bg' => 'bg-violet-50 text-violet-700 border-violet-200'],
            'delivered'   => ['label' => 'Delivered',   'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'cancelled'   => ['label' => 'Cancelled',   'bg' => 'bg-rose-50 text-rose-700 border-rose-200'],
            'returned'    => ['label' => 'Returned',    'bg' => 'bg-slate-100 text-slate-700 border-slate-200'],
        ];
    @endphp

    {{-- KPI Summary Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <div class="bg-surface border border-border-subtle rounded-2xl p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Total Revenue</p>
            <p class="text-2xl font-semibold tracking-tight text-ink mt-2 tabular-nums">
                &#8377;{{ number_format((float) ($stats['revenue'] ?? 0), 2) }}
            </p>
            <p class="text-xs text-ink-muted mt-1">All completed &amp; COD orders</p>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Orders</p>
            <p class="text-2xl font-semibold tracking-tight text-ink mt-2 tabular-nums">
                {{ number_format((int) ($stats['orders'] ?? 0)) }}
            </p>
            <div class="mt-2 flex flex-wrap gap-1.5">
                @foreach ($orderStatuses as $key => $s)
                    @php $count = (int) ($stats[$key . '_orders'] ?? 0); @endphp
                    @if ($count > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $s['bg'] }}">
                            {{ $count }} {{ $s['label'] }}
                        </span>
                    @endif
                @endforeach
                @if (($stats['pending_orders'] ?? 0) === 0 && ($stats['processing_orders'] ?? 0) === 0 && ($stats['dispatched_orders'] ?? 0) === 0)
                    <span class="text-xs text-ink-muted">No active orders</span>
                @endif
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Catalog</p>
            <p class="text-2xl font-semibold tracking-tight text-ink mt-2 tabular-nums">
                {{ number_format((int) ($stats['products'] ?? 0)) }}
            </p>
            <p class="text-xs text-ink-muted mt-1">Active boutique pieces</p>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Customers</p>
            <p class="text-2xl font-semibold tracking-tight text-ink mt-2 tabular-nums">
                {{ number_format((int) ($stats['customers'] ?? 0)) }}
            </p>
            <p class="text-xs text-ink-muted mt-1">Registered profiles</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Recent Orders --}}
        <div class="xl:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <div>
                    <h2 class="font-serif text-lg font-bold text-ink leading-tight">Recent Orders</h2>
                    <p class="text-xs text-ink-muted">Latest storefront &amp; GoKwik checkouts</p>
                </div>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-plum hover:underline">
                        View all &rarr;
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Order</th>
                            <th class="px-5 py-3 font-semibold">Customer</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($recentOrders ?? [] as $order)
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="px-5 py-3.5 font-medium text-ink">
                                    @if (Route::has('admin.orders.show'))
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:text-plum">
                                            #{{ $order->order_number ?? $order->id }}
                                        </a>
                                    @else
                                        #{{ $order->order_number ?? $order->id }}
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-ink-muted">
                                    {{ $order->user->name ?? $order->customer_name ?? 'Guest' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @php $statusStyle = $orderStatuses[$order->order_status] ?? ['label' => ucfirst($order->order_status ?? 'pending'), 'bg' => 'bg-plum-soft text-plum border-plum/20']; @endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusStyle['bg'] }}">
                                        {{ $statusStyle['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-medium tabular-nums">
                                    &#8377;{{ number_format((float) ($order->total_amount ?? 0), 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-xs text-ink-muted">
                                    No orders placed yet. New orders will appear here automatically.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Integrations & Quick Operations --}}
        <div class="space-y-6">
            @php
                $razorpayEnabled = filter_var(\App\Models\Setting::getValue('razorpay_enabled', false), FILTER_VALIDATE_BOOLEAN);
                $razorpayHasKeys = filled(\App\Models\Setting::getValue('razorpay_key_id'));

                $shiprocketEnabled = filter_var(\App\Models\Setting::getValue('shiprocket_enabled', true), FILTER_VALIDATE_BOOLEAN);
                $shiprocketHasCreds = filled(\App\Models\Setting::getValue('shiprocket_email'));

                $gokwikMasterDisabled = filter_var(\App\Models\Setting::getValue('gokwik_master_disabled', false), FILTER_VALIDATE_BOOLEAN);
                $gokwikEnabled = filter_var(\App\Models\Setting::getValue('gokwik_enabled', false), FILTER_VALIDATE_BOOLEAN);

                $guestCheckoutEnabled = filter_var(\App\Models\Setting::getValue('guest_checkout', true), FILTER_VALIDATE_BOOLEAN);
                $codEnabled = filter_var(\App\Models\Setting::getValue('cod', true), FILTER_VALIDATE_BOOLEAN);

                $otpChannel = \App\Models\Setting::getValue('otp_channel', 'sms');
                $otpChannelLabel = match ($otpChannel) {
                    'email' => 'Email',
                    'both' => 'Both (Email & SMS)',
                    default => 'SMS',
                };
            @endphp

            <div class="bg-surface border border-border-subtle rounded-2xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-serif text-lg font-bold text-ink">Connected Services</h2>
                    @if (Route::has('admin.settings.index'))
                        <a href="{{ route('admin.settings.index') }}" class="text-xs font-medium text-plum hover:underline">Configure &rarr;</a>
                    @endif
                </div>
                <ul class="space-y-3 text-xs">
                    <li class="flex items-center justify-between py-1.5 border-b border-border-subtle/70">
                        <span class="font-medium text-ink">Razorpay Checkout</span>
                        @if ($razorpayEnabled && $razorpayHasKeys)
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">Active</span>
                        @elseif ($razorpayEnabled)
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 font-medium">Keys Missing</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-canvas text-ink-muted font-medium">Disabled</span>
                        @endif
                    </li>
                    <li class="flex items-center justify-between py-1.5 border-b border-border-subtle/70">
                        <span class="font-medium text-ink">Shiprocket Logistics</span>
                        @if ($shiprocketEnabled && $shiprocketHasCreds)
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">Ready</span>
                        @elseif ($shiprocketEnabled)
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 font-medium">Credentials Missing</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-canvas text-ink-muted font-medium">Disabled</span>
                        @endif
                    </li>
                    <li class="flex items-center justify-between py-1.5 border-b border-border-subtle/70">
                        <span class="font-medium text-ink">GoKwik &amp; KwikPass</span>
                        @if ($gokwikMasterDisabled)
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 font-medium">Master Disabled</span>
                        @elseif ($gokwikEnabled)
                            <span class="px-2.5 py-0.5 rounded-full bg-gold-soft text-amber-800 font-medium">Active</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-canvas text-ink-muted font-medium">Disabled</span>
                        @endif
                    </li>
                    <li class="flex items-center justify-between py-1.5 border-b border-border-subtle/70">
                        <span class="font-medium text-ink">Guest Checkout</span>
                        <span class="px-2.5 py-0.5 rounded-full font-medium {{ $guestCheckoutEnabled ? 'bg-emerald-50 text-emerald-700' : 'bg-canvas text-ink-muted' }}">
                            {{ $guestCheckoutEnabled ? 'Enabled' : 'Disabled' }}
                        </span>
                    </li>
                    <li class="flex items-center justify-between py-1.5 border-b border-border-subtle/70">
                        <span class="font-medium text-ink">Cash on Delivery (COD)</span>
                        <span class="px-2.5 py-0.5 rounded-full font-medium {{ $codEnabled ? 'bg-emerald-50 text-emerald-700' : 'bg-canvas text-ink-muted' }}">
                            {{ $codEnabled ? 'Enabled' : 'Disabled' }}
                        </span>
                    </li>
                    <li class="flex items-center justify-between py-1.5">
                        <span class="font-medium text-ink">OTP Channel</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-plum-soft text-plum font-medium">{{ $otpChannelLabel }}</span>
                    </li>
                </ul>
            </div>

            <div class="bg-surface border border-border-subtle rounded-2xl p-5">
                <h2 class="font-serif text-lg font-bold text-ink mb-3">Quick Actions</h2>
                <div class="grid grid-cols-2 gap-2.5 text-xs font-medium">
                    <a href="{{ Route::has('admin.products.create') ? route('admin.products.create') : '#' }}"
                       class="p-3 rounded-xl border border-border-subtle hover:border-plum hover:bg-plum-soft/40 transition-colors text-center">
                        Add Product
                    </a>
                    <a href="{{ Route::has('admin.categories.index') ? route('admin.categories.index') : '#' }}"
                       class="p-3 rounded-xl border border-border-subtle hover:border-plum hover:bg-plum-soft/40 transition-colors text-center">
                        Categories
                    </a>
                    <a href="{{ Route::has('admin.lgbtq.index') ? route('admin.lgbtq.index') : '#' }}"
                       class="p-3 rounded-xl border border-border-subtle hover:border-plum hover:bg-plum-soft/40 transition-colors text-center">
                        LGBTQ+ Page
                    </a>
                    <a href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}"
                       class="p-3 rounded-xl border border-border-subtle hover:border-plum hover:bg-plum-soft/40 transition-colors text-center">
                        Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
