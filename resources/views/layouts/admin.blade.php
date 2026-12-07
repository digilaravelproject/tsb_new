<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Admin' }} — The Secret Boutique</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_icon/favicon.png') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="admin-body min-h-screen flex bg-canvas text-ink">
    {{-- Mobile Backdrop --}}
    <div id="adminSidebarBackdrop" class="fixed inset-0 z-30 bg-ink/40 backdrop-blur-xs hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="adminSidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-surface border-r border-border-subtle flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0 lg:static lg:shrink-0">
        {{-- Brand Header --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-border-subtle">
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}" class="flex items-center gap-2.5 min-w-0">
                <span class="w-8 h-8 rounded-lg bg-plum text-white flex items-center justify-center text-xs font-semibold tracking-wider shrink-0">
                    TSB
                </span>
                <div class="truncate">
                    <p class="text-sm font-semibold tracking-tight text-ink truncate">The Secret Boutique</p>
                    <p class="text-[11px] uppercase tracking-widest text-gold font-medium">Atelier Ops</p>
                </div>
            </a>
            <button id="adminSidebarClose" type="button" class="lg:hidden p-1.5 rounded-md text-ink-muted hover:text-ink hover:bg-canvas" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 text-[14px]">
            @php
                $navLink = function (string $routeName, string $label, string $activePattern) {
                    $url = Route::has($routeName) ? route($routeName) : '#';
                    $isActive = request()->routeIs($activePattern);
                    return [
                        'url' => $url,
                        'label' => $label,
                        'active' => $isActive,
                    ];
                };
            @endphp

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Overview</p>
                <ul class="space-y-1">
                    @php $item = $navLink('admin.dashboard', 'Dashboard', 'admin.dashboard'); @endphp
                    <li>
                        <a href="{{ $item['url'] }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            @php
                $lowStockCount = \App\Models\Product::where('in_stock', '>', 0)->whereRaw('in_stock <= COALESCE(alert_quantity, 5)')->count();
                $outOfStockCount = \App\Models\Product::where('in_stock', '<=', 0)->count();
                $pendingReviewsCount = \App\Models\ProductReview::where('status', 'pending')->count();
            @endphp

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Product Config</p>
                <ul class="space-y-1">
                    @foreach ([
                        $navLink('admin.attributes.index', 'Attributes', 'admin.attributes.*'),
                        $navLink('admin.brands.index', 'Brands', 'admin.brands.*'),
                        $navLink('admin.categories.index', 'Categories', 'admin.categories.*'),
                    ] as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $item['active'] ? 'bg-plum' : 'bg-border-subtle' }}"></span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Products</p>
                <ul class="space-y-1">
                    @foreach ([
                        ['url' => route('admin.products.create'), 'label' => 'Add Product', 'active' => request()->routeIs('admin.products.create'), 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.products.index'), 'label' => 'All Products', 'active' => request()->routeIs('admin.products.index', 'admin.products.edit'), 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.products.low_stock'), 'label' => 'Low Stock Products', 'active' => request()->routeIs('admin.products.low_stock'), 'badge' => $lowStockCount ?: null, 'badgeClass' => 'bg-amber-100 text-amber-800'],
                        ['url' => route('admin.products.out_of_stock'), 'label' => 'Out of Stock Products', 'active' => request()->routeIs('admin.products.out_of_stock'), 'badge' => $outOfStockCount ?: null, 'badgeClass' => 'bg-rose-100 text-rose-800'],
                        ['url' => route('admin.products.top_selling'), 'label' => 'Top Selling Products', 'active' => request()->routeIs('admin.products.top_selling'), 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.products.trashed'), 'label' => 'Trashed Products', 'active' => request()->routeIs('admin.products.trashed'), 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.products.bulk_import'), 'label' => 'Bulk Import', 'active' => request()->routeIs('admin.products.bulk_import*'), 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.products.bulk_export'), 'label' => 'Bulk Export', 'active' => request()->routeIs('admin.products.bulk_export*'), 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.products.reviews'), 'label' => 'Reviews', 'active' => request()->routeIs('admin.products.reviews*'), 'badge' => $pendingReviewsCount ?: null, 'badgeClass' => 'bg-plum-soft text-plum'],
                    ] as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                                <span class="flex items-center gap-3 min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $item['active'] ? 'bg-plum' : 'bg-border-subtle' }}"></span>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </span>
                                @if ($item['badge'])
                                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums {{ $item['badgeClass'] }}">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Promotion</p>
                <ul class="space-y-1">
                    @foreach ([
                        $navLink('admin.coupons.index', 'Coupons', 'admin.coupons.*'),
                        $navLink('admin.offers.index', 'Offers', 'admin.offers.*'),
                        $navLink('admin.lgbtq_banners.index', 'LGBTQ Banners', 'admin.lgbtq_banners.*'),
                    ] as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $item['active'] ? 'bg-plum' : 'bg-border-subtle' }}"></span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @php
                $orderCounts = [
                    'pending' => \App\Models\Order::where('order_status', 'pending')->count(),
                    'processing' => \App\Models\Order::where('order_status', 'processing')->count(),
                    'dispatched' => \App\Models\Order::where('order_status', 'dispatched')->count(),
                ];
            @endphp

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Orders</p>
                <ul class="space-y-1">
                    @foreach ([
                        ['url' => route('admin.orders.index'), 'label' => 'All Orders', 'active' => request()->routeIs('admin.orders.index') && !request('status') && !request('cod'), 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.orders.index', ['status' => 'pending']), 'label' => 'Pending Orders', 'active' => request('status') === 'pending', 'badge' => $orderCounts['pending'] ?: null, 'badgeClass' => 'bg-amber-100 text-amber-800'],
                        ['url' => route('admin.orders.index', ['status' => 'processing']), 'label' => 'Processing Orders', 'active' => request('status') === 'processing', 'badge' => $orderCounts['processing'] ?: null, 'badgeClass' => 'bg-sky-100 text-sky-800'],
                        ['url' => route('admin.orders.index', ['status' => 'dispatched']), 'label' => 'Dispatched Orders', 'active' => request('status') === 'dispatched', 'badge' => $orderCounts['dispatched'] ?: null, 'badgeClass' => 'bg-indigo-100 text-indigo-800'],
                        ['url' => route('admin.orders.index', ['status' => 'delivered']), 'label' => 'Delivered Orders', 'active' => request('status') === 'delivered', 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.orders.index', ['status' => 'cancelled']), 'label' => 'Canceled Orders', 'active' => request('status') === 'cancelled', 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.orders.index', ['status' => 'returned']), 'label' => 'Returned Orders', 'active' => request('status') === 'returned', 'badge' => null, 'badgeClass' => ''],
                        ['url' => route('admin.orders.index', ['cod' => 1]), 'label' => 'COD Orders', 'active' => request()->boolean('cod'), 'badge' => null, 'badgeClass' => ''],
                    ] as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                                <span class="flex items-center gap-3 min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $item['active'] ? 'bg-plum' : 'bg-border-subtle' }}"></span>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </span>
                                @if ($item['badge'])
                                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums {{ $item['badgeClass'] }}">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Fulfillment</p>
                <ul class="space-y-1">
                    @foreach ([
                        $navLink('admin.shipping.index', 'Shipping Methods', 'admin.shipping.*'),
                    ] as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $item['active'] ? 'bg-plum' : 'bg-border-subtle' }}"></span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Storefront</p>
                <ul class="space-y-1">
                    @foreach ([
                        $navLink('admin.banners.index', 'Banners & Sliders', 'admin.banners.*'),
                        $navLink('admin.lgbtq.index', 'LGBTQ+ Collection', 'admin.lgbtq.*'),
                        $navLink('admin.settings.index', 'Store Settings', 'admin.settings.*'),
                    ] as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $item['active'] ? 'bg-plum' : 'bg-border-subtle' }}"></span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Integrations</p>
                <ul class="space-y-1">
                    @foreach ([
                        $navLink('admin.logs.payments', 'Payment Logs', 'admin.logs.payments*'),
                        $navLink('admin.logs.sms', 'SMS Logs', 'admin.logs.sms*'),
                    ] as $item)
                        <li>
                            <a href="{{ $item['url'] }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-plum-soft text-plum' : 'text-ink-muted hover:text-ink hover:bg-canvas' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $item['active'] ? 'bg-plum' : 'bg-border-subtle' }}"></span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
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
        <header class="h-16 bg-surface/90 backdrop-blur-md border-b border-border-subtle sticky top-0 z-20 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button id="adminSidebarOpen" type="button" class="lg:hidden p-2 -ml-2 rounded-lg text-ink-muted hover:text-ink hover:bg-canvas" aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="truncate">
                    <h1 class="text-base sm:text-lg font-semibold tracking-tight text-ink truncate">{{ $pageTitle ?? 'Dashboard' }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @yield('header-actions')
                <div class="h-6 w-px bg-border-subtle hidden sm:block"></div>
                <div class="flex items-center gap-2.5">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-semibold text-ink">{{ auth('admin')->user()->name ?? 'Admin' }}</p>
                        <p class="text-[11px] text-ink-muted">Store Manager</p>
                    </div>
                    @if (Route::has('admin.logout'))
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-medium text-ink-muted hover:text-ink hover:bg-canvas transition-colors">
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
                list.className = 'max-h-60 overflow-y-auto divide-y divide-slate-100';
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
                        });
                        list.appendChild(btn);
                    });
                };

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const wasHidden = menu.classList.contains('hidden');
                    document.querySelectorAll('.tsb-dd-menu').forEach(m => m.classList.add('hidden'));
                    if (wasHidden) {
                        if (searchInput) searchInput.value = '';
                        renderOptions('');
                        menu.classList.remove('hidden');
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

                select.classList.add('hidden');
                select.parentNode.insertBefore(wrapper, select);
                wrapper.append(trigger, menu, select);
                syncTriggerLabel();
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('select').forEach(buildCustomSelect);
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('.tsb-custom-select')) {
                    document.querySelectorAll('.tsb-dd-menu').forEach(m => m.classList.add('hidden'));
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
