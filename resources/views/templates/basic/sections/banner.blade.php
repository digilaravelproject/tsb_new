@php
    $content = getContent('banner.content', true);
    $sliders = getContent('banner.element', false, null, true);
@endphp

<div class="container-fluid banner-container faith-hero-wrap p-0">
    <div class="hero-section faith-hero-section">
        <div class="hero-slider custom-hero-slider faith-hero-slider position-relative">
            {{-- Desktop Slider --}}
            <div class="desktop-slider d-none d-md-block">
                <div class="banner-slider owl-carousel owl-theme">
                    @foreach ($sliders as $slider)
                        <div class="banner-slider-item faith-slide-item">
                            <img class="faith-slide-img"
                                 src="{{ frontendImage('banner', $slider->data_values->slider, '1584x800') }}"
                                 alt="@lang('Banner Image')">
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Mobile Slider --}}
            <div class="mobile-slider d-md-none">
                <div class="banner-slider owl-carousel owl-theme">
                    @foreach ($sliders as $slider)
                        @if(!empty($slider->data_values->mobile_slider))
                        <div class="banner-slider-item faith-slide-item">
                            <img class="faith-slide-img"
                                 src="{{ frontendImage('banner', $slider->data_values->mobile_slider, '800x1129') }}"
                                 alt="@lang('Banner Image')">
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Dark Gradient Overlay --}}
            <div class="faith-hero-gradient" aria-hidden="true"></div>

            {{-- Left-Aligned Hero Content Overlay (Faith Demo Style) --}}
            <div class="faith-hero-overlay">
                <div class="container-fluid px-3 px-md-4 px-xl-5">
                    <div class="faith-hero-content">
                        <h1 class="faith-hero-title">
                            <span class="faith-title-solid">Discover Our</span>
                            <span class="faith-title-outline">New Arrivals</span>
                        </h1>
                        <p class="faith-hero-subtitle">
                            Everyday comfort, confident you. Soft fabrics, easy fits and timeless details crafted for every body.
                        </p>
                        <a href="{{ route('product.all') }}" class="faith-hero-cta">
                            <span class="faith-cta-arrow">&#8599;</span>
                            <span>New arrivals</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom-Right Circular Prev/Next Buttons --}}
            <div class="faith-hero-arrows">
                <button type="button" class="faith-arrow-btn custom-banner-nav left-nav" aria-label="Previous slide">
                    &#8601;
                </button>
                <button type="button" class="faith-arrow-btn custom-banner-nav right-nav" aria-label="Next slide">
                    &#8599;
                </button>
            </div>
        </div>
    </div>

    {{-- Bottom Lime-Green Moving Marquee Bar (Faith Demo Style) --}}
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
</div>

@push('style-lib')
   <link rel="stylesheet" href="{{ asset($activeTemplateTrue. 'css/banner.css') }}">
@endpush

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var desktopSlider = document.querySelector('.desktop-slider .banner-slider');
        if (desktopSlider && $(desktopSlider).hasClass('owl-carousel')) {
            var owlDesktop = $(desktopSlider).owlCarousel({
                items: 1,
                loop: true,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true
            });

            $('.custom-hero-slider .left-nav').click(function() {
                owlDesktop.trigger('prev.owl.carousel');
            });

            $('.custom-hero-slider .right-nav').click(function() {
                owlDesktop.trigger('next.owl.carousel');
            });
        }

        var mobileSlider = document.querySelector('.mobile-slider .banner-slider');
        if (mobileSlider && $(mobileSlider).hasClass('owl-carousel')) {
            var owlMobile = $(mobileSlider).owlCarousel({
                items: 1,
                loop: true,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true
            });

            $('.custom-hero-slider .left-nav').click(function() {
                owlMobile.trigger('prev.owl.carousel');
            });

            $('.custom-hero-slider .right-nav').click(function() {
                owlMobile.trigger('next.owl.carousel');
            });
        }
    });
</script>
@endpush
