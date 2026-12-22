<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Admin' }} — The Secret Boutique</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_icon/favicon.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        /* Admin panel: enforce the sidebar font (Inter) across the entire UI,
           overriding serif (Poppins) headings so all text is consistent. */
        body.admin-body,
        body.admin-body *,
        body.admin-body .font-serif {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        }
    </style>
</head>
<body class="admin-body min-h-screen flex bg-canvas text-ink">
    {{-- Mobile Backdrop --}}
    <div id="adminSidebarBackdrop" class="fixed inset-0 z-30 bg-ink/40 backdrop-blur-xs hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="adminSidebar"
           class="print:hidden fixed inset-y-0 left-0 z-40 w-68 bg-surface border-r border-border-subtle flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:shrink-0">
        {{-- Brand Header --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-border-subtle bg-gradient-to-r from-plum-soft/60 to-surface">
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}" class="flex items-center gap-3 min-w-0">
                <span class="w-9 h-9 rounded-xl bg-plum text-white ring-1 ring-gold/40 shadow-xs flex items-center justify-center font-serif text-sm font-bold tracking-wider shrink-0">
                    TSB
                </span>
                <div class="truncate">
                    <p class="font-serif text-base font-bold tracking-wide text-ink truncate leading-tight">The Secret Boutique</p>
                    <p class="text-[10px] uppercase tracking-[0.18em] text-gold-ink font-semibold">Atelier Ops</p>
                </div>
            </a>
            <button id="adminSidebarClose" type="button" class="lg:hidden p-1.5 rounded-md text-ink-muted hover:text-ink hover:bg-canvas" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav id="adminSidebarNav" class="flex-1 overflow-y-auto px-3 py-4 space-y-2 text-[13.5px]">
            @php
                $navLink = function (string $routeName, string $label, string $activePattern) {
                    $url = Route::has($routeName) ? route($routeName) : '#';
                    $isActive = request()->routeIs($activePattern);
                    return [
                        'url' => $url,
                        'label' => $label,
                        'active' => $isActive,
                        'badge' => null,
                        'badgeClass' => '',
                    ];
                };

                $lowStockCount = $lowStockCount ?? 0;
                $outOfStockCount = $outOfStockCount ?? 0;
                $pendingReviewsCount = $pendingReviewsCount ?? 0;
                $orderCounts = $orderCounts ?? [
                    'pending' => 0,
                    'processing' => 0,
                    'dispatched' => 0,
                ];

                $dashActive = request()->routeIs('admin.dashboard');

                $navGroups = [
                    [
                        'id' => 'product-config',
                        'label' => 'Product Config',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>',
                        'items' => [
                            $navLink('admin.attributes.index', 'Attributes', 'admin.attributes.*'),
                            $navLink('admin.brands.index', 'Brands', 'admin.brands.*'),
                            $navLink('admin.categories.index', 'Categories', 'admin.categories.*'),
                        ],
                    ],
                    [
                        'id' => 'products',
                        'label' => 'Products',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
                        'items' => [
                            ['url' => route('admin.products.create'), 'label' => 'Add Product', 'active' => request()->routeIs('admin.products.create'), 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.products.index'), 'label' => 'All Products', 'active' => request()->routeIs('admin.products.index', 'admin.products.edit'), 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.products.low_stock'), 'label' => 'Low Stock Products', 'active' => request()->routeIs('admin.products.low_stock'), 'badge' => $lowStockCount ?: null, 'badgeClass' => 'bg-amber-100 text-amber-800'],
                            ['url' => route('admin.products.out_of_stock'), 'label' => 'Out of Stock Products', 'active' => request()->routeIs('admin.products.out_of_stock'), 'badge' => $outOfStockCount ?: null, 'badgeClass' => 'bg-rose-100 text-rose-800'],
                            ['url' => route('admin.products.top_selling'), 'label' => 'Top Selling Products', 'active' => request()->routeIs('admin.products.top_selling'), 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.products.trashed'), 'label' => 'Trashed Products', 'active' => request()->routeIs('admin.products.trashed'), 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.products.bulk_import'), 'label' => 'Bulk Import', 'active' => request()->routeIs('admin.products.bulk_import*'), 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.products.bulk_export'), 'label' => 'Bulk Export', 'active' => request()->routeIs('admin.products.bulk_export*'), 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.products.reviews'), 'label' => 'Reviews', 'active' => request()->routeIs('admin.products.reviews*'), 'badge' => $pendingReviewsCount ?: null, 'badgeClass' => 'bg-plum-soft text-plum'],
                        ],
                    ],
                    [
                        'id' => 'promotion',
                        'label' => 'Promotion',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>',
                        'items' => [
                            $navLink('admin.coupons.index', 'Coupons', 'admin.coupons.*'),
                            $navLink('admin.offers.index', 'Offers', 'admin.offers.*'),
                            $navLink('admin.lgbtq_banners.index', 'LGBTQ Banners', 'admin.lgbtq_banners.*'),
                        ],
                    ],
                    [
                        'id' => 'orders',
                        'label' => 'Orders',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>',
                        'items' => [
                            ['url' => route('admin.orders.index'), 'label' => 'All Orders', 'active' => request()->routeIs('admin.orders.index') && !request('status') && !request('cod'), 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.orders.index', ['status' => 'pending']), 'label' => 'Pending Orders', 'active' => request('status') === 'pending', 'badge' => $orderCounts['pending'] ?: null, 'badgeClass' => 'bg-amber-100 text-amber-800'],
                            ['url' => route('admin.orders.index', ['status' => 'processing']), 'label' => 'Processing Orders', 'active' => request('status') === 'processing', 'badge' => $orderCounts['processing'] ?: null, 'badgeClass' => 'bg-sky-100 text-sky-800'],
                            ['url' => route('admin.orders.index', ['status' => 'dispatched']), 'label' => 'Dispatched Orders', 'active' => request('status') === 'dispatched', 'badge' => $orderCounts['dispatched'] ?: null, 'badgeClass' => 'bg-plum-soft text-plum'],
                            ['url' => route('admin.orders.index', ['status' => 'delivered']), 'label' => 'Delivered Orders', 'active' => request('status') === 'delivered', 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.orders.index', ['status' => 'cancelled']), 'label' => 'Canceled Orders', 'active' => request('status') === 'cancelled', 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.orders.index', ['status' => 'returned']), 'label' => 'Returned Orders', 'active' => request('status') === 'returned', 'badge' => null, 'badgeClass' => ''],
                            ['url' => route('admin.orders.index', ['cod' => 1]), 'label' => 'COD Orders', 'active' => request()->boolean('cod'), 'badge' => null, 'badgeClass' => ''],
                        ],
                    ],
                    [
                        'id' => 'fulfillment',
                        'label' => 'Fulfillment',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>',
                        'items' => [
                            $navLink('admin.shipping.index', 'Shipping Methods', 'admin.shipping.*'),
                        ],
                    ],
                    [
                        'id' => 'storefront',
                        'label' => 'Storefront',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>',
                        'items' => [
                            $navLink('admin.homepage.index', 'Home Page Setup', 'admin.homepage.*'),
                            $navLink('admin.banners.index', 'Banners & Sliders', 'admin.banners.*'),
                            $navLink('admin.lgbtq.index', 'LGBTQ+ Collection', 'admin.lgbtq.*'),
                            $navLink('admin.settings.index', 'Store Settings', 'admin.settings.*'),
                            $navLink('admin.profile', 'Admin Profile', 'admin.profile*'),
                        ],
                    ],
                    [
                        'id' => 'integrations',
                        'label' => 'Integrations',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
                        'items' => [
                            $navLink('admin.logs.payments', 'Payment Logs', 'admin.logs.payments*'),
                            $navLink('admin.logs.sms', 'SMS Logs', 'admin.logs.sms*'),
                        ],
                    ],
                ];
            @endphp

            {{-- Dashboard Link --}}
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-all {{ $dashActive ? 'bg-plum-soft text-plum font-semibold shadow-xs' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}"
               @if($dashActive) data-nav-active="1" @endif>
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>

            {{-- Collapsible Accordion Groups --}}
            @foreach ($navGroups as $group)
                @php
                    $groupActive = collect($group['items'])->contains(fn ($i) => !empty($i['active']));
                @endphp
                <div class="nav-group rounded-xl" data-nav-group="{{ $group['id'] }}" data-has-active="{{ $groupActive ? '1' : '0' }}">
                    <button type="button"
                            onclick="toggleNavGroup('{{ $group['id'] }}')"
                            class="nav-group-btn w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl font-semibold transition-all cursor-pointer {{ $groupActive ? 'text-plum bg-plum-soft/50' : 'text-ink hover:bg-canvas' }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4 shrink-0 {{ $groupActive ? 'text-plum' : 'text-ink-muted' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">{!! $group['icon'] !!}</svg>
                            <span class="truncate">{{ $group['label'] }}</span>
                        </span>
                        <svg class="nav-chevron w-3.5 h-3.5 shrink-0 text-ink-muted transition-transform duration-200 {{ $groupActive ? 'rotate-180 text-plum' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <ul class="nav-group-list {{ $groupActive ? '' : 'hidden' }} mt-1 ml-3 pl-3 border-l border-border-subtle space-y-0.5">
                        @foreach ($group['items'] as $item)
                            <li>
                                <a href="{{ $item['url'] }}"
                                   class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-lg transition-all {{ $item['active'] ? 'bg-plum-soft text-plum font-semibold' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}"
                                   @if($item['active']) data-nav-active="1" @endif>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    @if (!empty($item['badge']))
                                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums shrink-0 {{ $item['badgeClass'] }}">{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        {{-- Bottom Storefront Link --}}
        <div class="p-3 border-t border-border-subtle">
            <a href="{{ url('/') }}" target="_blank"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium text-ink-muted hover:text-plum hover:bg-plum-soft transition-colors">
                <span>View Live Storefront</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>
    </aside>

    {{-- Main Column --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Bar --}}
        <header class="print:hidden h-16 bg-surface/90 backdrop-blur-md border-b border-border-subtle sticky top-0 z-20 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button id="adminSidebarOpen" type="button" class="lg:hidden p-2 -ml-2 rounded-lg text-ink-muted hover:text-ink hover:bg-canvas" aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="truncate">
                    <h1 class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-ink truncate">{{ $pageTitle ?? 'Dashboard' }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @yield('header-actions')
                <div class="h-6 w-px bg-border-subtle hidden sm:block"></div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ Route::has('admin.profile') ? route('admin.profile') : '#' }}" class="text-right hidden sm:block hover:opacity-80 transition-opacity">
                        <p class="text-xs font-semibold text-ink">{{ auth('admin')->user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-gold-ink font-medium">Profile &amp; Settings</p>
                    </a>
                    @if (Route::has('admin.logout'))
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-medium text-ink-muted hover:text-plum hover:border-plum/40 hover:bg-plum-soft/40 transition-colors cursor-pointer">
                                Sign out
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            {{-- Flash Notifications --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                    <p class="font-semibold mb-1">Please review the following:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            function buildCustomSelect(select) {
                if (select.dataset.tsbSelectDone || select.multiple || select.hasAttribute('data-native-select')) return;
                select.dataset.tsbSelectDone = '1';

                const isInline = select.classList.contains('border-0') || select.classList.contains('bg-transparent');
                const isCompact = select.classList.contains('text-xs');

                const wrapper = document.createElement('div');
                wrapper.className = 'tsb-custom-select relative ' + (isInline ? 'inline-block min-w-[140px]' : (select.classList.contains('w-full') ? 'w-full' : 'inline-block min-w-[140px]'));

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.className = isInline
                    ? 'w-full flex items-center justify-between gap-2 px-2 py-0.5 text-xs font-medium text-plum bg-transparent cursor-pointer focus:outline-none'
                    : `w-full rounded-xl border border-border-subtle bg-white ${isCompact ? 'px-3 py-2 text-xs' : 'px-3.5 py-2 text-sm'} text-left text-ink flex items-center justify-between gap-2 hover:border-plum focus:border-plum focus:outline-none cursor-pointer`;

                const labelSpan = document.createElement('span');
                labelSpan.className = 'truncate';
                const chevron = document.createElement('span');
                chevron.innerHTML = '<svg class="w-4 h-4 text-ink-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>';
                trigger.append(labelSpan, chevron);

                const menu = document.createElement('div');
                menu.className = 'tsb-dd-menu hidden absolute left-0 z-50 mt-1.5 min-w-full w-max max-w-xs rounded-xl border border-border-subtle bg-white shadow-xl overflow-hidden';

                let searchInput = null;
                if (select.options.length > 8) {
                    const searchWrap = document.createElement('div');
                    searchWrap.className = 'p-2 border-b border-border-subtle bg-canvas/50';
                    searchInput = document.createElement('input');
                    searchInput.type = 'text';
                    searchInput.placeholder = 'Search...';
                    searchInput.className = 'w-full rounded-lg border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none';
                    searchWrap.appendChild(searchInput);
                    menu.appendChild(searchWrap);
                }

                const list = document.createElement('div');
                list.setAttribute('role', 'listbox');
                list.className = 'max-h-60 overflow-y-auto divide-y divide-border-subtle/50';
                menu.appendChild(list);

                const syncTriggerLabel = () => {
                    const selOpt = select.options[select.selectedIndex] || select.options[0];
                    labelSpan.textContent = selOpt ? selOpt.textContent.trim() : '';
                };

                const renderOptions = (query = '') => {
                    const q = query.trim().toLowerCase();
                    list.innerHTML = '';
                    Array.from(select.options).forEach((opt) => {
                        if (opt.hidden) return;
                        const txt = opt.textContent.trim();
                        if (q && !txt.toLowerCase().includes(q)) return;

                        const isSelected = opt.value === select.value;
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.setAttribute('role', 'option');
                        btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                        btn.disabled = opt.disabled;
                        btn.className = `w-full px-3.5 py-2 text-left text-xs flex items-center justify-between gap-3 transition-colors ${
                            opt.disabled
                                ? 'opacity-40 cursor-not-allowed text-ink-muted'
                                : (isSelected ? 'bg-plum-soft text-plum font-semibold cursor-pointer' : 'text-ink hover:bg-canvas cursor-pointer')
                        }`;
                        const t = document.createElement('span');
                        t.className = 'truncate';
                        t.textContent = txt;
                        btn.appendChild(t);

                        if (isSelected && !opt.disabled) {
                            const ck = document.createElement('span');
                            ck.className = 'text-plum font-bold shrink-0';
                            ck.textContent = '✓';
                            btn.appendChild(ck);
                        }

                        btn.addEventListener('click', () => {
                            if (opt.disabled) return;
                            select.value = opt.value;
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                            syncTriggerLabel();
                            menu.classList.add('hidden');
                            trigger.setAttribute('aria-expanded', 'false');
                        });
                        list.appendChild(btn);
                    });
                };

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const wasHidden = menu.classList.contains('hidden');
                    document.querySelectorAll('.tsb-custom-select').forEach(w => {
                        w.querySelector('.tsb-dd-menu')?.classList.add('hidden');
                        w.querySelector('button[aria-haspopup="listbox"]')?.setAttribute('aria-expanded', 'false');
                    });
                    if (wasHidden) {
                        if (searchInput) searchInput.value = '';
                        renderOptions('');
                        menu.classList.remove('hidden');
                        trigger.setAttribute('aria-expanded', 'true');
                        if (searchInput) setTimeout(() => searchInput.focus(), 10);
                    }
                });

                if (searchInput) {
                    searchInput.addEventListener('input', () => renderOptions(searchInput.value));
                    searchInput.addEventListener('click', (e) => e.stopPropagation());
                }

                select.addEventListener('change', syncTriggerLabel);
                new MutationObserver(() => {
                    syncTriggerLabel();
                    if (!menu.classList.contains('hidden')) renderOptions(searchInput ? searchInput.value : '');
                }).observe(select, { attributes: true, childList: true, subtree: true });

                select.style.display = 'none';
                select.setAttribute('aria-hidden', 'true');
                select.tabIndex = -1;
                select.parentNode.insertBefore(wrapper, select);
                wrapper.append(trigger, menu, select);
                syncTriggerLabel();
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('select:not([multiple]):not([data-native-select])').forEach(buildCustomSelect);

                // Watch for dynamically added <select> elements (e.g. variant rows, modals)
                new MutationObserver((mutations) => {
                    mutations.forEach((m) => {
                        m.addedNodes.forEach((node) => {
                            if (node.nodeType !== 1) return;
                            if (node.matches && node.matches('select:not([multiple]):not([data-native-select])')) {
                                buildCustomSelect(node);
                            }
                            if (node.querySelectorAll) {
                                node.querySelectorAll('select:not([multiple]):not([data-native-select])').forEach(buildCustomSelect);
                            }
                        });
                    });
                }).observe(document.body, { childList: true, subtree: true });
            });

            const closeAllCustomSelects = () => {
                document.querySelectorAll('.tsb-custom-select').forEach(w => {
                    w.querySelector('.tsb-dd-menu')?.classList.add('hidden');
                    w.querySelector('button[aria-haspopup="listbox"]')?.setAttribute('aria-expanded', 'false');
                });
            };

            document.addEventListener('click', (e) => {
                if (!e.target.closest('.tsb-custom-select')) {
                    closeAllCustomSelects();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const openMenu = document.querySelector('.tsb-dd-menu:not(.hidden)');
                    if (openMenu) {
                        const wrapper = openMenu.closest('.tsb-custom-select');
                        closeAllCustomSelects();
                        if (wrapper && wrapper.contains(document.activeElement)) {
                            wrapper.querySelector('button[aria-haspopup="listbox"]')?.focus();
                        }
                    }
                }
            });

            // Global lightweight form submit loading state
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!form || e.defaultPrevented || form.hasAttribute('data-no-loading')) return;
                const btn = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
                if (!btn || btn.disabled) return;
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-wait');
                if (btn.tagName === 'BUTTON') {
                    btn.textContent = (form.getAttribute('method') || 'get').toLowerCase() === 'get' ? 'Loading...' : 'Saving...';
                }
            });
        })();

        // Collapsible Sidebar Accordion + Mobile Drawer + Active State Persistence
        function toggleNavGroup(groupId, forceState = null) {
            const group = document.querySelector(`.nav-group[data-nav-group="${groupId}"]`);
            if (!group) return;
            const list = group.querySelector('.nav-group-list');
            const chevron = group.querySelector('.nav-chevron');
            const isOpen = forceState !== null ? !forceState : !list.classList.contains('hidden');
            list.classList.toggle('hidden', isOpen);
            if (chevron) chevron.classList.toggle('rotate-180', !isOpen);

            try {
                const saved = JSON.parse(localStorage.getItem('tsb_admin_nav_open') || '{}');
                saved[groupId] = !isOpen;
                localStorage.setItem('tsb_admin_nav_open', JSON.stringify(saved));
            } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Restore saved open groups (active group always stays open)
            try {
                const saved = JSON.parse(localStorage.getItem('tsb_admin_nav_open') || '{}');
                document.querySelectorAll('.nav-group').forEach(group => {
                    const id = group.dataset.navGroup;
                    if (group.dataset.hasActive === '1') {
                        toggleNavGroup(id, true);
                    } else if (typeof saved[id] === 'boolean') {
                        toggleNavGroup(id, saved[id]);
                    }
                });
            } catch (e) {}

            // Scroll active nav link into view on refresh
            const activeNav = document.querySelector('#adminSidebarNav [data-nav-active="1"]');
            if (activeNav) {
                activeNav.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }

            // Mobile Drawer Open/Close
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const openBtn = document.getElementById('adminSidebarOpen');
            const closeBtn = document.getElementById('adminSidebarClose');

            const openDrawer = () => {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
                document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
            };
            const closeDrawer = () => {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
            };

            openBtn?.addEventListener('click', openDrawer);
            closeBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeDrawer();
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
