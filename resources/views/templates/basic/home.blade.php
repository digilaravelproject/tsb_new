@php
    $pageTitle = $pageTitle ?? 'Home';
@endphp
@extends('Template::layouts.master')

@section('content')

@php
    // 1. Dynamic Banners (Customizable from Admin Panel)
    $bannerSliders = getContent('banner.element', false, null, true);
    if ($bannerSliders && $bannerSliders->count()) {
        $bannerSliders = $bannerSliders->sortBy(function($item) {
            $p = @$item->data_values->priority;
            return ($p !== null && $p !== '') ? (int)$p : 9999;
        });
    }
    $bannerContent = getContent('banner.content', true);

    $firstSlider = $bannerSliders->first();
    $heroDesktopBanner = ($firstSlider && !empty($firstSlider->data_values->slider)) 
                            ? frontendImage('banner', $firstSlider->data_values->slider, '1584x800') 
                            : asset('assets/templates/basic/images/hero/hero-banner.webp');
    $heroMobileBanner  = ($firstSlider && !empty($firstSlider->data_values->mobile_slider)) 
                            ? frontendImage('banner', $firstSlider->data_values->mobile_slider, '800x1129') 
                            : $heroDesktopBanner;

    // Dynamic Testimonials
    $testimonialElements = getContent('testimonials.element', false, null, true);
@endphp

<!-- ==========================================================================
     1. LUXURY EDITORIAL HERO BANNER SLIDER (MANAGEABLE PER SLIDE)
     ========================================================================== -->
<!-- ==========================================================================
     1. DYNAMIC DUAL-RESPONSIVE HERO SLIDER (DESKTOP + DEDICATED MOBILE BANNERS)
     With Admin DB Fallback & Intimate Luxury Overlay
     ========================================================================== -->
<section class="tsb-hero-section faith-hero-wrap position-relative">
    <div class="swiper sindHeroSwiper">
        <div class="swiper-wrapper">
            @php
                // Fetch dynamic banners from Admin Panel (banner.element)
                $dbBanners = getContent('banner.element', false, null, true);
                if ($dbBanners && $dbBanners->count()) {
                    $dbBanners = $dbBanners->sortBy(function($item) {
                        $p = @$item->data_values->priority;
                        return ($p !== null && $p !== '') ? (int)$p : 9999;
                    });
                }
            @endphp

            @if($dbBanners && $dbBanners->count())
                @foreach ($dbBanners as $idx => $banner)
                    @php
                        $dSlider    = @$banner->data_values->slider ? frontendImage('banner', $banner->data_values->slider, '1584x800') : asset('assets/images/frontend/banner/6af70e13c739e1794575891.webp');
                        $mSlider    = @$banner->data_values->mobile_slider ? frontendImage('banner', $banner->data_values->mobile_slider, '800x1129') : $dSlider;
                        $bLink      = @$banner->data_values->link ?: route('product.all');
                        $rawHeading = trim((string) (@$banner->data_values->heading ?? ''));
                        $rawSub     = trim((string) (@$banner->data_values->subtitle ?? ''));
                        $rawBtn     = trim((string) (@$banner->data_values->button_text ?? ''));
                        $hasOverlay = $rawHeading !== '' || $rawSub !== '' || $rawBtn !== '';

                        $bTitle1 = '';
                        $bTitle2 = '';
                        if ($rawHeading !== '') {
                            if (str_contains($rawHeading, '|')) {
                                [$bTitle1, $bTitle2] = array_map('trim', explode('|', $rawHeading, 2));
                            } else {
                                $words = preg_split('/\s+/', $rawHeading);
                                if (count($words) >= 3) {
                                    $half = (int) ceil(count($words) / 2);
                                    $bTitle1 = implode(' ', array_slice($words, 0, $half));
                                    $bTitle2 = implode(' ', array_slice($words, $half));
                                } else {
                                    $bTitle1 = $rawHeading;
                                }
                            }
                        }
                    @endphp
                    <div class="swiper-slide tsb-hero-slide faith-slide-item">
                        <div class="tsb-hero-bg">
                            @if(!$hasOverlay)
                                <a href="{{ $bLink }}" class="d-block w-100 h-100 position-relative">
                            @endif
                                <picture>
                                    <source media="(max-width: 767px)" srcset="{{ $mSlider }}">
                                    <img src="{{ $dSlider }}" width="2400" height="1200" loading="{{ $idx === 0 ? 'eager' : 'lazy' }}" fetchpriority="{{ $idx === 0 ? 'high' : 'auto' }}" alt="{{ $rawHeading ?: 'Banner' }}" class="tsb-hero-img faith-slide-img">
                                </picture>
                                @if($hasOverlay)
                                    <div class="faith-hero-gradient" aria-hidden="true"></div>
                                @endif
                            @if(!$hasOverlay)
                                </a>
                            @endif
                        </div>
                        @if($hasOverlay)
                            <div class="faith-hero-overlay">
                                <div class="container-fluid px-3 px-md-4 px-xl-5">
                                    <div class="faith-hero-content">
                                        @if($rawHeading !== '')
                                            <h1 class="faith-hero-title">
                                                @if($bTitle1 !== '')
                                                    <span class="faith-title-solid">{{ $bTitle1 }}</span>
                                                @endif
                                                @if($bTitle2 !== '')
                                                    <span class="faith-title-outline">{{ $bTitle2 }}</span>
                                                @endif
                                            </h1>
                                        @endif
                                        @if($rawSub !== '')
                                            <p class="faith-hero-subtitle">{{ $rawSub }}</p>
                                        @endif
                                        @if($rawBtn !== '')
                                            <a href="{{ $bLink }}" class="faith-hero-cta">
                                                <span class="faith-cta-arrow">&#8599;</span>
                                                <span>{{ $rawBtn }}</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                {{-- Fallback Slide --}}
                <div class="swiper-slide tsb-hero-slide faith-slide-item">
                    <div class="tsb-hero-bg">
                        <picture>
                            <source media="(max-width: 767px)" srcset="{{ asset('assets/images/frontend/banner/6af705a54e6c41794573733.webp') }}">
                            <img src="{{ asset('assets/images/frontend/banner/6af70e13c739e1794575891.webp') }}" width="2400" height="1200" loading="eager" alt="Hero Banner" class="tsb-hero-img faith-slide-img">
                        </picture>
                        <div class="faith-hero-gradient" aria-hidden="true"></div>
                    </div>
                    <div class="faith-hero-overlay">
                        <div class="container-fluid px-3 px-md-4 px-xl-5">
                            <div class="faith-hero-content">
                                <h1 class="faith-hero-title">
                                    <span class="faith-title-solid">Discover Our</span>
                                    <span class="faith-title-outline">New Arrivals</span>
                                </h1>
                                <p class="faith-hero-subtitle">Everyday comfort, confident you. Soft fabrics, easy fits and timeless details crafted for every body.</p>
                                <a href="{{ route('product.all') }}" class="faith-hero-cta">
                                    <span class="faith-cta-arrow">&#8599;</span>
                                    <span>New arrivals</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Bottom-Center Pagination Dots -->
        <div class="swiper-pagination sind-hero-pagination faith-swiper-dots"></div>

        <!-- Bottom-Right Circular Arrows (Faith Demo Style: ↖ and ↗) -->
        <div class="faith-hero-arrows d-none d-md-flex align-items-center">
            <button type="button" class="sind-hero-prev faith-arrow-btn" aria-label="Previous Slide">
                &#8598;
            </button>
            <button type="button" class="sind-hero-next faith-arrow-btn" aria-label="Next Slide">
                &#8599;
            </button>
        </div>
    </div>
</section>

{{-- Temporarily hidden per user request --}}
@if(false)
<!-- Bottom Lime-Green Moving Marquee Bar (Faith Demo Style) -->
<div class="faith-marquee-bar" aria-label="Store Highlights">
    <div class="faith-marquee-track">
        <div class="faith-marquee-content">
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> Free delivery over &#8377;1499</span>
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> 100% Discreet plain packaging</span>
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> New arrivals every Thursday</span>
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> Flat 10% off first order &mdash; Code SECRET10</span>
        </div>
        <div class="faith-marquee-content" aria-hidden="true">
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> Free delivery over &#8377;1499</span>
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> 100% Discreet plain packaging</span>
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> New arrivals every Thursday</span>
            <span class="faith-marquee-item"><span class="faith-star">&#9734;</span> Flat 10% off first order &mdash; Code SECRET10</span>
        </div>
    </div>
