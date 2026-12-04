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
<section class="tsb-hero-section position-relative">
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
                        $dSlider = @$banner->data_values->slider ? frontendImage('banner', $banner->data_values->slider, '1584x800') : asset('assets/images/frontend/banner/6af70e13c739e1794575891.webp');
                        $mSlider = @$banner->data_values->mobile_slider ? frontendImage('banner', $banner->data_values->mobile_slider, '800x1129') : $dSlider;
                        $bLink   = @$banner->data_values->link ?: route('product.all');
                        $bTitle  = @$banner->data_values->heading ?: ($idx === 0 ? 'Designed to Cherish' : 'Whispers of Pure');
                        $bSub    = @$banner->data_values->subtitle ?: 'Italian lace, silk & sculpted contours made for your personal elegance.';
                        $bBtn    = @$banner->data_values->button_text ?: 'Shop Collection';
                    @endphp
                    <div class="swiper-slide tsb-hero-slide">
                        <div class="tsb-hero-bg">
                            <a href="{{ $bLink }}" class="d-block w-100 h-100 position-relative">
                                <picture>
                                    <source media="(max-width: 767px)" srcset="{{ $mSlider }}">
                                    <img src="{{ $dSlider }}" width="2400" height="1200" loading="{{ $idx === 0 ? 'eager' : 'lazy' }}" fetchpriority="{{ $idx === 0 ? 'high' : 'auto' }}" alt="{{ $bTitle }}" class="tsb-hero-img">
                                </picture>
                                <div class="tsb-hero-backdrop-vignette"></div>
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                {{-- Fallback Slide --}}
                <div class="swiper-slide tsb-hero-slide">
                    <div class="tsb-hero-bg">
                        <a href="{{ route('product.all') }}" class="d-block w-100 h-100">
                            <picture>
                                <source media="(max-width: 767px)" srcset="{{ asset('assets/images/frontend/banner/6af705a54e6c41794573733.webp') }}">
                                <img src="{{ asset('assets/images/frontend/banner/6af70e13c739e1794575891.webp') }}" width="2400" height="1200" loading="eager" alt="Hero Banner" class="tsb-hero-img">
                            </picture>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- 21st.dev Style Modern Frosted Indicator & Controls -->
        <div class="tsb-hero-controls">
            <div class="swiper-pagination sind-hero-pagination tsb-custom-pagination"></div>
            <div class="tsb-hero-nav-arrows d-none d-md-flex align-items-center gap-2">
                <button type="button" class="sind-hero-prev tsb-arrow-btn" aria-label="Previous Slide">
                    <i class="las la-angle-left"></i>
                </button>
                <button type="button" class="sind-hero-next tsb-arrow-btn" aria-label="Next Slide">
                    <i class="las la-angle-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>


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

        <div class="tsb-circle-marquee-wrapper">
            <div class="tsb-circle-marquee-track">
                @for ($loopCount = 0; $loopCount < 2; $loopCount++)
                    <div class="tsb-circle-marquee-group" @if($loopCount == 1) aria-hidden="true" @endif>
                        @foreach ($circleCategories as $cat)
                            @php
                                $catName = is_object($cat) ? $cat->name : @$cat['name'];
                                $catSlug = is_object($cat) ? $cat->slug : @$cat['slug'];
                                
                                $catUrl = method_exists($cat, 'shopLink') 
                                    ? $cat->shopLink() 
                                    : (Route::has('product.by.category') ? route('product.by.category', $catSlug) : url('products/' . $catSlug));

                                // Image priority: Admin categoryImage -> fallbackMap -> icon -> default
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

                            <a href="{{ $catUrl }}" class="tsb-circle-cat-item">
                                <div class="tsb-circle-avatar-wrap">
                                    <img src="{{ $catImg }}" alt="{{ $catName }}" class="tsb-circle-img" loading="lazy">
                                </div>
                                <span class="tsb-circle-pill-btn">{{ $catName }}</span>
                            </a>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>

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
     3. "OUR LATEST ARRIVALS" PRODUCT GRID (MATCHING LUXURY REFERENCE UI)
     ========================================================================== -->
