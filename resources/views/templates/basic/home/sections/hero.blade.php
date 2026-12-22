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