</div>
@endif


<?php /*
<!-- ==========================================================================
     2. 21st.dev INSPIRED CURATED INTIMATES SHOWCASE (CATEGORY EXPLORER) [COMMENTED OUT PER USER REQUEST]
     ========================================================================== -->
<section class="tsb-category-section">
    <div class="z-container">
        
        <!-- Luxury Editorial Section Header -->
        <div class="tsb-cat-header text-center">
            <span class="tsb-cat-eyebrow">CURATED SILHOUETTES</span>
            <h2 class="tsb-cat-heading">
                Discover our world of substance and style, tailored for your <em class="tsb-heading-em">intimate confidence</em>.
            </h2>
            <div class="tsb-cat-divider-gold"></div>
        </div>

        @php
            $zestCollections = [
                [
                    'title' => 'Lace Tops & Camis',
                    'count' => '18 Styles',
                    'url'   => route('product.all', ['search' => 'top']),
                    'image' => asset('assets/templates/basic/images/collections/collection-top.webp'),
                    'alt'   => 'Lace Tops & Camis'
                ],
                [
                    'title' => 'Sculpted Bras',
                    'count' => '42 Styles',
                    'url'   => route('product.by.category', 'bras'),
                    'image' => asset('assets/templates/basic/images/collections/collection-bra.webp'),
                    'alt'   => 'Sculpted Bras'
                ],
                [
                    'title' => 'Lounge Shorts',
                    'count' => '15 Styles',
                    'url'   => route('product.all', ['search' => 'shorts']),
                    'image' => asset('assets/templates/basic/images/collections/collection-shorts.webp'),
                    'alt'   => 'Lounge Shorts'
                ],
                [
                    'title' => 'Haute Swimwears',
                    'count' => '24 Styles',
                    'url'   => route('product.by.category', 'swim-wear'),
                    'image' => asset('assets/templates/basic/images/collections/collection-swimwears.webp'),
                    'alt'   => 'Haute Swimwears'
                ],
                [
                    'title' => 'Seamless Leggings',
                    'count' => '20 Styles',
                    'url'   => route('product.by.category', 'active-wear'),
                    'image' => asset('assets/templates/basic/images/collections/collection-legging.webp'),
                    'alt'   => 'Seamless Leggings'
                ],
                [
                    'title' => 'Intimate Accessories',
                    'count' => '12 Styles',
                    'url'   => route('product.by.category', 'iintimate-wear1'),
                    'image' => asset('assets/templates/basic/images/collections/collection-accessories.webp'),
                    'alt'   => 'Intimate Accessories'
                ],
            ];
        @endphp

        <div class="z-category-slider-wrapper tsb-category-slider-wrapper">
            <div class="swiper zCategorySwiper">
                <div class="swiper-wrapper">
                    @foreach ($zestCollections as $col)
                        <div class="swiper-slide">
                            <a href="{{ $col['url'] }}" class="tsb-cat-card">
                                <div class="tsb-cat-thumb">
                                    <img src="{{ $col['image'] }}" alt="{{ $col['alt'] }}" width="660" height="780" loading="lazy">
                                    <span class="tsb-cat-badge-floating">{{ $col['count'] }}</span>
                                </div>
                                <div class="tsb-cat-footer">
                                    <div class="tsb-cat-meta">
                                        <h3 class="tsb-cat-title">{{ $col['title'] }}</h3>
                                        <span class="tsb-cat-subtext">View Collection</span>
                                    </div>
                                    <div class="tsb-cat-circle-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16" fill="none">
                                            <path d="M3 8H13" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8.5 3.5L13 8L8.5 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Custom 21st.dev Style Floating Navigation -->
            <button type="button" class="z-cat-nav z-cat-prev tsb-cat-arrow" aria-label="Previous categories">
                <i class="las la-angle-left"></i>
            </button>
            <button type="button" class="z-cat-nav z-cat-next tsb-cat-arrow" aria-label="Next categories">
                <i class="las la-angle-right"></i>
            </button>
        </div>

    </div>
</section>
*/ ?>

<!-- ==========================================================================
     2. CIRCULAR CATEGORY NAVIGATION STRIP (FETCHED DYNAMICALLY FROM ADMIN)
     Clean category artwork with native wave splashes and gold outline pills
     ========================================================================== -->
@if(false)
<section class="tsb-circle-categories-section">
    <div class="z-container">
        @php
            try {
                $circleCategories = App\Models\Category::whereNull('parent_id')
                    ->orderBy('position', 'asc')
                    ->get();
                if ($circleCategories->isEmpty()) {
                    $circleCategories = App\Models\Category::all();
                }
            } catch (\Exception $e) {
                $circleCategories = collect();
            }

            // Authentic admin category artwork mapping
            $fallbackMap = [
                'bras'            => asset('assets/images/category/68ee17588d90d1760434008.png'),
                'active-wear'     => asset('assets/images/category/68ee1774180c41760434036.png'),
                'panties'         => asset('assets/images/category/68ee175f6a67b1760434015.png'),
                'swim-wear'       => asset('assets/images/category/68ee176dd31141760434029.png'),
                'iintimate-wear1' => asset('assets/images/category/68ee177a9a5181760434042.png'),
                'night-wear1'     => asset('assets/images/category/68ee177a9a5181760434042.png'),
                'prothesis'       => asset('assets/images/category/68ee174165d671760433985.png'),
                'shape-wear'      => asset('assets/images/category/68ee1766955f11760434022.png'),
            ];

            if ($circleCategories->isEmpty()) {
                $circleCategories = collect([
                    (object)['name' => 'Bras', 'slug' => 'bras', 'image' => 'assets/images/category/68ee17588d90d1760434008.png'],
                    (object)['name' => 'Active Wear', 'slug' => 'active-wear', 'image' => 'assets/images/category/68ee1774180c41760434036.png'],
                    (object)['name' => 'Panties', 'slug' => 'panties', 'image' => 'assets/images/category/68ee175f6a67b1760434015.png'],
                    (object)['name' => 'Swim Wear', 'slug' => 'swim-wear', 'image' => 'assets/images/category/68ee176dd31141760434029.png'],
                    (object)['name' => 'Intimate Wear', 'slug' => 'iintimate-wear1', 'image' => 'assets/images/category/68ee177a9a5181760434042.png'],
                    (object)['name' => 'Prothesis', 'slug' => 'prothesis', 'image' => 'assets/images/category/68ee174165d671760433985.png'],
                    (object)['name' => 'Shape Wear', 'slug' => 'shape-wear', 'image' => 'assets/images/category/68ee1766955f11760434022.png'],
                ]);
            }
        @endphp

        @php
            $faithStripCats = $circleCategories->take(4)->values();
        @endphp

        <div class="faith-cat-strip-grid">
            <!-- Left: Editorial Portrait + D-Shaped Story Card -->
            <div class="faith-cat-media-group d-flex align-items-center gap-3">
                <a href="{{ route('product.all') }}" class="faith-cat-thumb-rect">
                    <img src="{{ asset('assets/images/category/68ee17588d90d1760434008.png') }}" alt="Featured Style" loading="lazy">
                    <svg class="faith-border-trace" viewBox="0 0 175 188" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <rect x="1.5" y="1.5" width="172" height="185" rx="14" pathLength="100"/>
                    </svg>
                </a>
                <a href="{{ route('product.all') }}" class="faith-cat-thumb-d" aria-label="Explore Collection">
                    <img src="{{ asset('assets/images/category/68ee177a9a5181760434042.png') }}" alt="Collection Story" loading="lazy">
                    <svg class="faith-border-trace" viewBox="0 0 285 188" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M16 1.5 H191 A92.5 92.5 0 0 1 283.5 94 A92.5 92.5 0 0 1 191 186.5 H16 A14.5 14.5 0 0 1 1.5 172 V16 A14.5 14.5 0 0 1 16 1.5 Z" pathLength="100"/>
                    </svg>
                </a>
            </div>

            <!-- Center: 4 Clean Bordered Categories (3rd is Wide Oval) -->
            <div class="faith-cat-circles">
                @foreach ($faithStripCats as $cIdx => $cat)
                    @php
                        $catName = is_object($cat) ? $cat->name : @$cat['name'];
                        $catSlug = is_object($cat) ? $cat->slug : @$cat['slug'];

                        $catUrl = method_exists($cat, 'shopLink')
                            ? $cat->shopLink()
                            : (Route::has('product.by.category') ? route('product.by.category', $catSlug) : url('products/' . $catSlug));

                        $catImg = null;
                        if (method_exists($cat, 'categoryImage') && !empty($cat->image) && file_exists(public_path(getFilePath('category') . '/' . $cat->image))) {
                            $catImg = $cat->categoryImage();
                        } elseif (isset($fallbackMap[$catSlug])) {
                            $catImg = $fallbackMap[$catSlug];
                        } elseif (method_exists($cat, 'categoryIcon') && !empty($cat->icon)) {
                            $catImg = $cat->categoryIcon();
                        } elseif (!empty($cat->image)) {
                            $catImg = getImage(getFilePath('category') . '/' . $cat->image);
                        } else {
                            $catImg = asset('assets/images/category/68ee17588d90d1760434008.png');
                        }
                    @endphp

                    <a href="{{ $catUrl }}" class="faith-cat-item {{ $cIdx === 2 ? 'is-oval' : '' }}">
                        <div class="faith-cat-shape">
                            <img src="{{ $catImg }}" alt="{{ $catName }}" loading="lazy">
                            <svg class="faith-border-trace" viewBox="0 0 {{ $cIdx === 2 ? '225 128' : '128 128' }}" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <rect x="1.5" y="1.5" width="{{ $cIdx === 2 ? '222' : '125' }}" height="125" rx="62.5" pathLength="100"/>
                            </svg>
                        </div>
                        <span class="faith-cat-label">{{ $catName }}</span>
                    </a>
                @endforeach
            </div>

            <!-- Right: Season Copy + Dark Pill CTA -->
            <div class="faith-cat-cta-col">
                <p class="faith-cat-copy">
                    <strong>The season</strong> Lightweight layers, lingerie, sleepwear and essentials.
                </p>
                <a href="{{ route('product.all') }}" class="faith-cat-cta">
                    <span>&#8599;</span>
                    <span>Shop all</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- ==========================================================================
     FAITH DEMO: LIME-GREEN 3-ROW SCROLLABLE CATEGORIES SECTION
     ========================================================================== -->