<section class="ola-section">
    <div class="ola-container">
        
        <!-- Header with Serif Title & Upper-right Nav Tabs -->
        <div class="ola-header">
            <h2 class="ola-title">Our Latest <em>Arrivals</em></h2>
            <div class="ola-nav-tabs">
                <button type="button" class="ola-tab-btn active" data-ola-target="#ola-grid-latest">NEW ARRIVALS</button>
                <button type="button" class="ola-tab-btn" data-ola-target="#ola-grid-trending">BEST SELLERS</button>
            </div>
        </div>
        @php
            $latestProducts = \App\Models\Product::published()
                ->with(['brand', 'galleryImages', 'productVariants', 'attributeValues.attribute'])
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->latest()
                ->take(8)
                ->get();

            $bestSellingProducts = \App\Models\Product::topSales(8);
            if ($bestSellingProducts->isEmpty()) {
                $bestSellingProducts = $latestProducts;
            }
        @endphp

        <!-- Tab 1: NEW ARRIVALS (4 Columns Grid) -->
        <div class="ola-grid ola-grid-active" id="ola-grid-latest">
            @foreach ($latestProducts as $product)
                <x-dynamic-component :component="frontendComponent('product-card')" :product="$product" />
            @endforeach
        </div>

        <!-- Tab 2: BEST SELLERS (4 Columns Grid) -->
        <div class="ola-grid ola-grid-hidden" id="ola-grid-trending" style="display: none; opacity: 0;">
            @foreach ($bestSellingProducts as $product)
                <x-dynamic-component :component="frontendComponent('product-card')" :product="$product" />
            @endforeach
        </div>

    </div>
</section>



<!-- ==========================================================================
     8. SCROLLING MARQUEE ("ONLINE SUPPORT ——— FLEXIBLE PAYMENT...")
     ========================================================================== -->
<div class="z-marquee-bar">
    <div class="z-marquee-track">
        <div class="z-marquee-item">
            <span class="z-marquee-text">ONLINE SUPPORT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">FLEXIBLE PAYMENT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text">FREE SHIPPING</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">EASY REFUND</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text">ONLINE SUPPORT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">FLEXIBLE PAYMENT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text">FREE SHIPPING</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">EASY REFUND</span>
            <span class="z-marquee-line"></span>
        </div>
        <div class="z-marquee-item" aria-hidden="true">
            <span class="z-marquee-text">ONLINE SUPPORT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">FLEXIBLE PAYMENT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text">FREE SHIPPING</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">EASY REFUND</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text">ONLINE SUPPORT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">FLEXIBLE PAYMENT</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text">FREE SHIPPING</span>
            <span class="z-marquee-line"></span>
            <span class="z-marquee-text is-italic">EASY REFUND</span>
            <span class="z-marquee-line"></span>
        </div>
    </div>
</div>

<!-- ==========================================================================
     10. CLIENT FEEDBACK & TESTIMONIAL (21ST HAUTE LUXURY REVIEW CARDS)
     ========================================================================== -->
