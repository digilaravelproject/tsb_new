@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2">
        <a href="{{ Route::has('admin.products.create') ? route('admin.products.create') : '#' }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-plum hover:bg-plum-dark text-white text-xs font-medium px-3.5 py-2 transition-colors">
            <span>+ New Product</span>
        </a>
    </div>
@endsection

@section('content')
    @php
        $stats = $stats ?? [];
        $orderStatuses = [
            'pending'     => ['label' => 'Pending',     'color' => '#F59E0B', 'bg' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'processing'  => ['label' => 'Processing',  'color' => '#3B82F6', 'bg' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'dispatched'  => ['label' => 'Dispatched',  'color' => '#8B5CF6', 'bg' => 'bg-violet-50 text-violet-700 border-violet-200'],
            'delivered'   => ['label' => 'Delivered',   'color' => '#10B981', 'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'cancelled'   => ['label' => 'Cancelled',   'color' => '#F43F5E', 'bg' => 'bg-rose-50 text-rose-700 border-rose-200'],
            'returned'    => ['label' => 'Returned',    'color' => '#64748B', 'bg' => 'bg-slate-100 text-slate-700 border-slate-200'],
        ];
    @endphp

    {{-- ============ KPI CARDS ============ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        {{-- Today's Sales --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-5 relative overflow-hidden">
            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-plum-soft/60" aria-hidden="true"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Today's Sales</p>
                    <p class="text-2xl font-bold tracking-tight text-ink mt-2 tabular-nums">
                        &#8377;{{ number_format((float) ($stats['today_revenue'] ?? 0), 2) }}
                    </p>
                    <p class="text-xs mt-1.5">
                        @if ((float) ($stats['revenue_delta'] ?? 0) >= 0)
                            <span class="text-emerald-600 font-semibold">↑ {{ abs($stats['revenue_delta'] ?? 0) }}%</span> vs yesterday
                        @else
                            <span class="text-rose-600 font-semibold">↓ {{ abs($stats['revenue_delta'] ?? 0) }}%</span> vs yesterday
                        @endif
                    </p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
        </div>

        {{-- Orders --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-5 relative overflow-hidden">
            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-plum-soft/60" aria-hidden="true"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Orders</p>
                    <p class="text-2xl font-bold tracking-tight text-ink mt-2 tabular-nums">
                        {{ number_format((int) ($stats['orders'] ?? 0)) }}
                    </p>
                    <div class="mt-1.5 flex flex-wrap gap-1">
                        @foreach ($orderStatuses as $key => $s)
                            @php $cnt = (int) ($stats[$key . '_orders'] ?? 0); @endphp
                            @if ($cnt > 0)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $s['bg'] }}">{{ $cnt }} {{ $s['label'] }}</span>
                            @endif
                        @endforeach
                    </div>
                </div>
                <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </span>
            </div>
        </div>

        {{-- Products --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-5 relative overflow-hidden">
            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-gold-soft/50" aria-hidden="true"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Products</p>
                    <p class="text-2xl font-bold tracking-tight text-ink mt-2 tabular-nums">
                        {{ number_format((int) ($stats['products'] ?? 0)) }}
                    </p>
                    <p class="text-xs text-ink-muted mt-1.5">Active boutique pieces</p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-gold-soft text-amber-700 border border-gold/30 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-14l8 4-8 4v6"/></svg>
                </span>
            </div>
        </div>

        {{-- Customers --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-5 relative overflow-hidden">
            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-violet-50" aria-hidden="true"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Customers</p>
                    <p class="text-2xl font-bold tracking-tight text-ink mt-2 tabular-nums">
                        {{ number_format((int) ($stats['customers'] ?? 0)) }}
                    </p>
                    <p class="text-xs text-ink-muted mt-1.5">{{ (int) ($stats['new_customers_today'] ?? 0) }} new today</p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 border border-violet-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2h5m9-9a4 4 0 11-8 0 4 4 0 018 0zm-4 9v-2"/></svg>
                </span>
            </div>
        </div>
    </div>

    {{-- ============ CHARTS ROW ============ --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
        {{-- Sales chart --}}
        <div class="xl:col-span-2 bg-surface border border-border-subtle rounded-2xl p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Sales Overview</h2>
                    <p class="text-xs text-ink-muted">Last 14 days revenue &amp; orders</p>
                </div>
                <div class="flex items-center gap-3 text-[11px] font-medium">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-plum inline-block"></span>Revenue</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-gold inline-block"></span>Orders</span>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        {{-- Order status donut --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-5">
            <div class="mb-4">
                <h2 class="text-base font-bold text-ink">Order Status</h2>
                <p class="text-xs text-ink-muted">Live breakdown</p>
            </div>
            <div class="relative h-44 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format((int) ($stats['orders'] ?? 0)) }}</p>
                    <p class="text-[11px] uppercase tracking-wider text-ink-muted">Total</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-1.5 mt-4">
                @foreach ($orderStatuses as $key => $s)
                    @php $cnt = (int) ($stats[$key . '_orders'] ?? 0); @endphp
                    @if ($cnt > 0)
                        <div class="flex items-center gap-2 text-xs">
                            <span class="w-2.5 h-2.5 rounded-full inline-block" style="background: {{ $s['color'] }}"></span>
                            <span class="text-ink-muted">{{ $s['label'] }}</span>
                            <span class="ml-auto font-semibold text-ink tabular-nums">{{ $cnt }}</span>
                        </div>
                    @endif
                @endforeach
                @if ((int) ($stats['orders'] ?? 0) === 0)
                    <p class="col-span-2 text-center text-xs text-ink-muted py-3">No orders yet</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ============ QUICK SHORTCUTS ============ --}}
    <div class="bg-surface border border-border-subtle rounded-2xl p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Quick Actions

{{-- Invoice Shortcut --}}
<div class="bg-surface border border-border-subtle rounded-2xl p-5 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-bold text-ink">Invoice Actions</h2>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
        @php
            $shortcuts = [
                ['route' => 'admin.orders.invoice', 'label' => 'View Invoice',  'icon' => 'M6 9h12M6 9a2 2 0 012-2h4a2 2 0 012 2M6 9a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V11a2 2 0 00-2-2h-4a2 2 0 00-2 2v2a2 2 0 012 2h4a2 2 0 012-2'],
            ];
        @endphp
        @foreach ($shortcuts as $s)
            @if (Route::has($s['route']))
                <a href="{{ route($s['route']) }}"
                    class="group flex flex-col items-center gap-2 p-3.5 rounded-xl border border-border-subtle hover:border-plum hover:bg-plum-soft/40 transition-colors text-center">
                    <span class="w-9 h-9 rounded-lg bg-canvas border border-border-subtle flex items-center justify-center text-ink-muted group-hover:text-plum group-hover:border-plum/30 transition-colors">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/></svg>
                    </span>
                    <span class="text-[11px] font-semibold text-ink group-hover:text-plum transition-colors">{{ $s['label'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
</div></h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
            @php
                $shortcuts = [
                    ['route' => 'admin.products.create', 'label' => 'Add Product',  'icon' => 'M12 4v16m8-8H4'],
                    ['route' => 'admin.orders.index',     'label' => 'All Orders',   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['route' => 'admin.products.low_stock','label' => 'Low Stock',  'icon' => 'M12 9v2m0 4h.01M10.3 3.9l-8.2 14.1A2 2 0 003.8 21h16.4a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z'],
                    ['route' => 'admin.products.top_selling','label' => 'Top Selling','icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                    ['route' => 'admin.coupons.index',    'label' => 'Coupons',     'icon' => 'M15 5l-2 2m0 0l2 2m-2-2H5m8 6l2 2m0 0l2 2m-2-2H5'],
                    ['route' => 'admin.categories.index', 'label' => 'Categories',  'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16'],
                    ['route' => 'admin.banners.index',    'label' => 'Banners',     'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['route' => 'admin.settings.index',   'label' => 'Settings',    'icon' => 'M10.325 4.317c.426-1.756 2.984-1.756 3.41 0a2.002 2.002 0 002.077 1.581 2.003 2.003 0 012.003 2.003 2.002 2.002 0 001.581 2.077c1.756.426 1.756 2.984 0 3.41a2.002 2.002 0 00-1.581 2.077 2.003 2.003 0 01-2.003 2.003 2.002 2.002 0 00-2.077 1.581c-.426 1.756-2.984 1.756-3.41 0a2.002 2.002 0 00-2.077-1.581 2.003 2.003 0 01-2.003-2.003 2.002 2.002 0 00-1.581-2.077c-1.756-.426-1.756-2.984 0-3.41a2.002 2.002 0 001.581-2.077 2.003 2.003 0 012.003-2.003 2.002 2.002 0 001.581-2.077zM12 13a1 1 0 100-2 1 1 0 000 2z'],
                ];
            @endphp
            @foreach ($shortcuts as $s)
                @if (Route::has($s['route']))
                    <a href="{{ route($s['route']) }}"
                       class="group flex flex-col items-center gap-2 p-3.5 rounded-xl border border-border-subtle hover:border-plum hover:bg-plum-soft/40 transition-colors text-center">
                        <span class="w-9 h-9 rounded-lg bg-canvas border border-border-subtle flex items-center justify-center text-ink-muted group-hover:text-plum group-hover:border-plum/30 transition-colors">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $s['icon'] }}"/></svg>
                        </span>
                        <span class="text-[11px] font-semibold text-ink group-hover:text-plum transition-colors">{{ $s['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        {{-- ============ TODAY'S ORDERS ============ --}}
        <div class="xl:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-ink leading-tight">Today's Orders</h2>
                    <p class="text-xs text-ink-muted">{{ ($todayOrders ?? collect())->count() }} placed today</p>
                </div>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-plum hover:underline">View all &rarr;</a>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Order</th>
                            <th class="px-5 py-3 font-semibold">Customer</th>
                            <th class="px-5 py-3 font-semibold">Items</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($todayOrders ?? [] as $order)
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="px-5 py-3.5 font-medium text-ink">
                                    @if (Route::has('admin.orders.show'))
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:text-plum">#{{ $order->order_number ?? $order->id }}</a>
                                    @else
                                        #{{ $order->order_number ?? $order->id }}
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-ink-muted">{{ $order->user->name ?? $order->customer_name ?? 'Guest' }}</td>
                                <td class="px-5 py-3.5 text-ink-muted">
                                    {{ $order->items->count() }} item{{ $order->items->count() !== 1 ? 's' : '' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @php $st = $orderStatuses[$order->order_status] ?? null; @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $st ? $st['bg'] : 'bg-plum-soft text-plum border-plum/20' }}">
                                        {{ ucfirst((string) ($order->order_status ?? 'pending')) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold tabular-nums">&#8377;{{ number_format((float) $order->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-xs text-ink-muted">
                                    No orders yet today. New orders will appear here instantly.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ============ TOP SELLING ============ --}}
        <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <h2 class="text-base font-bold text-ink">Top Products</h2>
                @if (Route::has('admin.products.top_selling'))
                    <a href="{{ route('admin.products.top_selling') }}" class="text-xs font-medium text-plum hover:underline">View all &rarr;</a>
                @endif
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($topSelling ?? [] as $product)
                    <div class="px-5 py-3.5 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0 flex items-center justify-center">
                            @if ($product->main_image)
                                <img src="{{ asset($product->main_image) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <span class="text-ink-muted text-xs">?</span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-ink truncate">{{ $product->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $product->total_sold_qty ?? 0 }} sold &middot; &#8377;{{ number_format((float) ($product->total_sold_value ?? 0), 0) }}</p>
                        </div>
                        @if (Route::has('admin.products.edit'))
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="text-[11px] font-medium text-plum hover:underline shrink-0">Edit</a>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-xs text-ink-muted">No sales data yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ============ LOW STOCK + RECENT ORDERS ROW ============ --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mt-4">
        {{-- Low stock --}}
        <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <h2 class="text-base font-bold text-ink">Low Stock</h2>
                @if (Route::has('admin.products.low_stock'))
                    <a href="{{ route('admin.products.low_stock') }}" class="text-xs font-medium text-plum hover:underline">View all &rarr;</a>
                @endif
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($lowStockProducts ?? [] as $product)
                    <div class="px-5 py-3 flex items-center gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-ink truncate">{{ $product->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $product->sku ?: 'SKU —' }}</p>
                        </div>
                        @php $level = max(0, (int) $product->in_stock); @endphp
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold tabular-nums shrink-0 border
                            {{ $level === 0 ? 'bg-rose-50 text-rose-700 border-rose-200' : ($level <= 3 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-canvas text-ink-muted border-border-subtle') }}">
                            {{ $level === 0 ? 'Out of stock' : $level . ' left' }}
                        </span>
                        @if (Route::has('admin.products.edit'))
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="text-[11px] font-medium text-plum hover:underline shrink-0">Restock</a>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-xs text-ink-muted">All products have healthy stock levels. ✅</p>
                @endforelse
            </div>
        </div>

        {{-- Recent orders (all) --}}
        <div class="xl:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle">
                <h2 class="text-base font-bold text-ink">Recent Orders</h2>
                <p class="text-xs text-ink-muted">Latest storefront &amp; GoKwik checkouts</p>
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
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:text-plum">#{{ $order->order_number ?? $order->id }}</a>
                                    @else
                                        #{{ $order->order_number ?? $order->id }}
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-ink-muted">{{ $order->user->name ?? $order->customer_name ?? 'Guest' }}</td>
                                <td class="px-5 py-3.5">
                                    @php $st = $orderStatuses[$order->order_status] ?? null; @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $st ? $st['bg'] : 'bg-plum-soft text-plum border-plum/20' }}">
                                        {{ ucfirst((string) ($order->order_status ?? 'pending')) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold tabular-nums">&#8377;{{ number_format((float) $order->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-xs text-ink-muted">No orders placed yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @php
        // Precompute statusCounts for Chart.js — avoids blade compiler issues with inline closures
        $statusCountsData = array_filter([
            'pending'     => (int) ($stats['pending_orders'] ?? 0),
            'processing'  => (int) ($stats['processing_orders'] ?? 0),
            'dispatched'  => (int) ($stats['dispatched_orders'] ?? 0),
            'delivered'   => (int) ($stats['delivered_orders'] ?? 0),
            'cancelled'   => (int) ($stats['cancelled_orders'] ?? 0),
            'returned'    => (int) ($stats['returned_orders'] ?? 0),
        ], function ($v) { return $v > 0; });
    @endphp

    {{-- Chart.js (CDN — no build step needed on server) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') return;
            Chart.defaults.font.family = 'Jost, sans-serif';
            Chart.defaults.color = '#6B7280';

            const labels = @json($chartLabels ?? []);
            const revenue = @json($chartRevenue ?? []);
            const orders = @json($chartOrders ?? []);
            const statusCounts = @json($statusCountsData);

            // Sales chart (line + bar combo)
            const salesCtx = document.getElementById('salesChart');
            if (salesCtx) {
                new Chart(salesCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Revenue',
                                data: revenue,
                                borderColor: '#78051F',
                                backgroundColor: 'rgba(120, 5, 31, 0.08)',
                                fill: true,
                                tension: 0.35,
                                pointRadius: 3,
                                pointBackgroundColor: '#78051F',
                                borderWidth: 2,
                                yAxisID: 'y',
                            },
                            {
                                label: 'Orders',
                                data: orders,
                                type: 'bar',
                                backgroundColor: 'rgba(197, 158, 101, 0.5)',
                                borderRadius: 4,
                                barThickness: 14,
                                yAxisID: 'y1',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { position: 'left', grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { callback: function (v) { return '₹' + v; } } },
                            y1: { position: 'right', grid: { drawOnChartArea: false }, ticks: { precision: 0 } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            // Status donut
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                const colors = { pending: '#F59E0B', processing: '#3B82F6', dispatched: '#8B5CF6', delivered: '#10B981', cancelled: '#F43F5E', returned: '#64748B' };
                const keys = Object.keys(statusCounts).filter(function (k) { return statusCounts[k] > 0; });
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: keys.map(function (k) { return k.charAt(0).toUpperCase() + k.slice(1); }),
                        datasets: [{ data: keys.map(function (k) { return statusCounts[k]; }), backgroundColor: keys.map(function (k) { return colors[k]; }), borderWidth: 0, hoverOffset: 4 }]
                    },
                    options: {
                        cutout: '72%',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } }
                    }
                });
            }
        })();
    </script>
@endsection