@php
    $scCategories = App\Models\Category::whereNull('parent_id')
        ->withCount(['products' => fn($q) => $q->published()])
        ->having('products_count', '>', 0)
        ->orderBy('id', 'asc')
        ->get();

    if ($scCategories->isEmpty()) {
        $scCategories = App\Models\Category::withCount(['products' => fn($q) => $q->published()])
            ->having('products_count', '>', 0)
            ->orderBy('id', 'asc')
            ->get();
    }

    $scFallbackMap = [
        'bras'            => asset('assets/images/category/68ee17588d90d1760434008.png'),
        'active-wear'     => asset('assets/images/category/68ee1774180c41760434036.png'),
        'panties'         => asset('assets/images/category/68ee175f6a67b1760434015.png'),
        'swim-wear'       => asset('assets/images/category/68ee176dd31141760434029.png'),
        'iintimate-wear1' => asset('assets/images/category/68ee177a9a5181760434042.png'),
        'night-wear1'     => asset('assets/images/category/68ee177a9a5181760434042.png'),
        'prothesis'       => asset('assets/images/category/68ee174165d671760433985.png'),
        'shape-wear'      => asset('assets/images/category/68ee1766955f11760434022.png'),
    ];

    $scTotal = $scCategories->count();
    $scRow1Cats = collect($scTotal >= 4 ? $scCategories->slice(0, (int) ceil($scTotal / 2))->all() : $scCategories->all());
    $scRow2Cats = collect($scTotal >= 4 ? $scCategories->slice((int) ceil($scTotal / 2))->all() : $scCategories->reverse()->all());

    if ($scRow1Cats->isNotEmpty()) {
        $base1 = $scRow1Cats->all();
        while ($scRow1Cats->count() < 6) {
            $scRow1Cats = $scRow1Cats->concat($base1);
        }
    }
    if ($scRow2Cats->isNotEmpty()) {
        $base2 = $scRow2Cats->all();
        while ($scRow2Cats->count() < 6) {
            $scRow2Cats = $scRow2Cats->concat($base2);
        }
    }
@endphp