<section class="z-ugc-section tsb-reviews-section">
    <div class="z-container">
        
        <div class="z-testi-header">
            <span class="tsb-section-pill"><span class="tsb-pill-dot"></span> CLIENT REVIEWS &amp; LOVE NOTES</span>
            <h2 class="z-testi-title">Voices of <span>Pure Elegance</span></h2>
            <p class="z-testi-subtitle">Discover genuine experiences from our discerning clients celebrating luxury, comfort, and unmatched craftsmanship.</p>

            <div class="tsb-testi-trust-bar">
                <div class="tsb-trust-item">
                    <span class="tsb-trust-rating">4.9 / 5.0</span>
                    <div class="tsb-trust-stars">
                        <i class="las la-star"></i>
                        <i class="las la-star"></i>
                        <i class="las la-star"></i>
                        <i class="las la-star"></i>
                        <i class="las la-star"></i>
                    </div>
                    <span class="tsb-trust-count">Based on 3,400+ reviews</span>
                </div>
                <div class="tsb-trust-divider"></div>
                <div class="tsb-trust-badge">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    <span>100% Discreet Packaging Guaranteed</span>
                </div>
            </div>
        </div>

        @php
            $defaultTestimonials = [
                [
                    'name' => 'Sneha R.',
                    'designation' => 'Mumbai, India',
                    'item' => 'Silk Lace Corset & Nightwear',
                    'text' => 'The fabrics and silhouettes are simply breathtaking. From everyday bras to evening elegance, the comfort and luxury feel is unparalleled. Truly a second skin.'
                ],
                [
                    'name' => 'Riya V.',
                    'designation' => 'New Delhi, India',
                    'item' => 'Satin Chemise & Intimate Set',
                    'text' => 'Fast delivery and genuinely discreet luxury packaging. The intimate fits are so comfortable, flattering, and premium. I have already placed my second order!'
                ],
                [
                    'name' => 'Priya M.',
                    'designation' => 'Bengaluru, India',
                    'item' => 'Signature Wireless Lace Bra',
                    'text' => 'I absolutely love the comfort and tailored silhouette. Finally, a luxury boutique in India that understands authentic feminine elegance without pinching or stiffness.'
                ],
            ];
            
            $displayTestis = ($testimonialElements && $testimonialElements->count() > 0) 
                                ? $testimonialElements->take(3) 
                                : collect($defaultTestimonials);
        @endphp

        <div class="z-ugc-grid tsb-ugc-grid">
            @foreach ($displayTestis as $testi)
                @php
                    $tName = is_array($testi) ? $testi['name'] : @$testi->data_values->name;
                    $tDesignation = is_array($testi) ? $testi['designation'] : @$testi->data_values->designation;
                    $tItem = is_array($testi) ? @$testi['item'] : 'Verified Intimates Purchase';
                    $tText = is_array($testi) ? $testi['text'] : @$testi->data_values->testimonial_text;

                    $parts = explode(' ', trim($tName ?: 'Client'));
                    $initials = '';
                    if (count($parts) >= 2) {
                        $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts)-1], 0, 1));
                    } else {
                        $initials = strtoupper(substr($parts[0], 0, 2));
                    }
                @endphp
                <div class="z-bubble-card tsb-review-card">
                    <div class="tsb-card-glow"></div>
                    
                    <div class="tsb-card-header">
                        <div class="tsb-author-avatar">
                            <span>{{ $initials }}</span>
                        </div>
                        <div class="tsb-author-info">
                            <div class="tsb-author-row">
                                <h4 class="tsb-author-name">{{ __($tName ?: 'Client Name') }}</h4>
                                <span class="tsb-verified-pill">
                                    <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                    Verified
                                </span>
                            </div>
                            <div class="tsb-author-role">{{ __($tDesignation ?: 'Client') }}</div>
                        </div>
                    </div>

                    <div class="tsb-card-stars-row">
                        <div class="tsb-stars-wrap">
                            <i class="las la-star"></i>
                            <i class="las la-star"></i>
                            <i class="las la-star"></i>
                            <i class="las la-star"></i>
                            <i class="las la-star"></i>
                        </div>
                        <span class="tsb-stars-rating">5.0</span>
                    </div>

                    <div class="tsb-card-body">
                        <p class="tsb-card-text">“{{ __($tText) }}”</p>
                    </div>

                    <div class="tsb-card-footer">
                        <span class="tsb-card-tag">
                            <i class="las la-check-circle"></i> {{ $tItem }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="z-testi-dots tsb-testi-dots">
            <span class="z-testi-dot"></span>
            <span class="z-testi-dot is-active"></span>
            <span class="z-testi-dot"></span>
        </div>

    </div>
</section>



<!-- ==========================================================================
     12. PROMOTIONAL PRODUCT OFFER BANNER (HAUTE COUTURE EDITORIAL - ADMIN MANAGEABLE)
     Inspired by Life Shine, Swiss Beauty & Luvlette Luxe Lingerie Banners
     ========================================================================== -->
@php
    $offerBannerContent = getContent('product_offer_banner.content', true);
    $offerBanner = @$offerBannerContent->data_values;
    
    $offerDesktopImg = (!empty($offerBanner->banner_image)) 
        ? frontendImage('product_offer_banner', $offerBanner->banner_image, '1400x420') 
        : null;
    $offerMobileImg = (!empty($offerBanner->mobile_banner)) 
        ? frontendImage('product_offer_banner', $offerBanner->mobile_banner, '700x550') 
        : $offerDesktopImg;
        
    $offerBadge = @$offerBanner->badge ?: 'SPECIAL EDITORIAL OFFER';
    $offerHeading = @$offerBanner->heading ?: 'Buy 2 Luxury Bras, Get 1 Free';
    $offerSubheading = @$offerBanner->subheading ?: 'Comfort, confidence & sensual elegance • Complimentary discreet delivery on all orders';
    $offerCoupon = @$offerBanner->coupon_code ?: 'SECRET25';
    $offerBtnText = @$offerBanner->button_text ?: 'CLAIM YOUR OFFER';
    $offerBtnLink = @$offerBanner->button_link ?: route('product.all');
@endphp

<section class="tsb-promo-offer-section">
    <div class="z-container">
        @if ($offerDesktopImg)
            {{-- Mode A: Full Custom Admin-Uploaded Artwork --}}
            <div class="tsb-offer-full-graphic-banner">
                <a href="{{ $offerBtnLink }}" class="d-block w-100 position-relative tsb-offer-artwork-link">
                    <picture>
                        @if ($offerMobileImg)
                            <source media="(max-width: 767px)" srcset="{{ $offerMobileImg }}">
                        @endif
                        <img src="{{ $offerDesktopImg }}" alt="{{ $offerHeading }}" class="w-100 tsb-offer-graphic-img">
                    </picture>
                </a>
            </div>
        @else
            {{-- Mode B: Editorial Haute Couture Canvas (Dual-Visuals + Center Offer Hook) --}}
            <div class="tsb-offer-editorial-card">
                <div class="tsb-offer-ambient-glow"></div>
                
                {{-- Left Visual: Model Photoshoot Portrait --}}
                <div class="tsb-offer-side-visual tsb-offer-visual-left d-none d-lg-block">
                    <div class="tsb-offer-img-frame">
                        <img src="{{ asset('assets/templates/basic/images/products/ThymeRacerbackBra_01-min.jpg') }}" 
                             alt="Luxury Couture Bra" 
                             class="tsb-offer-model-img">
                        <span class="tsb-offer-img-tag">✦ Signature Fit</span>
                    </div>
                </div>

                {{-- Center Offer Content --}}
                <div class="tsb-offer-center-content text-center">
                    <div class="tsb-offer-pill-badge">
                        <span class="tsb-pill-sparkle">✦</span> {{ $offerBadge }}
                    </div>

                    <h2 class="tsb-offer-main-title">
                        {!! $offerHeading !!}
                    </h2>

                    <div class="tsb-offer-divider-ornament">
                        <span class="tsb-ornament-line"></span>
                        <span class="tsb-ornament-icon">✧</span>
                        <span class="tsb-ornament-line"></span>
                    </div>

                    <p class="tsb-offer-sub-desc">
                        {{ $offerSubheading }}
                    </p>

                    @if ($offerCoupon)
                        <div class="tsb-offer-coupon-strip">
                            <span class="tsb-coupon-label">USE CODE:</span>
                            <span class="tsb-coupon-code">{{ $offerCoupon }}</span>
                            <span class="tsb-coupon-hint">*Applied at checkout</span>
                        </div>
                    @endif

                    <div class="tsb-offer-action-wrap">
                        <a href="{{ $offerBtnLink }}" class="tsb-offer-cta-btn">
                            <span>{{ $offerBtnText }}</span>
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Right Visual: Model Photoshoot Portrait --}}
                <div class="tsb-offer-side-visual tsb-offer-visual-right d-none d-lg-block">
                    <div class="tsb-offer-img-frame">
                        <img src="{{ asset('assets/templates/basic/images/products/HarmonyRuchedTop_01-min.jpg') }}" 
                             alt="Luxury Panty & Silk" 
                             class="tsb-offer-model-img">
                        <span class="tsb-offer-img-tag">✦ Silk Comfort</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>


