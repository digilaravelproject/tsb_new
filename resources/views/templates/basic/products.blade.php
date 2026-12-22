@extends('Template::layouts.master')

@section('content')
    @php
        $request = request();

        $brandParam = $request->query('brand', []);
        $selectedBrands = is_array($brandParam) ? $brandParam : array_filter(explode(',', (string) $brandParam));

        $attrParam = $request->query('attribute_values', []);
        $selectedAttrValues = is_array($attrParam) ? array_map('strval', $attrParam) : array_filter(explode(',', (string) $attrParam));

        $selectedAvailability = (string) $request->query('availability', '');

        $fileHelper = function ($path) {
            if (!$path) return false;
            return file_exists($path) || file_exists(base_path('../' . $path)) || file_exists(public_path($path));
        };

        $resolveCategoryBanner = function (?string $raw) use ($fileHelper): ?string {
            $raw = trim((string) $raw);
            if ($raw === '') {
                return null;
            }
            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                return $raw;
            }
            $clean = ltrim($raw, '/');
            if (str_contains($clean, '/') && $fileHelper($clean)) {
                return getImage($clean);
            }
            $legacy = getFilePath('headerBanner') . '/' . $clean;
            if ($fileHelper($legacy)) {
                return getImage($legacy);
            }
            if (str_starts_with($clean, 'storage/') || str_starts_with($clean, 'assets/')) {
                return getImage($clean);
            }

            return null;
        };

        $fallbackBanner = asset('assets/images/category_banners/new-arrivals.jpg');
        $activeBanner = null;

        if (isset($category)) {
            $activeBanner = $resolveCategoryBanner($category->header_banner);

            if (!$activeBanner) {
                $ancestor = $category->parent;
                $guard = 0;
                while ($ancestor && $guard < 5) {
                    $activeBanner = $resolveCategoryBanner($ancestor->header_banner);
                    if ($activeBanner) {
                        break;
                    }
                    $ancestor = $ancestor->parent;
                    $guard++;
                }
            }
        }

        if (!$activeBanner && isset($productsPageBanner) && $productsPageBanner) {
            $activeBanner = $productsPageBanner;
        } elseif (!$activeBanner && isset($category) && $category->banner && $fileHelper(getFilePath('category') . '/' . $category->banner)) {
            $activeBanner = getImage(getFilePath('category') . '/' . $category->banner);
        } elseif (!$activeBanner && isset($category) && $category->image && $fileHelper('assets/images/category_banners/' . $category->image)) {
            $activeBanner = asset('assets/images/category_banners/' . $category->image);
        } elseif (!$activeBanner) {
            $activeBanner = $fallbackBanner;
        }

        $bannerHeading = $pageTitle ?? 'All Products';
        if ($request->filled('search')) {
            $bannerHeading = __('Search: ') . '"' . $request->search . '"';
        }

        $sortLabels = [
            'featured'   => __('Featured'),
            'latest'     => __('Date, new to old'),
            'oldest'     => __('Date, old to new'),
            'price_lth'  => __('Price, low to high'),
            'price_htl'  => __('Price, high to low'),
            'alpha_asc'  => __('Alphabetically, A-Z'),
            'alpha_desc' => __('Alphabetically, Z-A'),
            'rating'     => __('Top rated'),
        ];
        $curSort = $request->query('sort_by', 'featured');
        if (!isset($sortLabels[$curSort])) {
            $curSort = 'featured';
        }

        $minBound = (int) floor($minPrice ?? 0);
        $maxBound = (int) ceil($maxPrice ?? 10000);
        if ($maxBound <= $minBound) {
            $maxBound = $minBound + 1000;
        }
        $curMinVal = $request->filled('min_price') ? max($minBound, (int) $request->min_price) : $minBound;
        $curMaxVal = $request->filled('max_price') ? min($maxBound, (int) $request->max_price) : $maxBound;
        if ($curMinVal > $curMaxVal) {
            $curMinVal = $minBound;
        }

        $firstItem = $products->firstItem() ?? 0;
        $lastItem = $products->lastItem() ?? 0;
        $totalItems = $products->total();
    @endphp

    <div class="faith-col-page">
        {{-- 1. Faith Demo Collection Hero Banner --}}
        <section class="faith-col-banner" aria-label="{{ __($bannerHeading) }}">
            <div class="faith-col-banner-media">
                <img src="{{ $activeBanner }}"
                     alt="{{ __($bannerHeading) }}"
                     onerror="this.onerror=null;this.src='{{ $fallbackBanner }}';"
                     loading="eager">
                <div class="faith-col-banner-overlay"></div>
            </div>
            <div class="faith-col-banner-inner">
                <div class="faith-col-banner-content">
                    <h1 class="faith-col-banner-title">{{ __($bannerHeading) }}</h1>
                    @if (!blank($breadcrumbs))
                        <nav aria-label="breadcrumb" class="faith-col-breadcrumbs">
                            <ol>
                                @foreach ($breadcrumbs as $key => $link)
                                    @if (!$loop->last && $link)
                                        <li><a href="{{ $link }}">{{ __($key) }}</a></li>
                                    @else
                                        <li aria-current="page">{{ __($key) }}</li>
                                    @endif
                                @endforeach
                            </ol>
                        </nav>
                    @endif
                </div>
            </div>
        </section>

        {{-- 2. Main Collection Layout (Sticky Sidebar + Toolbar + Grid/List + Load More) --}}
        <section class="faith-col-section">
            <div class="faith-col-container">
                <div class="faith-col-layout">

                    {{-- Backdrop Overlay for Mobile Filter Drawer --}}
                    <div class="faith-drawer-backdrop" id="faithDrawerBackdrop"></div>

                    {{-- Left Filter Sidebar (Desktop Sticky 260px / Mobile Left Slide-Over Drawer) --}}
                    <aside class="faith-col-side" id="faithFiltersDrawer" aria-label="@lang('Filters')">
                        <div class="faith-drawer-panel">
                            {{-- Mobile Drawer Header --}}
                            <div class="faith-drawer-head">
                                <h2>@lang('Filter and sort')</h2>
                                <button type="button" class="faith-drawer-close" id="faithDrawerClose" aria-label="@lang('Close filters')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </div>

                            <div class="faith-drawer-body">
                                {{-- Mobile Sort By inside Drawer --}}
                                <div class="faith-panel-sort">
                                    <label class="faith-panel-sort-label">@lang('Sort by')</label>
                                    <div class="faith-custom-select" data-sort-select>
                                        <button type="button" class="faith-cs-trigger" aria-expanded="false">
                                            <span class="faith-cs-label">{{ $sortLabels[$curSort] }}</span>
                                            <svg class="faith-cs-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                        </button>
                                        <ul class="faith-cs-menu" role="listbox">
                                            @foreach ($sortLabels as $sVal => $sLabel)
                                                <li class="faith-cs-option {{ $curSort === $sVal ? 'is-selected' : '' }}" data-value="{{ $sVal }}" role="option" aria-selected="{{ $curSort === $sVal ? 'true' : 'false' }}">
                                                    {{ $sLabel }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <form action="" method="get" id="faithFilterForm" class="faith-col-filters">
                                    <input type="hidden" name="sort_by" id="faithSortInput" value="{{ $curSort }}">
                                    @if ($request->filled('search'))
                                        <input type="hidden" name="search" value="{{ $request->search }}">
                                    @endif

                                    {{-- Card 1: Availability --}}
                                    <details class="faith-acc-card" open>
                                        <summary class="faith-acc-head">
                                            <span>@lang('Availability')</span>
                                            <span class="faith-acc-icon" aria-hidden="true">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                            </span>
                                        </summary>
                                        <div class="faith-acc-expand">
                                            <div class="faith-acc-body">
                                                <div class="faith-filter-list">
                                                    <label class="faith-check-item {{ ($inStockCount ?? 0) === 0 ? 'is-disabled' : '' }}">
                                                        <input type="checkbox" class="faith-avail-check" name="availability" value="in_stock" @checked($selectedAvailability === 'in_stock')>
                                                        <span class="faith-check-label">@lang('In stock')</span>
                                                        <span class="faith-check-count">({{ $inStockCount ?? 0 }})</span>
                                                    </label>
                                                    <label class="faith-check-item {{ ($outOfStockCount ?? 0) === 0 ? 'is-disabled' : '' }}">
                                                        <input type="checkbox" class="faith-avail-check" name="availability" value="out_of_stock" @checked($selectedAvailability === 'out_of_stock')>
                                                        <span class="faith-check-label">@lang('Out of stock')</span>
                                                        <span class="faith-check-count">({{ $outOfStockCount ?? 0 }})</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </details>

                                    {{-- Card 2: Price (Dual-Range Slider + Pill Inputs) --}}
                                    <details class="faith-acc-card" open>
                                        <summary class="faith-acc-head">
                                            <span>@lang('Price')</span>
                                            <span class="faith-acc-icon" aria-hidden="true">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                            </span>
                                        </summary>
                                        <div class="faith-acc-expand">
                                            <div class="faith-acc-body">
                                                <div class="faith-price-range" data-min="{{ $minBound }}" data-max="{{ $maxBound }}">
                                                    <div class="faith-price-value" id="faithPriceLabel">
                                                        ₹{{ number_format($curMinVal, 0) }} &ndash; ₹{{ number_format($curMaxVal, 0) }}
                                                    </div>
                                                    <div class="faith-price-slider">
                                                        <div class="faith-price-fill" id="faithPriceFill"></div>
                                                        <input type="range" id="faithRangeMin" min="{{ $minBound }}" max="{{ $maxBound }}" value="{{ $curMinVal }}" aria-label="@lang('Minimum price')">
                                                        <input type="range" id="faithRangeMax" min="{{ $minBound }}" max="{{ $maxBound }}" value="{{ $curMaxVal }}" aria-label="@lang('Maximum price')">
                                                    </div>
                                                    <div class="faith-price-inputs">
                                                        <div class="faith-price-field">
                                                            <label for="faithMinInput">@lang('Min price')</label>
                                                            <div class="faith-price-control">
                                                                <input type="number" id="faithMinInput" name="min_price" min="{{ $minBound }}" max="{{ $maxBound }}" value="{{ $curMinVal }}">
                                                                <span>₹</span>
                                                            </div>
                                                        </div>
                                                        <div class="faith-price-field">
                                                            <label for="faithMaxInput">@lang('Max price')</label>
                                                            <div class="faith-price-control">
                                                                <input type="number" id="faithMaxInput" name="max_price" min="{{ $minBound }}" max="{{ $maxBound }}" value="{{ $curMaxVal }}">
                                                                <span>₹</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </details>

                                    {{-- Card 3: Brand (Product type style) --}}
                                    @if (isset($brands) && count($brands))
                                        <details class="faith-acc-card" {{ count($selectedBrands) ? 'open' : '' }}>
                                            <summary class="faith-acc-head">
                                                <span>@lang('Product type')</span>
                                                <span class="faith-acc-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                                </span>
                                            </summary>
                                            <div class="faith-acc-expand">
                                                <div class="faith-acc-body">
                                                    <div class="faith-filter-list">
                                                        @foreach ($brands as $bItem)
                                                            <label class="faith-check-item {{ $loop->index >= 8 ? 'faith-extra-brand d-none' : '' }}">
                                                                <input type="checkbox" class="faith-brand-check" name="brand[]" value="{{ $bItem->slug }}" data-name="{{ $bItem->name }}" @checked(in_array($bItem->slug, $selectedBrands))>
                                                                <span class="faith-check-label">{{ __($bItem->name) }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    @if (count($brands) > 8)
                                                        <button type="button" class="faith-see-more" data-target=".faith-extra-brand">
                                                            <span class="sm-more">+ @lang('Show more')</span>
                                                            <span class="sm-less d-none">&minus; @lang('Show less')</span>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </details>
                                    @endif

                                    {{-- Card 4: Category --}}
                                    @if (isset($categories) && count($categories))
                                        <details class="faith-acc-card" {{ isset($category) ? 'open' : '' }}>
                                            <summary class="faith-acc-head">
                                                <span>@lang('Category')</span>
                                                <span class="faith-acc-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                                </span>
                                            </summary>
                                            <div class="faith-acc-expand">
                                                <div class="faith-acc-body">
                                                    <div class="faith-filter-list">
                                                        @foreach ($categories as $cItem)
                                                            @php
                                                                $isCurCat = isset($category) && $category->id === $cItem->id;
                                                                $catCnt = $cItem->products_count ?? null;
                                                            @endphp
                                                            <a href="{{ route('product.by.category', $cItem->slug) }}"
                                                               class="faith-check-item faith-cat-link {{ $isCurCat ? 'is-current' : '' }} {{ $loop->index >= 8 ? 'faith-extra-cat d-none' : '' }}">
                                                                <span class="faith-cat-box {{ $isCurCat ? 'is-checked' : '' }}" aria-hidden="true"></span>
                                                                <span class="faith-check-label">{{ __($cItem->name) }}</span>
                                                                @if ($catCnt !== null)
                                                                    <span class="faith-check-count">({{ $catCnt }})</span>
                                                                @endif
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                    @if (count($categories) > 8)
                                                        <button type="button" class="faith-see-more" data-target=".faith-extra-cat">
                                                            <span class="sm-more">+ @lang('Show more')</span>
                                                            <span class="sm-less d-none">&minus; @lang('Show less')</span>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </details>
                                    @endif

                                    {{-- Card 5+: Color & Size / Dynamic Attributes --}}
                                    @if (isset($attributes) && count($attributes))
                                        @foreach ($attributes as $attribute)
                                            @php
                                                $isColor = in_array($attribute->type, [Status::ATTRIBUTE_TYPE_COLOR, 2, 3, 'color', 'image']);
                                                $hasSelectedInGroup = $attribute->values->pluck('id')->map(fn($id) => (string) $id)->intersect($selectedAttrValues)->isNotEmpty();
                                            @endphp
                                            <details class="faith-acc-card" {{ $hasSelectedInGroup ? 'open' : '' }}>
                                                <summary class="faith-acc-head">
                                                    <span>{{ __($attribute->name) }}</span>
                                                    <span class="faith-acc-icon" aria-hidden="true">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                                    </span>
                                                </summary>
                                                <div class="faith-acc-expand">
                                                    <div class="faith-acc-body">
                                                        @if ($isColor)
                                                            <div class="faith-swatch-list">
                                                                @foreach ($attribute->values as $av)
                                                                    <label class="faith-swatch-item" title="{{ __($av->name) }}">
                                                                        <input type="checkbox" class="faith-attr-check" name="attribute_values[]" value="{{ $av->id }}" data-name="{{ $av->name }}" data-group="{{ $attribute->name }}" @checked(in_array((string) $av->id, $selectedAttrValues))>
                                                                        <span class="faith-swatch-dot" style="background-color: #{{ ltrim($av->value, '#') }};"></span>
                                                                    </label>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <div class="faith-chip-list">
                                                                @foreach ($attribute->values as $av)
                                                                    <label class="faith-chip-item">
                                                                        <input type="checkbox" class="faith-attr-check" name="attribute_values[]" value="{{ $av->id }}" data-name="{{ $av->name }}" data-group="{{ $attribute->name }}" @checked(in_array((string) $av->id, $selectedAttrValues))>
                                                                        <span class="faith-chip">{{ __($av->name) }}</span>
                                                                    </label>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </details>
                                        @endforeach
                                    @endif
                                </form>
                            </div>

                            {{-- Mobile Drawer Sticky Footer --}}
                            <div class="faith-drawer-foot">
                                <button type="button" class="faith-drawer-apply" id="faithDrawerApply">
                                    @lang('Apply')
                                </button>
                            </div>
                        </div>
                    </aside>

                    {{-- Main Products Column --}}
                    <div class="faith-col-main">
                        {{-- Top Toolbar Card --}}
                        <div class="faith-col-toolbar">
                            {{-- Mobile Lime Filter Trigger --}}
                            <button type="button" class="faith-mobile-filter-btn" id="faithFilterOpenBtn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="10" y1="18" x2="14" y2="18"/></svg>
                                <span>@lang('Filter')</span>
                                <span class="faith-filter-badge" id="faithMobileFilterBadge" style="display: none;">0</span>
                            </button>

                            {{-- Desktop Results Count --}}
                            <p class="faith-col-count" id="faithToolbarCount">
                                @if ($totalItems > 0)
                                    @lang('Showing') <span id="tbFirst">{{ $firstItem }}</span>&ndash;<span id="tbLast">{{ $lastItem }}</span> @lang('of') <span id="tbTotal">{{ $totalItems }}</span> @lang('results')
                                @else
                                    @lang('Showing 0 results')
                                @endif
                            </p>

                            {{-- Grid / List Toggle --}}
                            <div class="faith-view-toggle" role="group" aria-label="@lang('View mode')">
                                <button type="button" class="faith-view-btn" data-view="grid" aria-pressed="true" aria-label="@lang('Grid view')">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                                </button>
                                <button type="button" class="faith-view-btn" data-view="list" aria-pressed="false" aria-label="@lang('List view')">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="5" rx="1.5"/><rect x="3" y="14" width="18" height="5" rx="1.5"/></svg>
                                </button>
                            </div>

                            {{-- Desktop Sort By Dropdown --}}
                            <div class="faith-col-sort">
                                <span class="faith-col-sort-label">@lang('Sort by:')</span>
                                <div class="faith-custom-select" data-sort-select>
                                    <button type="button" class="faith-cs-trigger" aria-expanded="false">
                                        <span class="faith-cs-label">{{ $sortLabels[$curSort] }}</span>
                                        <svg class="faith-cs-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                    </button>
                                    <ul class="faith-cs-menu" role="listbox">
                                        @foreach ($sortLabels as $sVal => $sLabel)
                                            <li class="faith-cs-option {{ $curSort === $sVal ? 'is-selected' : '' }}" data-value="{{ $sVal }}" role="option" aria-selected="{{ $curSort === $sVal ? 'true' : 'false' }}">
                                                {{ $sLabel }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Active Filter Facets --}}
                        <div class="faith-active-facets" id="faithActiveFacets" style="display: none;"></div>

                        {{-- Skeleton Shimmer Grid (AJAX loading state) --}}
                        <div class="faith-col-skeleton" id="faithColSkeleton" style="display: none;">
                            <div class="faith-col-grid">
                                @for ($i = 0; $i < 6; $i++)
                                    <div class="faith-skel-card">
                                        <div class="faith-skel-thumb"></div>
                                        <div class="faith-skel-line w-40"></div>
                                        <div class="faith-skel-line w-75"></div>
                                        <div class="faith-skel-line w-55"></div>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        {{-- Product Grid / List + Load More --}}
                        <div class="faith-col-results" id="faithColResults">
                            @include('Template::partials.products_filter')
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('script')
    <script>
        (function () {
            "use strict";

            const pageUrl = "{{ $request->fullUrl() }}";
            const minBound = {{ $minBound }};
            const maxBound = {{ $maxBound }};

            const form = document.getElementById('faithFilterForm');
            const sortInput = document.getElementById('faithSortInput');
            const drawer = document.getElementById('faithFiltersDrawer');
            const backdrop = document.getElementById('faithDrawerBackdrop');
            const openBtn = document.getElementById('faithFilterOpenBtn');
            const closeBtn = document.getElementById('faithDrawerClose');
            const applyBtn = document.getElementById('faithDrawerApply');
            const resultsEl = document.getElementById('faithColResults');
            const skelEl = document.getElementById('faithColSkeleton');
            const activeFacetsEl = document.getElementById('faithActiveFacets');
            const mobileBadge = document.getElementById('faithMobileFilterBadge');

            const rangeMin = document.getElementById('faithRangeMin');
            const rangeMax = document.getElementById('faithRangeMax');
            const inputMin = document.getElementById('faithMinInput');
            const inputMax = document.getElementById('faithMaxInput');
            const priceFill = document.getElementById('faithPriceFill');
            const priceLabel = document.getElementById('faithPriceLabel');

            let currentView = localStorage.getItem('faithColView') === 'list' ? 'list' : 'grid';
            let fetchAbort = null;

            function formatINR(n) {
                return '₹' + Number(n || 0).toLocaleString('en-IN');
            }

            /* 1. Smooth Accordion Expand / Collapse */
            document.querySelectorAll('.faith-acc-card').forEach(details => {
                const summary = details.querySelector('summary');
                const expand = details.querySelector('.faith-acc-expand');
                if (!summary || !expand) return;

                if (details.open) {
                    expand.style.height = 'auto';
                } else {
                    expand.style.height = '0px';
                }

                summary.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (details.open) {
                        const startH = expand.scrollHeight;
                        expand.style.height = startH + 'px';
                        requestAnimationFrame(() => {
                            expand.style.height = '0px';
                        });
                        expand.addEventListener('transitionend', function onEnd() {
                            details.removeAttribute('open');
                            expand.removeEventListener('transitionend', onEnd);
                        }, { once: true });
                    } else {
                        details.setAttribute('open', '');
                        const targetH = expand.scrollHeight;
                        expand.style.height = '0px';
                        requestAnimationFrame(() => {
                            expand.style.height = targetH + 'px';
                        });
                        expand.addEventListener('transitionend', function onEnd() {
                            expand.style.height = 'auto';
                            expand.removeEventListener('transitionend', onEnd);
                        }, { once: true });
                    }
                });
            });

            /* 2. Dual-Range Price Slider */
            function syncPriceUI() {
                if (!rangeMin || !rangeMax || !priceFill || !priceLabel) return;
                let vMin = parseInt(rangeMin.value, 10);
                let vMax = parseInt(rangeMax.value, 10);
                if (vMin > vMax) {
                    const tmp = vMin; vMin = vMax; vMax = tmp;
                }
                const pctMin = ((vMin - minBound) / (maxBound - minBound)) * 100;
                const pctMax = ((vMax - minBound) / (maxBound - minBound)) * 100;
                priceFill.style.left = pctMin + '%';
                priceFill.style.width = Math.max(0, pctMax - pctMin) + '%';
                priceLabel.textContent = formatINR(vMin) + ' – ' + formatINR(vMax);
                if (inputMin) inputMin.value = vMin;
                if (inputMax) inputMax.value = vMax;
            }
            syncPriceUI();

            if (rangeMin && rangeMax) {
                rangeMin.addEventListener('input', () => {
                    if (parseInt(rangeMin.value, 10) > parseInt(rangeMax.value, 10)) {
                        rangeMin.value = rangeMax.value;
                    }
                    syncPriceUI();
                });
                rangeMax.addEventListener('input', () => {
                    if (parseInt(rangeMax.value, 10) < parseInt(rangeMin.value, 10)) {
                        rangeMax.value = rangeMin.value;
                    }
                    syncPriceUI();
                });
                rangeMin.addEventListener('change', () => fetchProducts());
                rangeMax.addEventListener('change', () => fetchProducts());
            }
            if (inputMin && inputMax) {
                [inputMin, inputMax].forEach(inp => {
                    inp.addEventListener('change', () => {
                        let lo = Math.max(minBound, Math.min(maxBound, parseInt(inputMin.value, 10) || minBound));
                        let hi = Math.max(minBound, Math.min(maxBound, parseInt(inputMax.value, 10) || maxBound));
                        if (lo > hi) lo = hi;
                        rangeMin.value = lo;
                        rangeMax.value = hi;
                        syncPriceUI();
                        fetchProducts();
                    });
                });
            }

            /* 3. Grid / List View Toggle */
            function applyViewMode(mode) {
                currentView = mode === 'list' ? 'list' : 'grid';
                localStorage.setItem('faithColView', currentView);
                const grid = document.getElementById('faithProductGrid');
                if (grid) {
                    grid.classList.toggle('faith-col-grid--list', currentView === 'list');
                }
                document.querySelectorAll('.faith-view-btn').forEach(btn => {
                    btn.setAttribute('aria-pressed', btn.dataset.view === currentView ? 'true' : 'false');
                });
            }
            applyViewMode(currentView);

            document.querySelectorAll('.faith-view-btn').forEach(btn => {
                btn.addEventListener('click', () => applyViewMode(btn.dataset.view));
            });

            /* List view thumbnail click */
            document.addEventListener('click', (e) => {
                const thumb = e.target.closest('.faith-prow-thumb');
                if (!thumb) return;
                const row = thumb.closest('.faith-prow');
                const mainImg = row?.querySelector('.faith-prow-main-img');
                if (mainImg && thumb.dataset.src) {
                    mainImg.src = thumb.dataset.src;
                }
                row?.querySelectorAll('.faith-prow-thumb').forEach(t => {
                    t.classList.toggle('is-active', t === thumb);
                    t.setAttribute('aria-pressed', t === thumb ? 'true' : 'false');
                });
            });

            /* List view interactive variant selection (Color / Size / Fabric / etc.) */
            function updateListRowVariant(row, clickedBtn) {
                let variants = [];
                try {
                    variants = JSON.parse(row.dataset.variants || '[]');
                } catch (_) {
                    variants = [];
                }

                const getSelectedIds = () => Array.from(row.querySelectorAll('.faith-prow-opt.is-active'))
                    .map(btn => parseInt(btn.dataset.valueId, 10))
                    .filter(n => !isNaN(n))
                    .sort((a, b) => a - b);

                const findMatch = (ids) => {
                    return variants.find(v => {
                        const vIds = (v.attr_ids || []).slice().sort((a, b) => a - b);
                        return vIds.length === ids.length && vIds.every((id, idx) => id === ids[idx]);
                    }) || variants.find(v => {
                        const vIds = v.attr_ids || [];
                        return ids.every(id => vIds.includes(id));
                    });
                };

                let selectedIds = getSelectedIds();
                let matched = findMatch(selectedIds);

                // If clicked combination doesn't exist, auto-snap to first valid variant containing the clicked option
                if (!matched && clickedBtn) {
                    const clickedId = parseInt(clickedBtn.dataset.valueId, 10);
                    matched = variants.find(v => (v.attr_ids || []).includes(clickedId) && v.in_stock)
                        || variants.find(v => (v.attr_ids || []).includes(clickedId))
                        || null;
                    if (matched) {
                        const mIds = (matched.attr_ids || []).map(Number);
                        row.querySelectorAll('.faith-prow-attr-group').forEach(grp => {
                            let activeBtn = null;
                            grp.querySelectorAll('.faith-prow-opt').forEach(btn => {
                                const isAct = mIds.includes(parseInt(btn.dataset.valueId, 10));
                                btn.classList.toggle('is-active', isAct);
                                btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
                                if (isAct) activeBtn = btn;
                            });
                            const lbl = grp.querySelector('.faith-prow-attr-selected');
                            if (lbl && activeBtn) {
                                lbl.textContent = activeBtn.dataset.valueName || activeBtn.textContent.trim();
                            }
                        });
                        selectedIds = getSelectedIds();
                    }
                }

                // Fallback to first in-stock or first variant if product has variants
                if (!matched && variants.length > 0) {
                    matched = variants.find(v => v.in_stock) || variants[0];
                }

                const addBtn = row.querySelector('.faith-prow-add-btn');
                const addText = row.querySelector('.faith-prow-add-text');
                const priceWrap = row.querySelector('.faith-prow-price');
                const mainImg = row.querySelector('.faith-prow-main-img');

                if (matched) {
                    if (addBtn) {
                        addBtn.setAttribute('data-variant_id', String(matched.id));
                        addBtn.setAttribute('data-attributes', JSON.stringify(selectedIds));
                        if (window.jQuery) {
                            window.jQuery(addBtn).data('variant_id', matched.id).data('attributes', selectedIds);
                        }
                        addBtn.disabled = !matched.in_stock;
                    }
                    if (addText) {
                        addText.textContent = matched.in_stock ? 'Add to cart' : 'Out of stock';
                    }
                    if (priceWrap) {
                        priceWrap.innerHTML = matched.sale_html
                            ? '<span class="faith-prow-price-now">' + matched.sale_html + '</span><span class="faith-prow-price-compare">' + matched.regular_html + '</span>'
                            : '<span class="faith-prow-price-now">' + matched.regular_html + '</span>';
                    }
                    if (mainImg && matched.image) {
                        mainImg.src = matched.image;
                    }
                } else if (addBtn) {
                    addBtn.removeAttribute('data-variant_id');
                    addBtn.setAttribute('data-attributes', JSON.stringify(selectedIds));
                    if (window.jQuery) {
                        window.jQuery(addBtn).removeData('variant_id').data('attributes', selectedIds);
                    }
                    addBtn.disabled = variants.length > 0;
                    if (addText) addText.textContent = variants.length > 0 ? 'Unavailable' : 'Add to cart';
                }
            }

            document.addEventListener('click', (e) => {
                const opt = e.target.closest('.faith-prow-opt');
                if (!opt) return;

                const group = opt.closest('.faith-prow-attr-group');
                const row = opt.closest('.faith-prow');
                if (!group || !row) return;

                group.querySelectorAll('.faith-prow-opt').forEach(btn => {
                    const isAct = btn === opt;
                    btn.classList.toggle('is-active', isAct);
                    btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
                });

                const selectedLabel = group.querySelector('.faith-prow-attr-selected');
                if (selectedLabel) {
                    selectedLabel.textContent = opt.dataset.valueName || opt.textContent.trim();
                }

                updateListRowVariant(row, opt);
            });

            /* 4. Custom Sort Dropdowns (sync desktop + mobile drawer) */
            document.querySelectorAll('[data-sort-select]').forEach(wrap => {
                const trigger = wrap.querySelector('.faith-cs-trigger');
                trigger?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = !wrap.classList.contains('is-open');
                    document.querySelectorAll('[data-sort-select]').forEach(w => {
                        w.classList.remove('is-open');
                        w.querySelector('.faith-cs-trigger')?.setAttribute('aria-expanded', 'false');
                    });
                    if (willOpen) {
                        wrap.classList.add('is-open');
                        trigger.setAttribute('aria-expanded', 'true');
                    }
                });

                wrap.querySelectorAll('.faith-cs-option').forEach(opt => {
                    opt.addEventListener('click', () => {
                        const val = opt.dataset.value;
                        const label = opt.textContent.trim();
                        if (sortInput) sortInput.value = val;
                        document.querySelectorAll('[data-sort-select]').forEach(w => {
                            const lbl = w.querySelector('.faith-cs-label');
                            if (lbl) lbl.textContent = label;
                            w.querySelectorAll('.faith-cs-option').forEach(o => {
                                const sel = o.dataset.value === val;
                                o.classList.toggle('is-selected', sel);
                                o.setAttribute('aria-selected', sel ? 'true' : 'false');
                            });
                            w.classList.remove('is-open');
                            w.querySelector('.faith-cs-trigger')?.setAttribute('aria-expanded', 'false');
                        });
                        fetchProducts();
                    });
                });
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('[data-sort-select]')) {
                    document.querySelectorAll('[data-sort-select]').forEach(w => {
                        w.classList.remove('is-open');
                        w.querySelector('.faith-cs-trigger')?.setAttribute('aria-expanded', 'false');
                    });
                }
            });

            /* 5. Mobile Filter Drawer */
            function openDrawer() {
                drawer?.classList.add('is-open');
                backdrop?.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }
            function closeDrawer() {
                drawer?.classList.remove('is-open');
                backdrop?.classList.remove('is-open');
                document.body.style.overflow = '';
            }
            openBtn?.addEventListener('click', openDrawer);
            closeBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);
            applyBtn?.addEventListener('click', closeDrawer);

            /* 6. Show More / Less */
            document.querySelectorAll('.faith-see-more').forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.target;
                    const body = btn.closest('.faith-acc-body');
                    const extras = body?.querySelectorAll(target);
                    const expanded = btn.classList.toggle('is-expanded');
                    extras?.forEach(el => el.classList.toggle('d-none', !expanded));
                    btn.querySelector('.sm-more')?.classList.toggle('d-none', expanded);
                    btn.querySelector('.sm-less')?.classList.toggle('d-none', !expanded);
                });
            });

            /* 7. Mutually exclusive Availability checkboxes */
            document.querySelectorAll('.faith-avail-check').forEach(chk => {
                chk.addEventListener('change', () => {
                    if (chk.checked) {
                        document.querySelectorAll('.faith-avail-check').forEach(other => {
                            if (other !== chk) other.checked = false;
                        });
                    }
                    fetchProducts();
                });
            });

            document.querySelectorAll('.faith-brand-check, .faith-attr-check').forEach(chk => {
                chk.addEventListener('change', () => fetchProducts());
            });

            /* 8. Active Facets */
            function renderActiveFacets() {
                if (!activeFacetsEl) return;
                activeFacetsEl.innerHTML = '';
                let count = 0;

                const checkedAvail = document.querySelector('.faith-avail-check:checked');
                if (checkedAvail) {
                    count++;
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'faith-facet-pill';
                    chip.innerHTML = (checkedAvail.value === 'in_stock' ? 'In stock' : 'Out of stock') + ' &times;';
                    chip.addEventListener('click', () => { checkedAvail.checked = false; fetchProducts(); });
                    activeFacetsEl.appendChild(chip);
                }

                document.querySelectorAll('.faith-brand-check:checked').forEach(b => {
                    count++;
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'faith-facet-pill';
                    chip.textContent = (b.dataset.name || b.value) + ' ×';
                    chip.addEventListener('click', () => { b.checked = false; fetchProducts(); });
                    activeFacetsEl.appendChild(chip);
                });

                document.querySelectorAll('.faith-attr-check:checked').forEach(a => {
                    count++;
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'faith-facet-pill';
                    chip.textContent = (a.dataset.group ? a.dataset.group + ': ' : '') + (a.dataset.name || a.value) + ' ×';
                    chip.addEventListener('click', () => { a.checked = false; fetchProducts(); });
                    activeFacetsEl.appendChild(chip);
                });

                const lo = parseInt(inputMin?.value || minBound, 10);
                const hi = parseInt(inputMax?.value || maxBound, 10);
                if (lo > minBound || hi < maxBound) {
                    count++;
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'faith-facet-pill';
                    chip.textContent = formatINR(lo) + ' – ' + formatINR(hi) + ' ×';
                    chip.addEventListener('click', () => {
                        rangeMin.value = minBound;
                        rangeMax.value = maxBound;
                        syncPriceUI();
                        fetchProducts();
                    });
                    activeFacetsEl.appendChild(chip);
                }

                if (mobileBadge) {
                    mobileBadge.textContent = count;
                    mobileBadge.style.display = count > 0 ? 'inline-flex' : 'none';
                }

                if (count > 0) {
                    const clearAll = document.createElement('button');
                    clearAll.type = 'button';
                    clearAll.className = 'faith-facet-clear';
                    clearAll.textContent = 'Clear all';
                    clearAll.addEventListener('click', () => window.resetFaithFilters());
                    activeFacetsEl.appendChild(clearAll);
                    activeFacetsEl.style.display = 'flex';
                } else {
                    activeFacetsEl.style.display = 'none';
                }
            }

            window.resetFaithFilters = function () {
                document.querySelectorAll('.faith-avail-check, .faith-brand-check, .faith-attr-check').forEach(el => el.checked = false);
                if (rangeMin && rangeMax) {
                    rangeMin.value = minBound;
                    rangeMax.value = maxBound;
                    syncPriceUI();
                }
                fetchProducts();
            };

            function buildFilterUrl() {
                const url = new URL(pageUrl.split('?')[0]);
                const params = new URLSearchParams();

                const searchVal = form?.querySelector('input[name="search"]')?.value;
                if (searchVal) params.set('search', searchVal);

                const avail = document.querySelector('.faith-avail-check:checked')?.value;
                if (avail) params.set('availability', avail);

                const brands = Array.from(document.querySelectorAll('.faith-brand-check:checked')).map(b => b.value);
                if (brands.length) params.set('brand', brands.join(','));

                const attrs = Array.from(document.querySelectorAll('.faith-attr-check:checked')).map(a => a.value);
                if (attrs.length) params.set('attribute_values', attrs.join(','));

                const lo = parseInt(inputMin?.value || minBound, 10);
                const hi = parseInt(inputMax?.value || maxBound, 10);
                if (lo > minBound) params.set('min_price', lo);
                if (hi < maxBound) params.set('max_price', hi);

                if (sortInput?.value && sortInput.value !== 'featured') {
                    params.set('sort_by', sortInput.value);
                }

                url.search = params.toString();
                return url.toString();
            }

            function updateToolbarCount(first, last, total) {
                const tc = document.getElementById('faithToolbarCount');
                if (!tc) return;
                if (total > 0) {
                    tc.innerHTML = 'Showing <span id="tbFirst">' + first + '</span>–<span id="tbLast">' + last + '</span> of <span id="tbTotal">' + total + '</span> results';
                } else {
                    tc.textContent = 'Showing 0 results';
                }
            }

            function fetchProducts() {
                const url = buildFilterUrl();
                if (fetchAbort) fetchAbort.abort();
                fetchAbort = new AbortController();

                if (skelEl) skelEl.style.display = 'block';
                if (resultsEl) resultsEl.style.display = 'none';

                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    signal: fetchAbort.signal
                })
                .then(r => r.json())
                .then(data => {
                    if (resultsEl) resultsEl.innerHTML = data.html;
                    window.history.replaceState({}, '', url);
                    updateToolbarCount(data.first_item, data.last_item, data.total_products);
                    applyViewMode(currentView);
                    renderActiveFacets();
                    if (typeof lazyload === 'function') lazyload();
                })
                .catch(err => {
                    if (err.name !== 'AbortError') console.error('Filter error:', err);
                })
                .finally(() => {
                    if (skelEl) skelEl.style.display = 'none';
                    if (resultsEl) resultsEl.style.display = 'block';
                });
            }

            /* 9. Load More AJAX Append */
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('#faithLoadMoreBtn');
                if (!btn) return;
                const nextUrl = btn.dataset.nextUrl;
                if (!nextUrl) return;

                btn.disabled = true;
                const labelEl = btn.querySelector('.faith-lm-label');
                const origText = labelEl ? labelEl.textContent : 'Load more';
                if (labelEl) labelEl.textContent = 'Loading...';

                const reqUrl = new URL(nextUrl);
                reqUrl.searchParams.set('append', '1');

                fetch(reqUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    const grid = document.getElementById('faithProductGrid');
                    if (grid && data.items_html) {
                        const tmp = document.createElement('div');
                        tmp.innerHTML = data.items_html;
                        while (tmp.firstChild) {
                            grid.appendChild(tmp.firstChild);
                        }
                    }

                    const shownEl = document.getElementById('lmShownCount');
                    const totalEl = document.getElementById('lmTotalCount');
                    const barEl = document.getElementById('lmProgressBar');
                    if (shownEl) shownEl.textContent = data.last_item;
                    if (totalEl) totalEl.textContent = data.total_products;
                    if (barEl && data.total_products > 0) {
                        const ratio = Math.min(1, data.last_item / data.total_products);
                        barEl.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
                    }
                    updateToolbarCount(1, data.last_item, data.total_products);

                    if (data.has_more && data.next_page_url) {
                        btn.dataset.nextUrl = data.next_page_url;
                        btn.disabled = false;
                        if (labelEl) labelEl.textContent = origText;
                    } else {
                        btn.remove();
                    }

                    applyViewMode(currentView);
                    if (typeof lazyload === 'function') lazyload();
                })
                .catch(err => {
                    console.error('Load more error:', err);
                    btn.disabled = false;
                    if (labelEl) labelEl.textContent = origText;
                });
            });

            renderActiveFacets();
        })();
    </script>
@endpush
