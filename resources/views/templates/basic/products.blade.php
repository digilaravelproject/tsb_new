@extends('Template::layouts.master')

@section('content')
    @php
        $request = request();

        $currentRoute = Request::route();
        $currentRouteName = $currentRoute ? $currentRoute->getName() : '';

        if ($currentRouteName == 'product.by.category' || $currentRouteName == 'product.by.brand') {
            $routeParameters = $currentRoute->parameters();
            $firstParameter = reset($routeParameters);
            $baseURL = route($currentRouteName, $firstParameter);
        } else {
            $baseURL = route($currentRouteName ?: 'product.all');
        }
        $brand = $request->has('brand') ? explode(',', $request->brand) : [];
        $attributeValues = $request->has('attribute_values') ? explode(',', $request->attribute_values) : [];
        $rating = $request->rating ?? null;
    @endphp

    <div class="shopify-collection-page pb-4">

        {{-- 1. Full-Width Category Banner (Admin-Managed, Natural Cover, Zero Distortion) --}}
        @php
            $fileHelper = function($path) {
                if (!$path) return false;
                return file_exists($path) || file_exists(base_path('../' . $path)) || file_exists(public_path($path));
            };

            $fallbackBanner = asset('assets/images/category_banners/new-arrivals.jpg');

            // If user searched, check if keyword matches a category (e.g. panties, bra, shapewear)
            if (!isset($category) && request()->filled('search')) {
                $searchKey = trim(request()->search);
                $matchedCat = \App\Models\Category::where('slug', 'like', "%{$searchKey}%")
                    ->orWhere('name', 'like', "%{$searchKey}%")
                    ->first();
                if ($matchedCat) {
                    $category = $matchedCat;
                }
            }

            $activeBanner = null;

            if (isset($category) && $category->header_banner && $fileHelper(getFilePath('headerBanner') . '/' . $category->header_banner)) {
                $activeBanner = getImage(getFilePath('headerBanner') . '/' . $category->header_banner);
            } elseif (isset($category) && method_exists($category, 'allParents')) {
                foreach ($category->allParents() as $parent) {
                    if ($parent->header_banner && $fileHelper(getFilePath('headerBanner') . '/' . $parent->header_banner)) {
                        $activeBanner = getImage(getFilePath('headerBanner') . '/' . $parent->header_banner);
                        break;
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
            if (request()->has('search')) {
                $bannerHeading = __('Search: ') . '"' . request()->search . '"';
            }
        @endphp

        {{-- Luxury Breadcrumb Banner (Integrated Compact Header) --}}
        @if ($activeBanner)
            <div class="breadcrumb-banner-section">
                <div class="breadcrumb-banner-media">
                    <img src="{{ $activeBanner }}" 
                         alt="{{ $category->name ?? ($pageTitle ?? 'Collection Banner') }}"
                         class="breadcrumb-banner-img"
                         onerror="this.onerror=null;this.src='{{ $fallbackBanner }}';"
                         loading="eager">
                    <div class="breadcrumb-banner-overlay"></div>
                </div>

                <div class="breadcrumb-banner-content">
                    <div class="container text-center">
                        @if (!blank($breadcrumbs))
                            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2">
                                <ul class="breadcrumb-list justify-content-center">
                                    @foreach ($breadcrumbs as $key => $link)
                                        @if (!$loop->last)
                                            <li class="breadcrumb-item">
                                                <a href="{{ $link }}">{{ __($key) }}</a>
                                                <span class="sep">/</span>
                                            </li>
                                        @else
                                            <li class="breadcrumb-item active" aria-current="page">{{ __($key) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </nav>
                        @endif

                        <h1 class="breadcrumb-title type-h1">{{ __($bannerHeading) }}</h1>

                        <div class="breadcrumb-meta">
                            <span class="totalProductsCount">{{ $products->total() }}</span> @lang('curated pieces available')
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="container">

            {{-- Mobile-Only Filter & Sort Bar (Under 992px) --}}
            <div class="shopify-mobile-toolbar d-flex d-lg-none justify-content-between align-items-center mb-3">
                <button type="button" class="shopify-mobile-filter-btn filter-in">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor" class="me-1">
                        <path d="M1.5 2.5h13a.5.5 0 0 1 .37.838l-4.87 5.48v5.182a.5.5 0 0 1-.74.436l-3-1.714A.5.5 0 0 1 6 12.286V8.818L1.13 3.338A.5.5 0 0 1 1.5 2.5z"/>
                    </svg>
                    <span>@lang('Filter')</span>
                    <span class="shopify-filter-badge totalActiveFiltersCount" style="display: none;">0</span>
                </button>
                <div class="zest-mobile-count text-muted small">
                    <span class="totalProductsCount">{{ $products->total() }}</span> @lang('products')
                </div>
            </div>

            {{-- 5. Active Facet Chips Bar (Shopify Dawn Style) --}}
            <div class="shopify-active-facets" id="activeFacetsList" style="display: none;">
                {{-- Dynamic Chips Injected by JS --}}
            </div>

            {{-- 6. Main Content Layout (Desktop: Persistent Left Sidebar + 3-Column Products Grid) --}}
            <div class="shopify-layout zest-collection-layout">

                {{-- Mobile Drawer Backdrop Overlay --}}
                <div class="shopify-drawer-overlay close-sidebar"></div>

                {{-- Sidebar / Drawer --}}
                <aside class="shopify-sidebar category-sidebar zest-sidebar">
                    {{-- Mobile Drawer Header --}}
                    <div class="shopify-drawer-header d-lg-none">
                        <h4 class="shopify-drawer-title">
                            @lang('Filter Products')
                            <span class="badge bg-dark rounded-pill totalActiveFiltersCount ms-1" style="display: none;">0</span>
                        </h4>
                        <button type="button" class="shopify-drawer-close close-sidebar" aria-label="Close">
                            <i class="las la-times"></i>
                        </button>
                    </div>

                    <div class="shopify-drawer-content">
                        <form action="" method="get" id="filterForm" class="product-filter-form">

                            {{-- Accordion 1: PRODUCT TYPE (Categories) --}}
                            @if (isset($categories) && count($categories))
                                <div class="shopify-acc-item zest-acc-item">
                                    <button type="button" class="shopify-acc-header zest-acc-header">
                                        <span class="shopify-acc-title">@lang('PRODUCT TYPE')</span>
                                        <span class="shopify-acc-toggle zest-acc-toggle">—</span>
                                    </button>
                                    <div class="shopify-acc-body">
                                        <div class="shopify-filter-list shopify-cat-list zest-filter-list">
                                            @foreach ($categories as $index => $item)
                                                @php
                                                    $isCurrentCategory = (isset($category) && $category->id == $item->id) || (isset($slug) && $slug == $item->slug);
                                                    $prodCount = $item->all_products_count ?? $item->products_count ?? null;
                                                @endphp
                                                <div class="shopify-cat-row zest-cat-row {{ $loop->index >= 7 ? 'shopify-cat-extra d-none' : '' }} {{ $isCurrentCategory ? 'active' : '' }}">
                                                    <a href="{{ route('product.by.category', $item->slug) }}" class="shopify-cat-link zest-cat-link">
                                                        <span class="zest-checkbox-box {{ $isCurrentCategory ? 'checked' : '' }}"></span>
                                                        <span class="shopify-cat-name {{ $isCurrentCategory ? 'fw-bold' : '' }}">
                                                            {{ __($item->name) }}
                                                            @if ($prodCount !== null)
                                                                <span class="zest-cat-count">({{ $prodCount }})</span>
                                                            @endif
                                                        </span>
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                        @if (count($categories) > 7)
                                            <button type="button" class="shopify-see-more-toggle zest-see-more-btn" data-target=".shopify-cat-extra">
                                                <span class="see-more-label">+ @lang('SHOW MORE')</span>
                                                <span class="see-less-label d-none">- @lang('SHOW LESS')</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            {{-- Accordion 2: PRICE --}}
                            <div class="shopify-acc-item zest-acc-item" id="accPrice">
                                <button type="button" class="shopify-acc-header zest-acc-header">
                                    <span class="shopify-acc-title">
                                        @lang('PRICE')
                                        <span class="shopify-acc-active-count priceActiveIndicator" style="display: none;">1</span>
                                    </span>
                                    <span class="shopify-acc-toggle zest-acc-toggle">—</span>
                                </button>
                                <div class="shopify-acc-body">
                                    <div class="zest-slider-wrap mb-3">
                                        <div id="slider-range" class="zest-slider-range"></div>
                                    </div>
                                    <div class="zest-price-inputs d-flex align-items-center justify-content-between">
                                        <div class="zest-price-field">
                                            <span class="zest-currency">₹</span>
                                            <input type="number" 
                                                   name="min_price" 
                                                   id="minPriceInput" 
                                                   min="0" 
                                                   value="{{ getAmount($minPrice) }}" 
                                                   placeholder="0">
                                        </div>
                                        <span class="zest-price-to">@lang('To')</span>
                                        <div class="zest-price-field">
                                            <span class="zest-currency">₹</span>
                                            <input type="number" 
                                                   name="max_price" 
                                                   id="maxPriceInput" 
                                                   min="0" 
                                                   value="{{ getAmount($maxPrice) }}" 
                                                   placeholder="{{ getAmount($maxPrice) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Accordion: Brand Filter --}}
                            @if (isset($brands) && count($brands))
                                <div class="shopify-acc-item zest-acc-item" id="accBrand">
                                    <button type="button" class="shopify-acc-header zest-acc-header">
                                        <span class="shopify-acc-title">
                                            @lang('BRAND')
                                            <span class="shopify-acc-active-count brandActiveCount" style="display: none;">0</span>
                                        </span>
                                        <span class="shopify-acc-toggle zest-acc-toggle">—</span>
                                    </button>
                                    <div class="shopify-acc-body">
                                        <div class="shopify-filter-list shopify-brand-list">
                                            @foreach ($brands as $index => $item)
                                                <label class="shopify-checkbox-label shopify-brand-row {{ $loop->index >= 7 ? 'shopify-brand-extra d-none' : '' }}" for="brand-{{ $loop->iteration }}">
                                                    <span class="shopify-checkbox-inner">
                                                        <input type="checkbox" 
                                                               class="brand-item" 
                                                               value="{{ $item->slug }}" 
                                                               name="brand[]" 
                                                               id="brand-{{ $loop->iteration }}" 
                                                               data-name="{{ $item->name }}"
                                                               @checked(in_array($item->slug, $brand))>
                                                        <span class="zest-checkbox-box"></span>
                                                        <span class="zest-filter-label">{{ __($item->name) }}</span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @if (count($brands) > 7)
                                            <button type="button" class="shopify-see-more-toggle zest-see-more-btn" data-target=".shopify-brand-extra">
                                                <span class="see-more-label">+ @lang('SHOW MORE')</span>
                                                <span class="see-less-label d-none">- @lang('SHOW LESS')</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            {{-- Accordion: Dynamic Attributes (Colors & Sizes) --}}
                            @if (isset($attributes) && count($attributes))
                                @foreach ($attributes as $attribute)
                                    @if ($attribute->type == Status::ATTRIBUTE_TYPE_COLOR)
                                        {{-- COLOR Accordion --}}
                                        <div class="shopify-acc-item zest-acc-item acc-attribute" data-attr-id="{{ $attribute->id }}">
                                            <button type="button" class="shopify-acc-header zest-acc-header">
                                                <span class="shopify-acc-title">
                                                    @lang('COLOR')
                                                    <span class="shopify-acc-active-count attrActiveCount" style="display: none;">0</span>
                                                </span>
                                                <span class="shopify-acc-toggle zest-acc-toggle">—</span>
                                            </button>
                                            <div class="shopify-acc-body">
                                                <div class="zest-color-grid">
                                                    @foreach ($attribute->values as $index => $attributeValue)
                                                        <label class="zest-color-swatch-item {{ $loop->index >= 7 ? 'zest-color-extra d-none' : '' }}" 
                                                               for="attr-val-{{ $attributeValue->id }}" 
                                                               title="{{ __($attributeValue->name) }}">
                                                            <input class="attributes" 
                                                                   type="checkbox" 
                                                                   name="attribute_values[]" 
                                                                   data-type="{{ $attribute->type }}" 
                                                                   data-name="{{ $attributeValue->name }}"
                                                                   data-group="{{ $attribute->name }}"
                                                                   value="{{ $attributeValue->id }}" 
                                                                   id="attr-val-{{ $attributeValue->id }}" 
                                                                   @checked(in_array($attributeValue->id, $attributeValues))>
                                                            <span class="zest-color-dot" 
                                                                  style="background-color: #{{ $attributeValue->value }};"></span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @if ($attribute->values->count() > 7)
                                                    <button type="button" class="shopify-see-more-toggle zest-see-more-btn mt-2" data-target=".zest-color-extra">
                                                        <span class="see-more-label">+ @lang('SHOW MORE')</span>
                                                        <span class="see-less-label d-none">- @lang('SHOW LESS')</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        {{-- SIZE & Other Attributes Accordion --}}
                                        <div class="shopify-acc-item zest-acc-item acc-attribute" data-attr-id="{{ $attribute->id }}">
                                            <button type="button" class="shopify-acc-header zest-acc-header">
                                                <span class="shopify-acc-title">
                                                    {{ strtoupper(__($attribute->name)) }}
                                                    <span class="shopify-acc-active-count attrActiveCount" style="display: none;">0</span>
                                                </span>
                                                <span class="shopify-acc-toggle zest-acc-toggle">—</span>
                                            </button>
                                            <div class="shopify-acc-body">
                                                <div class="shopify-filter-list">
                                                    @foreach ($attribute->values as $index => $attributeValue)
                                                        <label class="shopify-checkbox-label {{ $loop->index >= 7 ? 'zest-attr-extra d-none' : '' }}" 
                                                               for="attr-val-{{ $attributeValue->id }}">
                                                            <span class="shopify-checkbox-inner">
                                                                <input class="attributes" 
                                                                       type="checkbox" 
                                                                       data-type="{{ $attribute->type }}" 
                                                                       data-name="{{ $attributeValue->name }}"
                                                                       data-group="{{ $attribute->name }}"
                                                                       name="attribute_values[]" 
                                                                       value="{{ $attributeValue->id }}" 
                                                                       id="attr-val-{{ $attributeValue->id }}" 
                                                                       @checked(in_array($attributeValue->id, $attributeValues))>
                                                                <span class="zest-checkbox-box"></span>
                                                                <span class="zest-filter-label">{{ __($attributeValue->name) }}</span>
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @if ($attribute->values->count() > 7)
                                                    <button type="button" class="shopify-see-more-toggle zest-see-more-btn" data-target=".zest-attr-extra">
                                                        <span class="see-more-label">+ @lang('SHOW MORE')</span>
                                                        <span class="see-less-label d-none">- @lang('SHOW LESS')</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif

                            {{-- Accordion: AVAILABILITY --}}
                            <div class="shopify-acc-item zest-acc-item" id="accAvailability">
                                <button type="button" class="shopify-acc-header zest-acc-header">
                                    <span class="shopify-acc-title">@lang('AVAILABILITY')</span>
                                    <span class="shopify-acc-toggle zest-acc-toggle">—</span>
                                </button>
                                <div class="shopify-acc-body">
                                    <div class="shopify-filter-list">
                                        <label class="shopify-checkbox-label">
                                            <span class="shopify-checkbox-inner">
                                                <input type="radio" class="availability-item" name="availability" value="" @checked(!request('availability'))>
                                                <span class="zest-checkbox-box"></span>
                                                <span class="zest-filter-label">@lang('All')</span>
                                            </span>
                                        </label>
                                        <label class="shopify-checkbox-label">
                                            <span class="shopify-checkbox-inner">
                                                <input type="radio" class="availability-item" name="availability" value="in_stock" @checked(request('availability') == 'in_stock')>
                                                <span class="zest-checkbox-box"></span>
                                                <span class="zest-filter-label">@lang('In stock')</span>
                                            </span>
                                        </label>
                                        <label class="shopify-checkbox-label">
                                            <span class="shopify-checkbox-inner">
                                                <input type="radio" class="availability-item" name="availability" value="out_of_stock" @checked(request('availability') == 'out_of_stock')>
                                                <span class="zest-checkbox-box"></span>
                                                <span class="zest-filter-label">@lang('Out of stock')</span>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    {{-- Mobile Drawer Sticky Footer --}}
                    <div class="shopify-drawer-footer">
                        <button type="button" class="shopify-drawer-clear-btn" onclick="window.resetShopifyFilters()">
                            @lang('Clear')
                        </button>
                        <button type="button" class="shopify-drawer-apply-btn close-sidebar">
                            @lang('View Results') (<span class="totalProducts">{{ $products->total() }}</span>)
                        </button>
                    </div>
                </aside>

                {{-- Products Grid Section --}}
                <div class="shopify-products-container w-100 position-relative">
                    {{-- Zest Top Action Bar: [X] products on left, Sort on right --}}
                    <div class="zest-products-toolbar d-flex align-items-center justify-content-between mb-4">
                        <div class="zest-products-count d-none d-lg-block">
                            <span class="totalProducts">{{ $products->total() }}</span> @lang('products')
                        </div>
                        <div class="zest-products-sort d-flex align-items-center">
                            @php
                                $sortLabels = [
                                    'alpha_asc' => 'Alphabetically, A-Z',
                                    'alpha_desc' => 'Alphabetically, Z-A',
                                    'price_lth' => 'Price, low to high',
                                    'price_htl' => 'Price, high to low',
                                    'latest' => 'Date, new to old',
                                    'oldest' => 'Date, old to new',
                                ];
                                $curSort = request('sort_by') ?? 'latest';
                            @endphp
                            <div class="zest-custom-dropdown position-relative" id="zestSortDropdown">
                                <input type="hidden" id="sortBySelect" value="{{ $curSort }}">
                                <button type="button" class="zest-dropdown-trigger" id="zestSortTrigger" aria-expanded="false">
                                    <span class="zest-dropdown-label">{{ __($sortLabels[$curSort] ?? 'Date, new to old') }}</span>
                                    <svg class="zest-dropdown-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>
                                <div class="zest-dropdown-menu" id="zestSortMenu">
                                    <div class="zest-dropdown-item {{ $curSort == 'alpha_asc' ? 'is-active' : '' }}" data-value="alpha_asc">
                                        <span>@lang('Alphabetically, A-Z')</span>
                                        <i class="las la-check zest-item-check"></i>
                                    </div>
                                    <div class="zest-dropdown-item {{ $curSort == 'alpha_desc' ? 'is-active' : '' }}" data-value="alpha_desc">
                                        <span>@lang('Alphabetically, Z-A')</span>
                                        <i class="las la-check zest-item-check"></i>
                                    </div>
                                    <div class="zest-dropdown-item {{ $curSort == 'price_lth' ? 'is-active' : '' }}" data-value="price_lth">
                                        <span>@lang('Price, low to high')</span>
                                        <i class="las la-check zest-item-check"></i>
                                    </div>
                                    <div class="zest-dropdown-item {{ $curSort == 'price_htl' ? 'is-active' : '' }}" data-value="price_htl">
                                        <span>@lang('Price, high to low')</span>
                                        <i class="las la-check zest-item-check"></i>
                                    </div>
                                    <div class="zest-dropdown-item {{ $curSort == 'latest' ? 'is-active' : '' }}" data-value="latest">
                                        <span>@lang('Date, new to old')</span>
                                        <i class="las la-check zest-item-check"></i>
                                    </div>
                                    <div class="zest-dropdown-item {{ $curSort == 'oldest' ? 'is-active' : '' }}" data-value="oldest">
                                        <span>@lang('Date, old to new')</span>
                                        <i class="las la-check zest-item-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Preloader / Loading overlay --}}
                    <div id="overlay">
                        <div class="cv-spinner">
                            <span class="spinner"></span>
                        </div>
                    </div>
                    <div class="overlay-2" id="overlay2"></div>

                    {{-- Skeleton Shimmer Placeholder Grid (Shows during AJAX loading) --}}
                    <div class="shopify-skeleton-container" id="shopifySkeletonContainer" style="display: none;">
                        <div class="row gx-1 gx-sm-2 gx-md-3 gy-3 gy-md-4">
                            @for ($i = 0; $i < 8; $i++)
                                <div class="col-6 grid-control col-md-4 col-lg-3">
                                    <div class="shopify-skeleton-card">
                                        <div class="shopify-skeleton-thumb"></div>
                                        <div class="shopify-skeleton-body">
                                            <div class="shopify-skeleton-line short"></div>
                                            <div class="shopify-skeleton-line title"></div>
                                            <div class="shopify-skeleton-line price"></div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    {{-- Dynamic Grid Content --}}
                    <div class="page-main-content">
                        @include('Template::partials.products_filter')
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Mobile Sticky Floating Filter & Sort Button (Appears on scroll down on mobile only) --}}
    <div class="shopify-mobile-floating-bar d-lg-none" id="mobileFloatingFilterBar">
        <button type="button" class="shopify-floating-filter-btn filter-in" aria-label="@lang('Open Filters')">
            <i class="las la-sliders-h"></i>
            <span>@lang('Filters')</span>
            <span class="shopify-filter-badge totalActiveFiltersCount" style="display: none;">0</span>
        </button>
    </div>
@endsection

@push('style-lib')
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/products-page.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/shopify-products.css') }}?v={{ time() }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/global/js/jquery-ui.min.js') }}"></script>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            var defaultMinPrice = {{ $minPrice ?? 0 }};
            var defaultMaxPrice = {{ $maxPrice ?? 100000 }};
            var currentMinPrice = {{ $request->min_price ?? $minPrice ?? 0 }};
            var currentMaxPrice = {{ $request->max_price ?? $maxPrice ?? 100000 }};

            // 1. Accordion Toggling (Zest style '-' and '+')
            $(document).on('click', '.shopify-acc-header', function(e) {
                e.preventDefault();
                var parentItem = $(this).closest('.shopify-acc-item');
                parentItem.toggleClass('collapsed');
                var toggle = parentItem.find('.shopify-acc-toggle');
                if (parentItem.hasClass('collapsed')) {
                    toggle.text('+');
                } else {
                    toggle.text('—');
                }
            });

            $(document).on('change', '#sortBySelect', function() {
                fetchProducts();
            });

            // Custom Luxury Dropdown Toggle
            $(document).on('click', '#zestSortTrigger', function(e) {
                e.stopPropagation();
                var isOpen = $('#zestSortDropdown').hasClass('is-open');
                $('#zestSortDropdown').toggleClass('is-open');
                $(this).attr('aria-expanded', !isOpen);
            });

            // Custom Luxury Dropdown Item Selection
            $(document).on('click', '.zest-dropdown-item', function(e) {
                e.stopPropagation();
                var val = $(this).data('value');
                var label = $(this).find('span').text();
                $('#zestSortDropdown .zest-dropdown-label').text(label);
                $('.zest-dropdown-item').removeClass('is-active');
                $(this).addClass('is-active');
                $('#zestSortDropdown').removeClass('is-open');
                $('#zestSortTrigger').attr('aria-expanded', 'false');
                $('#sortBySelect').val(val);
                fetchProducts();
            });

            // Close Custom Dropdown on Outside Click
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#zestSortDropdown').length) {
                    $('#zestSortDropdown').removeClass('is-open');
                    $('#zestSortTrigger').attr('aria-expanded', 'false');
                }
            });

            $(document).on('change', '.availability-item', function() {
                fetchProducts();
            });

            // 2. Mobile Drawer Open / Close
            $('.filter-in').on('click', function() {
                $('.shopify-sidebar').addClass('active');
                $('.shopify-drawer-overlay').addClass('active');
                $('body').css('overflow', 'hidden');
            });

            $('.close-sidebar, .shopify-drawer-overlay, .shopify-drawer-apply-btn').on('click', function() {
                $('.shopify-sidebar').removeClass('active');
                $('.shopify-drawer-overlay').removeClass('active');
                $('body').css('overflow', '');
            });

            // 2.1 See More / Show Less Toggle (Categories & Brands)
            $(document).on('click', '.shopify-see-more-toggle', function(e) {
                e.preventDefault();
                var target = $(this).data('target');
                var $container = $(this).closest('.shopify-acc-body');
                var $extraItems = $container.find(target);
                var isExpanded = $(this).hasClass('expanded');

                if (isExpanded) {
                    $extraItems.addClass('d-none');
                    $(this).removeClass('expanded');
                    $(this).find('.see-more-label').removeClass('d-none');
                    $(this).find('.see-less-label').addClass('d-none');
                } else {
                    $extraItems.removeClass('d-none');
                    $(this).addClass('expanded');
                    $(this).find('.see-more-label').addClass('d-none');
                    $(this).find('.see-less-label').removeClass('d-none');
                }
            });

            // 2.2 Mobile Sticky Floating Filter Bar on Scroll (Mobile only)
            $(window).on('scroll', function() {
                if ($(window).width() >= 992) {
                    $('#mobileFloatingFilterBar').removeClass('visible');
                    return;
                }
                var toolbar = $('.shopify-mobile-toolbar, .zest-products-toolbar').filter(':visible').first();
                if (toolbar.length) {
                    var triggerPoint = toolbar.offset().top + toolbar.outerHeight() - 50;
                    if ($(window).scrollTop() > triggerPoint) {
                        $('#mobileFloatingFilterBar').addClass('visible');
                    } else {
                        $('#mobileFloatingFilterBar').removeClass('visible');
                    }
                } else if ($(window).scrollTop() > 150) {
                    $('#mobileFloatingFilterBar').addClass('visible');
                } else {
                    $('#mobileFloatingFilterBar').removeClass('visible');
                }
            });

            // 3. Grid View Enforcer (Zest 4-cols Desktop, 2-cols Mobile)
            function applyGridView() {
                var $gridView = $("#grid-view");
                var $items = $("#grid-view .grid-control");
                $gridView.removeClass("grid-cols-1 grid-cols-2 grid-cols-3 grid-cols-4 grid-cols-5");
                $items.removeClass("col-6 col-md-6 col-lg-6 col-md-4 col-lg-4 col-xxl-3 col-lg-3 col-xl-2-4 col-lg-2-4 col-12 list-view-active");
                $items.addClass("col-6 col-md-4 col-lg-3");
                $items.find(".single_content").hide();
            }



            // Initial apply on page ready
            applyGridView();

            // 4. jQuery UI Price Slider
            $("#slider-range").slider({
                range: true,
                min: defaultMinPrice,
                max: defaultMaxPrice,
                values: [currentMinPrice, currentMaxPrice],
                slide: function(event, ui) {
                    $('#minPriceInput').val(ui.values[0]);
                    $('#maxPriceInput').val(ui.values[1]);
                },
                change: function(event, ui) {
                    if (event.originalEvent) {
                        fetchProducts();
                    }
                }
            });

            // Inputs change handler for price
            $('#minPriceInput, #maxPriceInput').on('change', function() {
                var minVal = parseInt($('#minPriceInput').val()) || defaultMinPrice;
                var maxVal = parseInt($('#maxPriceInput').val()) || defaultMaxPrice;
                
                if (minVal < defaultMinPrice) minVal = defaultMinPrice;
                if (maxVal > defaultMaxPrice) maxVal = defaultMaxPrice;
                if (minVal > maxVal) minVal = maxVal;

                $("#slider-range").slider("values", [minVal, maxVal]);
                fetchProducts();
            });

            // 5. Rating radio toggling
            $('.form-check-input.rating').on('click', function() {
                let isChecked = $(this).data('checked') || false;
                if (isChecked) {
                    $(this).prop('checked', false);
                    $(this).data('checked', false);
                } else {
                    $('.form-check-input.rating').data('checked', false);
                    $(this).prop('checked', true);
                    $(this).data('checked', true);
                }
                fetchProducts();
            });

            // 6. Checkbox changes (Brands, Attributes)
            $(document).on('change', '.brand-item, .attributes', function() {
                fetchProducts();
            });

            // 7. Sort and Per Page Change
            $('#sortBySelect, #perPageSelect').on('change', function() {
                fetchProducts();
            });

            // 7b. Luxury Custom Sort Dropdown Handler
            const $sortWrap = $('#sortDropdownWrapper');
            const $sortTrigger = $('#sortDropdownTrigger');
            const $sortMenu = $('#sortDropdownMenu');
            const $sortSelect = $('#sortBySelect');

            $sortTrigger.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $sortWrap.toggleClass('is-open');
                $sortTrigger.attr('aria-expanded', $sortWrap.hasClass('is-open'));
            });

            $sortMenu.on('click', '.shopify-dropdown-item', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const val = $(this).data('value');
                const label = $(this).find('.shopify-item-text').text();

                $sortWrap.find('.shopify-dropdown-label').text(label);
                $sortMenu.find('.shopify-dropdown-item').removeClass('is-selected').attr('aria-selected', 'false');
                $(this).addClass('is-selected').attr('aria-selected', 'true');
                $sortWrap.removeClass('is-open');
                $sortTrigger.attr('aria-expanded', 'false');

                $sortSelect.val(val).trigger('change');
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#sortDropdownWrapper').length) {
                    $sortWrap.removeClass('is-open');
                    $sortTrigger.attr('aria-expanded', 'false');
                }
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $sortWrap.hasClass('is-open')) {
                    $sortWrap.removeClass('is-open');
                    $sortTrigger.attr('aria-expanded', 'false');
                }
            });

            // 8. Pagination Clicks
            $(document).on('click', 'a.page-link', function(e) {
                e.preventDefault();
                fetchProducts(this.href);
            });

            // 9. Active Facets Pills Generator
            function renderActiveFacets() {
                var $container = $('#activeFacetsList');
                $container.empty();
                var activeCount = 0;

                // Brands
                var activeBrands = $('.brand-item:checked');
                $('.brandActiveCount').text(activeBrands.length).toggle(activeBrands.length > 0);
                activeBrands.each(function() {
                    activeCount++;
                    var name = $(this).data('name') || $(this).val();
                    var val = $(this).val();
                    $container.append(`
                        <span class="shopify-facet-pill remove-facet" data-target=".brand-item[value='${val}']">
                            <span>Brand: <strong>${name}</strong></span>
                            <i class="las la-times"></i>
                        </span>
                    `);
                });

                // Attributes (Colors & Sizes)
                var activeAttrs = $('.attributes:checked');
                $('.attrActiveCount').each(function() {
                    var count = $(this).closest('.acc-attribute').find('.attributes:checked').length;
                    $(this).text(count).toggle(count > 0);
                });
                activeAttrs.each(function() {
                    activeCount++;
                    var name = $(this).data('name') || $(this).val();
                    var group = $(this).data('group') || 'Option';
                    var val = $(this).val();
                    $container.append(`
                        <span class="shopify-facet-pill remove-facet" data-target=".attributes[value='${val}']">
                            <span>${group}: <strong>${name}</strong></span>
                            <i class="las la-times"></i>
                        </span>
                    `);
                });

                // Rating
                var activeRating = $('.rating:checked');
                $('.ratingActiveCount').text(activeRating.length).toggle(activeRating.length > 0);
                if (activeRating.length) {
                    activeCount++;
                    var rVal = activeRating.val();
                    $container.append(`
                        <span class="shopify-facet-pill remove-facet" data-target=".rating">
                            <span>Rating: <strong>${rVal}★ & above</strong></span>
                            <i class="las la-times"></i>
                        </span>
                    `);
                }

                // Price
                var curMin = parseInt($('#minPriceInput').val()) || defaultMinPrice;
                var curMax = parseInt($('#maxPriceInput').val()) || defaultMaxPrice;
                var isPriceFiltered = (curMin > defaultMinPrice || curMax < defaultMaxPrice);
                $('.priceActiveIndicator').toggle(isPriceFiltered);
                if (isPriceFiltered) {
                    activeCount++;
                    $container.append(`
                        <span class="shopify-facet-pill remove-price-facet">
                            <span>Price: <strong>₹${curMin} - ₹${curMax}</strong></span>
                            <i class="las la-times"></i>
                        </span>
                    `);
                }

                // Update Total Counter Badges
                $('.totalActiveFiltersCount').text(activeCount).toggle(activeCount > 0);

                if (activeCount > 0) {
                    $container.append(`
                        <button type="button" class="shopify-facet-clear-all" onclick="window.resetShopifyFilters()">
                            @lang('Clear all')
                        </button>
                    `);
                    $container.show();
                } else {
                    $container.hide();
                }
            }

            // Remove facet click handler
            $(document).on('click', '.remove-facet', function() {
                var targetSelector = $(this).data('target');
                if (targetSelector === '.rating') {
                    $('.rating').prop('checked', false).data('checked', false);
                } else {
                    $(targetSelector).prop('checked', false);
                }
                fetchProducts();
            });

            $(document).on('click', '.remove-price-facet', function() {
                $('#minPriceInput').val(defaultMinPrice);
                $('#maxPriceInput').val(defaultMaxPrice);
                $("#slider-range").slider("values", [defaultMinPrice, defaultMaxPrice]);
                fetchProducts();
            });

            // Global Reset Function
            window.resetShopifyFilters = function() {
                $('.brand-item, .attributes').prop('checked', false);
                $('.rating').prop('checked', false).data('checked', false);
                $('#minPriceInput').val(defaultMinPrice);
                $('#maxPriceInput').val(defaultMaxPrice);
                $("#slider-range").slider("values", [defaultMinPrice, defaultMaxPrice]);
                fetchProducts();
            };

            // 10. Form Data Query Builder
            function getFormDataAsQuery() {
                let formData = $('#filterForm').serializeArray();
                let queryParams = {};

                formData.forEach(function(field) {
                    if (field.name.endsWith('[]')) {
                        var fieldName = field.name.replace(/\[\]$/, '');
                        queryParams[fieldName] = queryParams[fieldName] || [];
                        queryParams[fieldName].push(field.value);
                    } else {
                        queryParams[field.name] = field.value;
                    }
                });

                for (const [key, value] of Object.entries(queryParams)) {
                    if (Array.isArray(value)) {
                        queryParams[key] = value.join(',');
                    }
                }

                // Exclude min_price / max_price if equal to default bounds
                var curMin = parseInt($('#minPriceInput').val());
                var curMax = parseInt($('#maxPriceInput').val());
                if (curMin === defaultMinPrice && curMax === defaultMaxPrice) {
                    delete queryParams['min_price'];
                    delete queryParams['max_price'];
                }

                return $.param(queryParams);
            }

            function decodeHtmlEntities(str) {
                let txt = document.createElement('textarea');
                txt.innerHTML = str;
                return txt.value;
            }

            // 11. Core AJAX Fetch Function
            function fetchProducts(url = `{{ $request->fullUrl() }}`) {
                // Show instant shimmer skeleton placeholders
                $('#shopifySkeletonContainer').show();
                $('.page-main-content').hide();
                $("#overlay, #overlay2").fadeIn(150);

                url = decodeHtmlEntities(url);
                let formData = getFormDataAsQuery();

                let urlObject = new URL(url);
                let params = new URLSearchParams(urlObject.search);

                if (formData) {
                    let newParams = new URLSearchParams(formData);
                    for (let [key, value] of newParams.entries()) {
                        params.set(key, decodeHtmlEntities(value));
                    }
                }

                if ($('#sortBySelect').val()) {
                    params.set('sort_by', decodeHtmlEntities($('#sortBySelect').val()));
                } else {
                    params.delete('sort_by');
                }

                if ($('#perPageSelect').val()) {
                    params.set('per_page', decodeHtmlEntities($('#perPageSelect').val()));
                }

                urlObject.search = params.toString();
                url = urlObject.toString();

                $.ajax({
                    url: url,
                    method: "get",
                    success: function(response) {
                        $('.totalProducts, .totalProductsCount').text(response.total_products);
                        $('.page-main-content').html(response.html);
                        window.history.pushState(null, null, url);

                        if (typeof lazyload === "function") {
                            lazyload();
                        }

                        applyGridView();
                        renderActiveFacets();
                        scrollToTop();
                    },
                    error: function(xhr) {
                        console.error("Failed to fetch products:", xhr);
                    }
                }).always(function() {
                    $('#shopifySkeletonContainer').hide();
                    $('.page-main-content').show();
                    setTimeout(function() {
                        $("#overlay, #overlay2").fadeOut(200);
                    }, 100);
                });
            }

            function scrollToTop() {
                var collectionTop = $('.shopify-collection-page').offset().top - 80;
                if ($(window).scrollTop() > collectionTop) {
                    $('html, body').animate({
                        scrollTop: collectionTop
                    }, 300);
                }
            }

            // Initial render of active facets
            renderActiveFacets();

        })(jQuery);
    </script>
@endpush