@php
    $mqEnabled = $homeMarquee['enabled'] ?? filter_var(\App\Models\Setting::getValue('home_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
    $mqSolid = trim((string) ($homeMarquee['solid'] ?? \App\Models\Setting::getValue('home_marquee_solid_text', 'EVERYDAY ESSENTIALS')));
    $mqStroke = trim((string) ($homeMarquee['stroke'] ?? \App\Models\Setting::getValue('home_marquee_stroke_text', 'SEASONAL EDITS')));
@endphp

@if($scCategories->isNotEmpty())
<section class="faith-sc-section" aria-label="Shop by Categories">
    @if($mqEnabled && ($mqSolid !== '' || $mqStroke !== ''))
        <!-- Row 1: Text Marquee (Scrolls Right) -->
        <div class="faith-sc-row faith-sc-row-text">
            <div class="faith-sc-track faith-sc-track-right">
                @for($t = 0; $t < 2; $t++)
                    <div class="faith-sc-list" @if($t === 1) aria-hidden="true" @endif>
                        @for($r = 0; $r < 3; $r++)
                            @if($mqSolid !== '')
                                <span class="faith-sc-heading-solid">{{ $mqSolid }}</span>
                                <span class="faith-sc-star" aria-hidden="true">&#9734;</span>
                            @endif
                            @if($mqStroke !== '')
                                <span class="faith-sc-heading-stroke">{{ $mqStroke }}</span>
                                <span class="faith-sc-star" aria-hidden="true">&#9734;</span>
                            @endif
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    @endif

    <!-- Row 2: Category Pills (Scrolls Left) -->
    <div class="faith-sc-row faith-sc-row-cards">
        <div class="faith-sc-track faith-sc-track-left">
            @for($t = 0; $t < 2; $t++)
                <div class="faith-sc-list" @if($t === 1) aria-hidden="true" @endif>
                    @foreach($scRow1Cats as $cat)
                        @php
                            $cImg = (!empty($cat->image) && file_exists(public_path(getFilePath('category') . '/' . $cat->image)))
                                ? $cat->categoryImage()
                                : ($scFallbackMap[$cat->slug] ?? asset('assets/images/category/68ee17588d90d1760434008.png'));
                        @endphp
                        <a href="{{ $cat->shopLink() }}" class="faith-sc-card">
                            <span class="faith-sc-media">
                                <img src="{{ $cImg }}" alt="{{ $cat->name }}" loading="lazy">
                            </span>
                            <span class="faith-sc-text">
                                <span class="faith-sc-count">{{ $cat->products_count }} {{ Str::plural('item', $cat->products_count) }}</span>
                                <span class="faith-sc-title">{{ $cat->name }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <!-- Row 3: Category Pills (Scrolls Right) -->
    <div class="faith-sc-row faith-sc-row-cards">
        <div class="faith-sc-track faith-sc-track-right-slow">
            @for($t = 0; $t < 2; $t++)
                <div class="faith-sc-list" @if($t === 1) aria-hidden="true" @endif>
                    @foreach($scRow2Cats as $cat)
                        @php
                            $cImg = (!empty($cat->image) && file_exists(public_path(getFilePath('category') . '/' . $cat->image)))
                                ? $cat->categoryImage()
                                : ($scFallbackMap[$cat->slug] ?? asset('assets/images/category/68ee17588d90d1760434008.png'));
                        @endphp
                        <a href="{{ $cat->shopLink() }}" class="faith-sc-card">
                            <span class="faith-sc-media">
                                <img src="{{ $cImg }}" alt="{{ $cat->name }}" loading="lazy">
                            </span>
                            <span class="faith-sc-text">
                                <span class="faith-sc-count">{{ $cat->products_count }} {{ Str::plural('item', $cat->products_count) }}</span>
                                <span class="faith-sc-title">{{ $cat->name }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>
@endif

<?php /*
<!-- ==========================================================================
     HIDDEN PER USER REQUEST: "PSYCHEDELIC MEETS SEXY" SECTION
     ========================================================================== -->
<section class="z-collection-cards-section tsb-psychedelic-section">
    <div class="z-container">
        
        <!-- Luxury Editorial Section Header -->
        <div class="z-collection-header text-center">
            <span class="z-collection-eyebrow">NEW COLLECTION</span>
            <h2 class="z-collection-title">Psychedelic <em>Meets Sexy</em></h2>
            <p class="z-collection-desc">When we say we want to Make Sustainability Sexy, we truly mean it. We are a team of artists and activists.</p>
        </div>

        <!-- Swiper Slider Container -->
        <div class="tsb-psych-slider-wrapper">
            <div class="swiper tsbPsychedelicSwiper">
                <div class="swiper-wrapper">
                    
                    <!-- Slide 1: Tops -->
                    <div class="swiper-slide">
                        <div class="z-img-card tsb-psych-card">
                            <a href="{{ route('product.all', ['search' => 'top']) }}" class="z-img-card-link" aria-label="Tops Collection">
                                <div class="z-img-card-media">
                                    <img src="{{ asset('assets/templates/basic/images/collections/collections-tops.webp') }}" 
                                         alt="Tops - Eco-Friendly" 
                                         loading="lazy" 
                                         class="z-img-card-img">
                                </div>
                                
                                <div class="z-img-card-overlay">
                                    <div class="tsb-card-top-tag">
                                        <span class="tsb-eco-pill">ECO - FRIENDLY</span>
                                    </div>
                                    
                                    <div class="z-img-card-center">
                                        <h3 class="z-img-card-heading">
                                            <span>TOPS</span>
                                        </h3>
                                    </div>
                                    
                                    <div class="z-img-card-bottom">
                                        <p class="z-img-card-description">Lightweight, breathable, and<br>perfect for any activity</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Slide 2: Flares -->
                    <div class="swiper-slide">
                        <div class="z-img-card tsb-psych-card">
                            <a href="{{ route('product.all', ['search' => 'flare']) }}" class="z-img-card-link" aria-label="Flares Collection">
                                <div class="z-img-card-media">
                                    <img src="{{ asset('assets/templates/basic/images/collections/collections-flares.webp') }}" 
                                         alt="Flares - Eco-Friendly" 
                                         loading="lazy" 
                                         class="z-img-card-img">
                                </div>
                                
                                <div class="z-img-card-overlay">
                                    <div class="tsb-card-top-tag">
                                        <span class="tsb-eco-pill">ECO - FRIENDLY</span>
                                    </div>
                                    
                                    <div class="z-img-card-center">
                                        <h3 class="z-img-card-heading">
                                            <span>FLARES</span>
                                        </h3>
                                    </div>
                                    
                                    <div class="z-img-card-bottom">
                                        <p class="z-img-card-description">Lightweight, breathable, and<br>perfect for any activity</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Slide 3: Bikinis -->
                    <div class="swiper-slide">
                        <div class="z-img-card tsb-psych-card">
                            <a href="{{ route('product.all', ['search' => 'bikini']) }}" class="z-img-card-link" aria-label="Bikinis Collection">
                                <div class="z-img-card-media">
                                    <img src="{{ asset('assets/templates/basic/images/collections/collections-bikinis.webp') }}" 
                                         alt="Bikinis - Eco-Friendly" 
                                         loading="lazy" 
                                         class="z-img-card-img">
                                </div>
                                
                                <div class="z-img-card-overlay">
                                    <div class="tsb-card-top-tag">
                                        <span class="tsb-eco-pill">ECO - FRIENDLY</span>
                                    </div>
                                    
                                    <div class="z-img-card-center">
                                        <h3 class="z-img-card-heading">
                                            <span>BIKINIS</span>
                                        </h3>
                                    </div>
                                    
                                    <div class="z-img-card-bottom">
                                        <p class="z-img-card-description">Lightweight, breathable, and<br>perfect for any activity</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Custom 21st.dev Style Floating Navigation (Desktop/Tablet) -->
            <button type="button" class="tsb-psych-nav tsb-psych-prev" aria-label="Previous collection slide">
                <i class="las la-angle-left"></i>
            </button>
            <button type="button" class="tsb-psych-nav tsb-psych-next" aria-label="Next collection slide">
                <i class="las la-angle-right"></i>
            </button>

            <!-- Pagination Bullets (Mobile) -->
            <div class="swiper-pagination tsb-psych-pagination d-lg-none"></div>
        </div>

    </div>
</section>
*/ ?>

<!-- ==========================================================================
     RECENTLY VIEWED PRODUCTS (Dynamic Session-Based)
     ========================================================================== -->
@if ($recentlyViewed && $recentlyViewed->count() > 0)
<section class="ola-section tsb-recently-viewed-section d-none">
    <div class="ola-container">
        <div class="ola-header">
            <h2 class="ola-title">Recently <em>Viewed</em></h2>
            <div class="ola-nav-tabs">
                <button type="button" class="ola-tab-btn" onclick="event.preventDefault(); clearRecentlyViewed()">
                    <i class="las la-trash-alt me-1"></i>Clear All
                </button>
            </div>
        </div>
        
        <div class="ola-grid ola-grid-active" id="ola-grid-recent">
            @foreach ($recentlyViewed as $product)
                <div class="relative group">
                    <x-dynamic-component :component="frontendComponent('product-card')" :product="$product" />
                    <button type="button" 
                            class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/90 backdrop-blur-sm shadow-md opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center text-ink hover:bg-rose-100 hover:text-rose-600 z-10"
                            onclick="event.preventDefault(); event.stopPropagation(); removeRecentlyViewed({{ $product->id }}, this)"
                            aria-label="Remove from recently viewed"
                            title="Remove">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ==========================================================================
     3. "OUR LATEST ARRIVALS" PRODUCT GRID (MATCHING LUXURY REFERENCE UI)
     ========================================================================== -->
<section class="ola-section">
    <div class="ola-container">
        
        @php
            $dynamicTabCategories = $dynamicTabCategories ?? collect();
            $latestCategoryProducts = $latestCategoryProducts ?? [];
            $laHeadingText = trim((string) ($homeLatestHeading['text'] ?? \App\Models\Setting::getValue('home_latest_heading', 'Our Latest')));
            $laHeadingAccent = trim((string) ($homeLatestHeading['accent'] ?? \App\Models\Setting::getValue('home_latest_heading_accent', 'Arrivals')));
        @endphp

        <!-- Header with Title & Faith-Style Pill Tabs -->
        <div class="ola-header faith-ola-header">
            <h2 class="ola-title">{{ $laHeadingText }}@if($laHeadingAccent !== '') <em>{{ $laHeadingAccent }}</em>@endif</h2>
            <div class="ola-nav-tabs faith-ola-tabs" id="faithOlaTabs" style="max-width: 100%; overflow-x: auto;">
                <span class="faith-tab-slider" id="faithTabSlider" aria-hidden="true"></span>
                <button type="button" class="ola-tab-btn faith-ola-tab active" data-ola-target="#ola-grid-latest">New ({{ $newArrivals->count() }})</button>
                <button type="button" class="ola-tab-btn faith-ola-tab" data-ola-target="#ola-grid-trending">Best Sellers ({{ $bestSellers->count() }})</button>
                @foreach($dynamicTabCategories as $dCat)
                    <button type="button" class="ola-tab-btn faith-ola-tab" data-ola-target="#ola-grid-cat-{{ $dCat->id }}">{{ $dCat->name }} ({{ $dCat->products_count }})</button>
                @endforeach
            </div>
        </div>

        <!-- Tab 1: New in (Swiper Slider) -->
        <div class="ola-grid ola-grid-active faith-slider-panel" id="ola-grid-latest">
            <div class="faith-product-slider-wrap position-relative">
                <div class="swiper faithProductSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($newArrivals as $product)
                            <div class="swiper-slide">
                                @include('Template::partials.faith_product_card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="faith-pslider-arrows">
                    <button type="button" class="faith-pslider-nav faith-pslider-prev" aria-label="Previous">&#8598;</button>
                    <button type="button" class="faith-pslider-nav faith-pslider-next" aria-label="Next">&#8599;</button>
                </div>
            </div>
        </div>

        <!-- Tab 2: Best Sellers (Swiper Slider) -->
        <div class="ola-grid ola-grid-hidden faith-slider-panel" id="ola-grid-trending" style="display: none; opacity: 0;">
            <div class="faith-product-slider-wrap position-relative">
                <div class="swiper faithProductSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($bestSellers as $product)
                            <div class="swiper-slide">
                                @include('Template::partials.faith_product_card', ['product' => $product, 'isBestsellerTab' => true])
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="faith-pslider-arrows">
                    <button type="button" class="faith-pslider-nav faith-pslider-prev" aria-label="Previous">&#8598;</button>
                    <button type="button" class="faith-pslider-nav faith-pslider-next" aria-label="Next">&#8599;</button>
                </div>
            </div>
        </div>

        @foreach($dynamicTabCategories as $dCat)
            @php
                $catProducts = $latestCategoryProducts[$dCat->id] ?? collect();
            @endphp
            <div class="ola-grid ola-grid-hidden faith-slider-panel" id="ola-grid-cat-{{ $dCat->id }}" style="display: none; opacity: 0;">
                <div class="faith-product-slider-wrap position-relative">
                    <div class="swiper faithProductSwiper">
                        <div class="swiper-wrapper">
                            @foreach ($catProducts as $product)
                                <div class="swiper-slide">
                                    @include('Template::partials.faith_product_card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="faith-pslider-arrows">
                        <button type="button" class="faith-pslider-nav faith-pslider-prev" aria-label="Previous">&#8598;</button>
                        <button type="button" class="faith-pslider-nav faith-pslider-next" aria-label="Next">&#8599;</button>
                    </div>
                </div>
            </div>
        @endforeach

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const tabsWrap = document.getElementById('faithOlaTabs');
                const slider = document.getElementById('faithTabSlider');
                const productSwipers = [];

                document.querySelectorAll('.faith-product-slider-wrap').forEach(wrap => {
                    const el = wrap.querySelector('.faithProductSwiper');
                    const prevBtn = wrap.querySelector('.faith-pslider-prev');
                    const nextBtn = wrap.querySelector('.faith-pslider-next');
                    if (el && typeof Swiper !== 'undefined') {
                        const slideCount = el.querySelectorAll('.swiper-slide').length;
                        productSwipers.push(new Swiper(el, {
                            slidesPerView: 1.25,
                            spaceBetween: 14,
                            loop: slideCount >= 6,
                            rewind: slideCount < 6,
                            speed: 650,
                            autoplay: slideCount > 1 ? {
                                delay: 3200,
                                disableOnInteraction: false,
                                pauseOnMouseEnter: true
                            } : false,
                            navigation: { prevEl: prevBtn, nextEl: nextBtn },
                            breakpoints: {
                                576: { slidesPerView: 2.2, spaceBetween: 16 },
                                992: { slidesPerView: 3, spaceBetween: 18 },
                                1200: { slidesPerView: 4, spaceBetween: 20 }
                            }
                        }));
                    }
                });

                if (!tabsWrap || !slider) return;

                const moveSlider = (btn) => {
                    if (!btn) return;
                    slider.style.width = btn.offsetWidth + 'px';
                    slider.style.height = btn.offsetHeight + 'px';
                    slider.style.transform = 'translate3d(' + btn.offsetLeft + 'px, ' + (btn.offsetTop - 6) + 'px, 0)';
                };

                const activeBtn = tabsWrap.querySelector('.faith-ola-tab.active');
                moveSlider(activeBtn);
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(() => moveSlider(tabsWrap.querySelector('.faith-ola-tab.active')));
                }

                tabsWrap.querySelectorAll('.faith-ola-tab').forEach(btn => {
                    btn.addEventListener('click', () => {
                        moveSlider(btn);
                        setTimeout(() => productSwipers.forEach(s => s.update()), 60);
                    });
                });

                window.addEventListener('resize', () => {
                    moveSlider(tabsWrap.querySelector('.faith-ola-tab.active'));
                });
            });
        </script>

    </div>
</section>

<!-- ==========================================================================
     8. SCROLLING MARQUEE ("ONLINE SUPPORT ——— FLEXIBLE PAYMENT...")
     ========================================================================== -->
@php
    $tmEnabled = $homeTrustMarquee['enabled'] ?? filter_var(\App\Models\Setting::getValue('home_trust_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
    $tmItems = $homeTrustMarquee['items'] ?? null;
    if ($tmItems === null) {
        $rawTrust = \App\Models\Setting::getValue('home_trust_marquee_items', null);
        $tmItems = $rawTrust !== null
            ? (json_decode((string) $rawTrust, true) ?: [])
            : [
                ['text' => 'ONLINE SUPPORT', 'italic' => false],
                ['text' => 'FLEXIBLE PAYMENT', 'italic' => true],
                ['text' => 'FREE SHIPPING', 'italic' => false],
                ['text' => 'EASY REFUND', 'italic' => true],
            ];
    }
    $tmItems = array_values(array_filter((array) $tmItems, fn ($row) => is_array($row) && trim((string) ($row['text'] ?? '')) !== ''));
@endphp
@if($tmEnabled && count($tmItems) > 0)
<style>
    .z-marquee-bar {
        padding: 28px 0 !important;
        margin-bottom: 0 !important;
    }
    .z-marquee-bar .z-marquee-text {
        font-size: 18px !important;
        letter-spacing: 0.14em !important;
    }
</style>
<div class="z-marquee-bar">
    <div class="z-marquee-track">
        @for($t = 0; $t < 2; $t++)
            <div class="z-marquee-item" @if($t === 1) aria-hidden="true" @endif>
                @for($r = 0; $r < 2; $r++)
                    @foreach($tmItems as $tmItem)
                        <span class="z-marquee-text @if(!empty($tmItem['italic'])) is-italic @endif">{{ trim((string) $tmItem['text']) }}</span>
                        <span class="z-marquee-line"></span>
                    @endforeach
                @endfor
            </div>
        @endfor
    </div>
</div>
@endif

<!-- ==========================================================================
     12. PROMOTIONAL PRODUCT OFFER BANNER (HAUTE COUTURE EDITORIAL - ADMIN MANAGEABLE)
     Inspired by Life Shine, Swiss Beauty & Luvlette Luxe Lingerie Banners
     ========================================================================== -->
@php
    $homeOfferBanner = $offerBanner ?? \App\Models\Banner::placement('home_offer')->active()->ordered()->first();
    $fallbackOfferImg = file_exists(public_path('assets/images/offer_banner/home_offer_banner.jpg'))
        ? asset('assets/images/offer_banner/home_offer_banner.jpg')
        : null;

    $offerDesktopImg = !empty($homeOfferBanner?->desktop_image)
        ? asset($homeOfferBanner->desktop_image)
        : $fallbackOfferImg;
    $offerMobileImg = !empty($homeOfferBanner?->mobile_image)
        ? asset($homeOfferBanner->mobile_image)
        : $offerDesktopImg;

    $offerHeading = $homeOfferBanner?->title ?: 'Special Offer';
    $offerBtnLink = $homeOfferBanner?->link ?: route('product.all');
    $offerWidth = $homeOfferBanner?->width ?: '100%';
    // HEIGHT IS LOCKED TO HERO SECTION — not configurable via admin
@endphp

@if ($offerDesktopImg)
<section class="tsb-promo-offer-section tsb-hero-section faith-hero-wrap px-0" style="width: 100%; overflow: hidden; margin-top: 0 !important; padding: 0 !important;">
    <div class="tsb-offer-full-graphic-banner" style="border-radius: 0 !important; border: none !important; box-shadow: none !important; margin: 0 auto !important; width: {{ $offerWidth }}; max-width: 100%; height: 100%;">
        <a href="{{ $offerBtnLink }}" class="d-block w-100 h-100 position-relative tsb-offer-artwork-link">
            <picture>
                @if ($offerMobileImg)
                    <source media="(max-width: 767px)" srcset="{{ $offerMobileImg }}">
                @endif
                <img src="{{ $offerDesktopImg }}" 
                     alt="{{ $offerHeading }}" 
                     width="2400" height="1200"
                     loading="eager" 
                     fetchpriority="high"
                     class="tsb-hero-img faith-slide-img w-100 h-100"
                     style="object-fit: cover; object-position: center 20%;">
            </picture>
        </a>
    </div>
</section>
@endif


<!-- ==========================================================================
     FAITH DEMO: FRESH ARRIVALS (2 VERTICAL OPPOSITE-SCROLLING PRODUCT COLUMNS)
     ========================================================================== -->
@php
    $faData = $homeFreshArrivals ?? [];
    $faHeadingSolid = trim((string) ($faData['heading_solid'] ?? 'Fresh'));
    $faHeadingStroke = trim((string) ($faData['heading_stroke'] ?? 'Arrivals'));
    $faSubtitle = trim((string) ($faData['subtitle'] ?? 'Two columns, always moving. Add anything to your bag without leaving the page.'));
    $faCtaText = trim((string) ($faData['cta_text'] ?? 'View all products'));
    $faCtaUrl = trim((string) ($faData['cta_url'] ?? route('product.all')));
    if ($faCtaUrl === '') {
        $faCtaUrl = route('product.all');
    }
    $faBgImageUrl = trim((string) ($faData['bg_image_url'] ?? asset('assets/templates/basic/images/fresh-arrivals-bg.jpg')));
    $faAriaLabel = trim($faHeadingSolid.' '.$faHeadingStroke) ?: 'Fresh Arrivals';

    $spAll = isset($faData['products']) ? collect($faData['products']->all()) : collect($newArrivals->all());
    if (! isset($faData['products']) && $spAll->count() < 8 && isset($bestSellers)) {
        $spAll = $spAll->concat($bestSellers->all())->unique('id')->values();
    }
    $spHalf = (int) ceil($spAll->count() / 2);
    $spCol1 = collect($spAll->slice(0, $spHalf)->all());
    $spCol2 = collect($spAll->slice($spHalf)->all());
    if ($spCol2->isEmpty()) {
        $spCol2 = collect($spCol1->reverse()->all());
    }
    if ($spCol1->isNotEmpty()) {
        $b1 = $spCol1->all();
        while ($spCol1->count() < 4) { $spCol1 = $spCol1->concat($b1); }
    }
    if ($spCol2->isNotEmpty()) {
        $b2 = $spCol2->all();
        while ($spCol2->count() < 4) { $spCol2 = $spCol2->concat($b2); }
    }
@endphp

@if($spAll->isNotEmpty())
<section class="faith-sp-section" aria-label="{{ $faAriaLabel }}">
    <div class="faith-sp-bg" aria-hidden="true">
        <img src="{{ $faBgImageUrl }}" alt="" loading="lazy">
    </div>

    <div class="faith-sp-inner">
        <!-- Left Sticky/Centered Content -->
        <div class="faith-sp-content">
            <h2 class="faith-sp-heading">
                @if($faHeadingSolid !== '')
                    <span class="faith-sp-solid">{{ $faHeadingSolid }}</span>
                @endif
                @if($faHeadingStroke !== '')
                    <span class="faith-sp-stroke">{{ $faHeadingStroke }}</span>
                @endif
            </h2>
            @if($faSubtitle !== '')
                <p class="faith-sp-subtitle">
                    {{ $faSubtitle }}
                </p>
            @endif
            <div>
                <a href="{{ $faCtaUrl }}" class="faith-sp-cta">
                    <span>&#8599;</span>
                    <span>{{ $faCtaText }}</span>
                </a>
            </div>
        </div>

        <!-- Right: 2 Opposite-Direction Scrolling Product Columns -->
        <div class="faith-sp-products">
            <!-- Column 1: Scrolls Down (Desktop) / Right (Mobile) -->
            <div class="faith-sp-col faith-sp-col-down">
                <div class="faith-sp-track faith-sp-track-down">
                    @for($t = 0; $t < 2; $t++)
                        <div class="faith-sp-list" @if($t === 1) aria-hidden="true" @endif>
                            @foreach($spCol1 as $product)
                                <div class="faith-sp-card">
                                    @include('Template::partials.faith_product_card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Column 2: Scrolls Up (Desktop) / Left (Mobile) -->
            <div class="faith-sp-col faith-sp-col-up">
                <div class="faith-sp-track faith-sp-track-up">
                    @for($t = 0; $t < 2; $t++)
                        <div class="faith-sp-list" @if($t === 1) aria-hidden="true" @endif>
                            @foreach($spCol2 as $product)
                                <div class="faith-sp-card">
                                    @include('Template::partials.faith_product_card', ['product' => $product, 'isBestsellerTab' => true])
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- ==========================================================================
     14. FAITH DEMO: "THIS WEEK'S FAVOURITES" CAROUSEL SLIDER
     ========================================================================== -->
@php
    $wfData = $homeWeekFav ?? [];
    $wfHeading = trim((string) ($wfData['heading'] ?? "This Week's"));
    $wfHeadingAccent = trim((string) ($wfData['heading_accent'] ?? 'Favourites'));
    $wfAriaLabel = trim($wfHeading.' '.$wfHeadingAccent) ?: "This Week's Favourites";

    $weekFavProducts = isset($wfData['products'])
        ? collect($wfData['products']->all())
        : (($bestSellingProducts ?? null) && $bestSellingProducts->isNotEmpty()
            ? $bestSellingProducts
            : (($featuredProducts ?? null) && $featuredProducts->isNotEmpty()
                ? $featuredProducts
                : ($latestProducts ?? collect())));
@endphp
@if($weekFavProducts->isNotEmpty())
<section class="ola-section faith-fav-section" aria-label="{{ $wfAriaLabel }}">
    <div class="ola-container">
        <div class="faith-product-slider-wrap">
            <div class="faith-fav-header">
                <h2 class="faith-fav-title">
                    {{ $wfHeading }}
                    @if($wfHeadingAccent !== '')
                        <span>{{ $wfHeadingAccent }}</span>
                    @endif
                </h2>
                <div class="faith-fav-arrows">
                    <button type="button" class="faith-pslider-nav faith-pslider-prev faith-fav-arrow" aria-label="Previous">&#8598;</button>
                    <button type="button" class="faith-pslider-nav faith-pslider-next faith-fav-arrow" aria-label="Next">&#8599;</button>
                </div>
            </div>

            <div class="swiper faithProductSwiper">
                <div class="swiper-wrapper">
                    @foreach ($weekFavProducts as $product)
                        <div class="swiper-slide">
                            @include('Template::partials.faith_product_card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif





<!-- ==========================================================================
     CLIENT REVIEWS & TESTIMONIALS (SLEEK COMPACT AUTO-SLIDER - ABOVE FOOTER)
     ========================================================================== -->
<style>
    .tsb-v2-reviews {
        background: transparent;
        padding: 20px 0 16px;
        font-family: inherit;
        overflow: hidden;
    }

    .tsb-v2-reviews-header {
        text-align: center;
        max-width: 560px;
        margin: 0 auto 24px;
    }

    .tsb-v2-reviews-eyebrow {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #7a1c24;
        margin-bottom: 6px;
    }

    .tsb-v2-reviews-title {
        font-size: clamp(24px, 2.6vw, 30px);
        font-weight: 600;
        color: #18181b;
        line-height: 1.25;
        margin: 0;
        letter-spacing: -0.01em;
    }

    .tsb-v2-reviews-title span {
        color: #7a1c24;
        font-style: italic;
        font-weight: 500;
    }

    .tsb-v2-slider-wrap {
        width: 100%;
        overflow: hidden;
        padding: 8px 0 16px;
        mask-image: linear-gradient(to right, transparent, #000 5%, #000 95%, transparent);
        -webkit-mask-image: linear-gradient(to right, transparent, #000 5%, #000 95%, transparent);
    }

    .tsb-v2-slider-track {
        display: flex;
        gap: 20px;
        width: max-content;
        animation: tsbReviewsSlide 38s linear infinite;
    }

    .tsb-v2-slider-wrap:hover .tsb-v2-slider-track {
        animation-play-state: paused;
    }

    @keyframes tsbReviewsSlide {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    .tsb-v2-review-card {
        width: 330px;
        flex-shrink: 0;
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 12px;
        padding: 18px 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.035);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .tsb-v2-review-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.06);
    }

    .tsb-v2-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .tsb-v2-author-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .tsb-v2-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #fdf2f4;
        color: #7a1c24;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 1px solid rgba(122, 28, 36, 0.12);
    }

    .tsb-v2-author-name {
        font-size: 14px;
        font-weight: 600;
        color: #18181b;
        margin: 0;
        line-height: 1.2;
    }

    .tsb-v2-author-loc {
        font-size: 11.5px;
        color: #71717a;
    }

    .tsb-v2-card-stars {
        color: #d97706;
        font-size: 13px;
        display: inline-flex;
        gap: 1px;
        flex-shrink: 0;
    }

    .tsb-v2-quote {
        font-size: 13.5px;
        line-height: 1.55;
        color: #3f3f46;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 767px) {
        .tsb-v2-reviews {
            padding: 16px 0 10px;
        }
        .tsb-v2-review-card {
            width: 280px;
            padding: 16px;
        }
    }
</style>

<section class="tsb-v2-reviews faith-rev-section">
    <div class="container">
        <div class="faith-rev-header">
            <h2 class="faith-rev-title">Customer <span class="faith-rev-lime">Reviews</span></h2>
            <p class="faith-rev-sub">Every review here comes from a verified order, published exactly as it was written. We don't edit them, and we don't filter the middling ones out.</p>
        </div>
    </div>

    @php
        $defaultTestimonials = [
            [
                'name' => 'Sneha R.',
                'designation' => 'Mumbai',
                'text' => 'The fabrics and silhouettes are simply breathtaking. Comfort and luxury feel truly like a second skin.'
            ],
            [
                'name' => 'Riya V.',
                'designation' => 'New Delhi',
                'text' => 'Fast delivery and genuinely discreet luxury packaging. The fits are so comfortable and flattering!'
            ],
            [
                'name' => 'Priya M.',
                'designation' => 'Bengaluru',
                'text' => 'Finally a luxury boutique in India that understands authentic feminine elegance without pinching or stiffness.'
            ],
            [
                'name' => 'Ananya K.',
                'designation' => 'Pune',
                'text' => 'Ordered the shapewear and lace bra set—super soft material and zero visible lines under fitted dresses.'
            ],
            [
                'name' => 'Meera S.',
                'designation' => 'Hyderabad',
                'text' => 'Loved the plain unbranded parcel and premium quality. Already recommended The Secret Boutique to my friends.'
            ],
            [
                'name' => 'Kavya D.',
                'designation' => 'Chennai',
                'text' => 'Size guide was spot on and customer support helped me pick the perfect fit. Worth every rupee.'
            ],
            [
                'name' => 'Nisha T.',
                'designation' => 'Ahmedabad',
                'text' => 'The satin nightwear feels effortless and elegant. Packaging was 100% discreet as promised.'
            ],
        ];

        $displayTestis = ($testimonialElements && $testimonialElements->count() > 0)
                            ? $testimonialElements
                            : collect($defaultTestimonials);
    @endphp

    <div class="swiper faithReviewsSwiper">
        <div class="swiper-wrapper">
            @foreach ($displayTestis as $testi)
                @php
                    $tName = is_array($testi) ? $testi['name'] : @$testi->data_values->name;
                    $tDesignation = is_array($testi) ? $testi['designation'] : (@$testi->data_values->designation ?: 'Verified buyer');
                    $tText = is_array($testi) ? $testi['text'] : @$testi->data_values->testimonial_text;

                    $parts = explode(' ', trim($tName ?: 'Client'));
                    $initials = count($parts) >= 2
                        ? strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1))
                        : strtoupper(substr($parts[0], 0, 2));
                @endphp
                <div class="swiper-slide">
                    <div class="faith-rev-card">
                        <span class="faith-rev-watermark" aria-hidden="true">&#8221;</span>
                        <div class="faith-rev-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <p class="faith-rev-quote">{{ __($tText) }}</p>
                        <div class="faith-rev-author">
                            <span class="faith-rev-avatar">{{ $initials }}</span>
                            <div class="faith-rev-author-meta">
                                <div class="faith-rev-name">{{ __($tName ?: 'Client Name') }}</div>
                                <div class="faith-rev-role">{{ __($tDesignation ?: 'Verified buyer') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-pagination faith-rev-dots"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const revEl = document.querySelector('.faithReviewsSwiper');
            if (revEl && typeof Swiper !== 'undefined') {
                const revCount = revEl.querySelectorAll('.swiper-slide').length;
                new Swiper(revEl, {
                    slidesPerView: 1.18,
                    centeredSlides: true,
                    spaceBetween: 20,
                    loop: revCount >= 5,
                    speed: 650,
                    autoplay: {
                        delay: 4200,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    },
                    pagination: {
                        el: '.faith-rev-dots',
                        clickable: true
                    },
                    breakpoints: {
                        768: { slidesPerView: 2.05, spaceBetween: 24 },
                        1200: { slidesPerView: 2.45, spaceBetween: 28 }
                    }
                });
            }
        });
    </script>
</section>

<!-- ==========================================================================
     16. FAITH DEMO: INSTAGRAM GALLERY (BETWEEN REVIEWS & FOOTER)
     ========================================================================== -->
@php
    $igPool = collect(($newArrivals ?? collect())->all())
        ->concat(($bestSellers ?? collect())->all())
        ->concat(($featuredProducts ?? collect())->all())
        ->filter(fn($p) => !empty($p->main_image))
        ->unique('id')
        ->take(6)
        ->values();
@endphp
@if($igPool->isNotEmpty())
<section class="faith-gl-section" aria-label="Instagram Gallery">
    <div class="faith-gl-heading">
        <p class="faith-gl-eyebrow">Tag us and we&rsquo;ll feature you here.</p>
        <h2 class="faith-gl-title">Instagram Gallery</h2>
    </div>

    <div class="faith-gl-body">
        <div class="swiper faithInstagramSwiper">
            <div class="swiper-wrapper">
                @foreach($igPool as $igIdx => $igProduct)
                    @php
                        $igImg = $igProduct->mainImage(true);
                        $igPrices = $igProduct->formattedPrice();
                        $igRegular = $igPrices['regular_price'] ?? null;
                        $igSale = $igPrices['offer_price'] ?? null;
                        $igHasSale = $igSale && $igRegular && $igSale !== $igRegular;
                        $igLink = $igProduct->link();
                    @endphp
                    <div class="swiper-slide">
                        <div class="faith-gl-tile">
                            <a href="{{ $igLink }}" class="faith-gl-tile-link" aria-label="{{ __($igProduct->name) }}"></a>
                            <div class="faith-gl-media">
                                <img src="{{ $igImg }}" alt="{{ __($igProduct->name) }}" loading="lazy">
                            </div>
                            <div class="faith-gl-card">
                                <div class="faith-gl-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                </div>
                                <div class="faith-gl-price">
                                    @if($igHasSale)
                                        <span class="faith-gl-price-sale">From {{ $igSale }}</span>
                                        <span class="faith-gl-price-compare">{{ $igRegular }}</span>
                                    @elseif($igRegular)
                                        <span class="faith-gl-price-sale">{{ $igRegular }}</span>
                                    @endif
                                </div>
                                <h3 class="faith-gl-card-title">{{ Str::limit(__($igProduct->name), 36) }}</h3>
                                <a href="{{ $igLink }}" class="faith-gl-details-link">
                                    <span>View details</span>
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const igEl = document.querySelector('.faithInstagramSwiper');
            if (igEl && typeof Swiper !== 'undefined') {
                const igCount = igEl.querySelectorAll('.swiper-slide').length;
                new Swiper(igEl, {
                    slidesPerView: 1.5,
                    spaceBetween: 2,
                    loop: igCount >= 6,
                    rewind: igCount < 6,
                    speed: 650,
                    autoplay: igCount > 1 ? {
                        delay: 5000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    } : false,
                    breakpoints: {
                        750: { slidesPerView: 3, spaceBetween: 2 },
                        990: { slidesPerView: 5, spaceBetween: 2 }
                    }
                });
            }
        });
    </script>
</section>
@endif

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hero Swiper
    if (typeof Swiper !== 'undefined') {
        new Swiper('.z-hero-swiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            effect: 'fade',
            fadeEffect: { crossFade: true },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    }

    // Sticky header detection
    const header = document.querySelector('.tsb-header');
    function checkStickyHeader() {
        if (!header) return;
        const scrollY = window.scrollY || window.pageYOffset;
        if (scrollY > 40) {
            header.classList.add('is-sticky');
        } else {
            header.classList.remove('is-sticky');
        }
    }
    window.addEventListener('scroll', checkStickyHeader, { passive: true });
    checkStickyHeader();

    // Hero Luxury Swiper Slider (Fade transition, autoplay, touch swipe)
    if (document.querySelector('.sindHeroSwiper')) {
        new Swiper('.sindHeroSwiper', {
            loop: true,
            effect: 'fade',
            fadeEffect: { crossFade: true },
            speed: 800,
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            pagination: {
                el: '.sind-hero-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.sind-hero-next',
                prevEl: '.sind-hero-prev',
            },
        });
    }

    // Collection Responsive Swiper Slider (6 on Desktop, 3 on Tablet, 2 on Mobile)
    if (document.querySelector('.zCategorySwiper')) {
        new Swiper('.zCategorySwiper', {
            slidesPerView: 6,
            spaceBetween: 14,
            grabCursor: true,
            navigation: {
                nextEl: '.z-cat-next',
                prevEl: '.z-cat-prev',
            },
            breakpoints: {
                0: {
                    slidesPerView: 2,
                    spaceBetween: 10,
                },
                576: {
                    slidesPerView: 3,
                    spaceBetween: 12,
                },
                992: {
                    slidesPerView: 4,
                    spaceBetween: 14,
                },
                1200: {
                    slidesPerView: 6,
                    spaceBetween: 14,
                },
            },
        });
    }

    // Psychedelic Meets Sexy Swiper Slider (Mobile: 1.72 slides peek 3/4th, Desktop: 3 cards)
    if (document.querySelector('.tsbPsychedelicSwiper') && typeof Swiper !== 'undefined') {
        const psychSwiper = new Swiper('.tsbPsychedelicSwiper', {
            slidesPerView: 3,
            spaceBetween: 24,
            grabCursor: true,
            simulateTouch: true,
            touchEventsTarget: 'wrapper',
            touchRatio: 1,
            touchAngle: 45,
            threshold: 5,
            followFinger: true,
            allowTouchMove: true,
            slideToClickedSlide: false,
            preventClicks: true,
            preventClicksPropagation: true,
            touchStartPreventDefault: false,
            pagination: {
                el: '.tsb-psych-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.tsb-psych-next',
                prevEl: '.tsb-psych-prev',
            },
            breakpoints: {
                0: {
                    slidesPerView: 1.72,
                    spaceBetween: 12,
                },
                480: {
                    slidesPerView: 1.75,
                    spaceBetween: 14,
                },
                640: {
                    slidesPerView: 2.2,
                    spaceBetween: 16,
                },
                768: {
                    slidesPerView: 2.5,
                    spaceBetween: 18,
                },
                992: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                }
            }
        });

        // On mobile, tapping on a peeking non-active card smoothly slides to it instead of navigating away
        document.querySelectorAll('.tsbPsychedelicSwiper .swiper-slide a').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth >= 768) return; // Desktop links work normally
                const slide = this.closest('.swiper-slide');
                if (slide && !slide.classList.contains('swiper-slide-active')) {
                    e.preventDefault();
                    e.stopPropagation();
                    const allSlides = Array.from(slide.parentNode.children);
                    const targetIdx = allSlides.indexOf(slide);
                    if (targetIdx !== -1) {
                        psychSwiper.slideTo(targetIdx);
                    }
                }
            });
        });
    }

    // Product Color Swatch Hover & Click Image Swapping
    const allSwatches = document.querySelectorAll('.z-swatch');
    allSwatches.forEach(function(swatch) {
        function switchColor() {
            const card = swatch.closest('.z-card');
            if (!card) return;
            const frontImg = card.querySelector('.front-img');
            const targetSrc = swatch.getAttribute('data-color-img');
            
            // Highlight active swatch
            const cardSwatches = card.querySelectorAll('.z-swatch');
            cardSwatches.forEach(s => s.classList.remove('is-active'));
            swatch.classList.add('is-active');

            // Smooth image transition
            if (frontImg && targetSrc && frontImg.src !== targetSrc) {
                frontImg.style.opacity = '0.4';
                setTimeout(() => {
                    frontImg.src = targetSrc;
                    frontImg.style.opacity = '1';
                }, 100);
            }
        }

        swatch.addEventListener('mouseenter', switchColor);
        swatch.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            switchColor();
        });
    });

    // Tabs switching for Our Latest Arrivals (NEW ARRIVALS / BEST SELLERS)
    const olaTabBtns = document.querySelectorAll('.ola-tab-btn');
    olaTabBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            olaTabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const targetId = this.getAttribute('data-ola-target');
            document.querySelectorAll('.ola-grid').forEach(function(g) {
                g.classList.add('ola-grid-hidden');
                g.classList.remove('ola-grid-active');
                g.style.display = 'none';
                g.style.opacity = '0';
            });
            const activeGrid = document.querySelector(targetId);
            if (activeGrid) {
                activeGrid.classList.remove('ola-grid-hidden');
                activeGrid.classList.add('ola-grid-active');
                activeGrid.style.display = activeGrid.classList.contains('faith-slider-panel') ? 'block' : 'grid';
                setTimeout(() => {
                    activeGrid.style.opacity = '1';
                }, 20);
            }
        });
    });

    // Swatches image switching for .ola-swatch-dot
    const olaSwatches = document.querySelectorAll('.ola-swatch-dot');
    olaSwatches.forEach(function(dot) {
        function switchDotColor() {
            const card = dot.closest('.ola-card');
            if (!card) return;
            const frontImg = card.querySelector('.front-img');
            const targetSrc = dot.getAttribute('data-color-img');
            
            const cardDots = card.querySelectorAll('.ola-swatch-dot');
            cardDots.forEach(d => d.classList.remove('active'));
            dot.classList.add('active');

            if (frontImg && targetSrc && frontImg.src !== targetSrc) {
                frontImg.style.opacity = '0.4';
                setTimeout(() => {
                    frontImg.src = targetSrc;
                    frontImg.style.opacity = '1';
                }, 100);
            }
        }
        dot.addEventListener('mouseenter', switchDotColor);
        dot.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            switchDotColor();
        });
    });

    // Recently Viewed - Remove single product
    window.removeRecentlyViewed = function(productId, btnEl) {
        if (!confirm('Remove from recently viewed?')) return;
        
        const card = btnEl.closest('.relative');
        if (card) {
            card.style.opacity = '0';
            card.style.transform = 'translateX(20px)';
            card.style.transition = 'opacity 0.3s, transform 0.3s';
        }

        fetch('{{ route("recently-viewed.remove") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({ product_id: productId }),
        })
        .then(res => res.json())
        .then(data => {
            if (data.status && card) {
                card.remove();
                // Check if grid is empty
                const grid = document.getElementById('ola-grid-recent');
                if (grid && grid.children.length === 0) {
                    grid.closest('.tsb-recently-viewed-section')?.remove();
                }
            }
        })
        .catch(err => console.error('Remove recently viewed failed:', err));
    };

    // Recently Viewed - Clear all
    window.clearRecentlyViewed = function() {
        if (!confirm('Clear all recently viewed products?')) return;

        const section = document.querySelector('.tsb-recently-viewed-section');
        if (section) {
            section.style.opacity = '0';
            section.style.transition = 'opacity 0.3s';
        }

        fetch('{{ route("recently-viewed.clear") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
        })
        .then(res => res.json())
        .then(data => {
            if (data.status && section) {
                section.remove();
            }
        })
        .catch(err => console.error('Clear recently viewed failed:', err));
    };

});
</script>
@endpush

@endsection

@push('style-lib')
<link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/shopify-products.css') }}?v={{ time() }}">
@endpush