<!-- ==========================================================================
     14. "MUST-HAVE TRENDS" CAROUSEL SLIDER (21ST HAUTE COUTURE INTIMATE EDIT)
     ========================================================================== -->
<section class="ola-section tsb-trends-section">
    <div class="ola-container">
        
        <!-- Header: Must-Have Trends with Modern 21st.dev Architecture -->
        <div class="ola-header tsb-trends-header">
            <div class="tsb-trends-header-left">
                <span class="tsb-section-pill"><span class="tsb-pill-dot"></span> EDITORIAL CURATION 2026</span>
                <h2 class="ola-title">Must-Have <span>Intimate Trends</span></h2>
                <p class="tsb-trends-subtitle">Our most-coveted silhouettes — handcrafted with Italian lace, sculpting contours &amp; whisper-soft fabrics.</p>
            </div>
            <div class="tsb-trends-header-right">
                <a href="{{ route('product.all') }}" class="tsb-header-action-btn" style="text-decoration: none;">
                    <span>EXPLORE ALL TRENDS</span>
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- Swiper Carousel with 4 Cards per View -->
        <div class="position-relative">
            <div class="swiper mustHaveSwiper">
                <div class="swiper-wrapper">
                    @php
                        $mustHaveProducts = [
                            [
                                'name' => 'Turmeric Crisscross Four-Way Top',
                                'badge' => 'New',
                                'badge_class' => 'ola-badge-new',
                                'price' => '₹3,990.00',
                                'old_price' => null,
                                'main_img' => asset('assets/templates/basic/images/products/TurmericCrisscrossFour-WayTop_09-min.jpg'),
                                'hover_img' => asset('assets/templates/basic/images/products/TurmericCrisscrossFour-WayTop_10-min.jpg'),
                                'swatches' => [
                                    ['name' => 'Onyx', 'hex' => '#000000', 'image' => asset('assets/templates/basic/images/products/TurmericCrisscrossFour-WayTop_09-min.jpg')],
                                    ['name' => 'Turmeric', 'hex' => '#a24314', 'image' => asset('assets/templates/basic/images/products/TurmericCrisscrossFour-WayTop_01-min.jpg')],
                                    ['name' => 'Amalfi', 'hex' => '#e1a8c5', 'image' => asset('assets/templates/basic/images/products/TurmericCrisscrossFour-WayTop_05-min.jpg')],
                                ]
                            ],
                            [
                                'name' => 'Harmony One Shoulder Top',
                                'badge' => null,
                                'badge_class' => null,
                                'price' => '₹4,050.00',
                                'old_price' => null,
                                'main_img' => asset('assets/templates/basic/images/products/HarmonyOneShoulderTop_01-min.jpg'),
                                'hover_img' => asset('assets/templates/basic/images/products/HarmonyOneShoulderTop_02-min.jpg'),
                                'swatches' => [
                                    ['name' => 'Harmony', 'hex' => '#ece5e8', 'image' => asset('assets/templates/basic/images/products/HarmonyOneShoulderTop_01-min.jpg')],
                                    ['name' => 'Aquarius', 'hex' => '#B9BEC6', 'image' => asset('assets/templates/basic/images/products/HarmonyOneShoulderTop_05-min.jpg')],
                                ]
                            ],
                            [
                                'name' => 'Aquarius Ruched Top',
                                'badge' => 'Sale',
                                'badge_class' => 'ola-badge-sale',
                                'price' => '₹1,750.00',
                                'old_price' => '₹4,380.00',
                                'main_img' => asset('assets/templates/basic/images/products/HarmonyRuchedTop_01-min.jpg'),
                                'hover_img' => asset('assets/templates/basic/images/products/HarmonyRuchedTop_04-min.jpg'),
                                'swatches' => [
                                    ['name' => 'Aquarius', 'hex' => '#B9BEC6', 'image' => asset('assets/templates/basic/images/products/HarmonyRuchedTop_01-min.jpg')],
                                    ['name' => 'Harmony', 'hex' => '#ece5e8', 'image' => asset('assets/templates/basic/images/products/HarmonyRuchedTop_05-min.jpg')],
                                ]
                            ],
                            [
                                'name' => 'Turmeric Crisscross Bra',
                                'badge' => 'Bestseller',
                                'badge_class' => 'ola-badge-hot',
                                'price' => '₹2,690.00',
                                'old_price' => null,
                                'main_img' => asset('assets/templates/basic/images/products/TurmericCrisscrossBra_01-min.jpg'),
                                'hover_img' => asset('assets/templates/basic/images/products/TurmericCrisscrossBra_02-min.jpg'),
                                'swatches' => [
                                    ['name' => 'Turmeric', 'hex' => '#a24314', 'image' => asset('assets/templates/basic/images/products/TurmericCrisscrossBra_01-min.jpg')],
                                ]
                            ],
                            [
                                'name' => 'Harmony Bandeau',
                                'badge' => 'Sale',
                                'badge_class' => 'ola-badge-sale',
                                'price' => '₹1,850.00',
                                'old_price' => '₹4,700.00',
                                'main_img' => asset('assets/templates/basic/images/products/AmafliBandeau_01-min.jpg'),
                                'hover_img' => asset('assets/templates/basic/images/products/AmafliBandeau_03-min.jpg'),
                                'swatches' => []
                            ],
                            [
                                'name' => 'Thyme Racerback Bra',
                                'badge' => null,
                                'badge_class' => null,
                                'price' => '₹3,180.00',
                                'old_price' => null,
                                'main_img' => asset('assets/templates/basic/images/products/ThymeRacerbackBra_05-min.jpg'),
                                'hover_img' => asset('assets/templates/basic/images/products/ThymeRacerbackBra_06-min.jpg'),
                                'swatches' => [
                                    ['name' => 'Thyme', 'hex' => '#323735', 'image' => asset('assets/templates/basic/images/products/ThymeRacerbackBra_05-min.jpg')],
                                    ['name' => 'Juniper', 'hex' => '#8a99c9', 'image' => asset('assets/templates/basic/images/products/ThymeRacerbackBra_01-min.jpg')],
                                ]
                            ],
                        ];
                    @endphp

                    @foreach ($mustHaveProducts as $prod)
                        <div class="swiper-slide">
                            <div class="ola-card tsb-trend-card" data-default-img="{{ $prod['main_img'] }}">
                                
                                <div class="ola-card-thumb">
                                    @if ($prod['badge'])
                                        <span class="{{ $prod['badge_class'] }}">{{ $prod['badge'] }}</span>
                                    @endif

                                    <button type="button" class="tsb-wish-btn" title="Add to Wishlist" onclick="return false;">
                                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    </button>

                                    <a href="{{ route('product.all') }}" class="ola-thumb-link" title="{{ __($prod['name']) }}">
                                        <img src="{{ $prod['main_img'] }}" alt="{{ __($prod['name']) }}" class="front-img" loading="lazy">
                                        @if ($prod['hover_img'])
                                            <img src="{{ $prod['hover_img'] }}" alt="{{ __($prod['name']) }}" class="back-img" loading="lazy">
                                        @endif
                                    </a>
                                    
                                    <button type="button" class="ola-choose-btn tsb-choose-btn" onclick="return false;">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                        QUICK SELECT
                                    </button>
                                </div>

                                <div class="ola-card-body">
                                    <div class="ola-card-rating">
                                        <span class="ola-stars">
                                            <i class="las la-star"></i>
                                            <i class="las la-star"></i>
                                            <i class="las la-star"></i>
                                            <i class="las la-star"></i>
                                            <i class="las la-star"></i>
                                        </span>
                                        <span class="ola-rating-count">(4.9)</span>
                                    </div>

                                    <a href="{{ route('product.all') }}" class="ola-card-name" title="{{ __($prod['name']) }}">
                                        {{ __($prod['name']) }}
                                    </a>
                                    
                                    <div class="ola-card-price">
                                        <span class="ola-price-current">{{ $prod['price'] }}</span>
                                        @if ($prod['old_price'])
                                            <span class="ola-price-old">{{ $prod['old_price'] }}</span>
                                        @endif
                                    </div>

                                    <div class="ola-card-swatches" aria-label="Available Colors">
                                        @if (count($prod['swatches']) > 0)
                                            @foreach ($prod['swatches'] as $swatch)
                                                <button type="button" 
                                                        class="ola-swatch-dot {{ $loop->first ? 'active' : '' }}" 
                                                        data-color-img="{{ $swatch['image'] }}" 
                                                        data-color-name="{{ $swatch['name'] }}"
                                                        title="{{ $swatch['name'] }}"
                                                        aria-label="{{ $swatch['name'] }}">
                                                    <span style="background-color: {{ $swatch['hex'] }};"></span>
                                                </button>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Circular Haute Couture Navigation Buttons -->
            <button type="button" class="must-nav-btn must-prev" aria-label="Previous trends">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button type="button" class="must-nav-btn must-next" aria-label="Next trends">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>

    </div>
</section>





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
    const header = document.querySelector('.sind-header');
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
                activeGrid.style.display = 'grid';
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

    // Must-Have Trends Carousel Slider
    if (document.querySelector('.mustHaveSwiper') && typeof Swiper !== 'undefined') {
        new Swiper('.mustHaveSwiper', {
            slidesPerView: 4,
            spaceBetween: 8,
            navigation: {
                nextEl: '.must-next',
                prevEl: '.must-prev',
            },
            breakpoints: {
                0: {
                    slidesPerView: 2,
                    spaceBetween: 6,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 8,
                },
                1100: {
                    slidesPerView: 4,
                    spaceBetween: 8,
                },
            },
        });
    }


});
</script>
@endpush

@endsection

@push('style-lib')
<link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/shopify-products.css') }}?v={{ time() }}">
@endpush
