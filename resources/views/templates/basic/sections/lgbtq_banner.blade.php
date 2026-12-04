<div class="container-fluid banner-container @if (gs('homepage_layout') == 'full_width_banner') single-banner @endif p-0">
    <div class="hero-section">
        {{-- No left category menu for LGBTQ+ page unless specifically requested --}}
        {{-- @if (gs('homepage_layout') == 'sidebar_menu')
            @include('Template::partials.left_category_menu', ['limit' => 13])
        @endif --}}

        <div class="hero-slider custom-hero-slider position-relative">
            {{-- Desktop Slider --}}
            <div class="desktop-slider d-none d-md-block">
                <div class="banner-slider owl-carousel owl-theme">
                    @foreach ($bannerSliders as $slider)
                        <div class="banner-slider-item">
                            <a href="{{ $slider->data_values->link ?? '#' }}" class="d-inline-block w-100">
                                <img class="w-100 h-auto"
                                     src="{{ frontendImage('lgbtq_banner', $slider->data_values->slider, '1584x1000') }}"
                                     alt="@lang('LGBTQ+ Banner Image')">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Mobile Slider --}}
            <div class="mobile-slider d-md-none">
                <div class="banner-slider owl-carousel owl-theme">
                    @foreach ($bannerSliders as $slider)
                        @if(!empty($slider->data_values->mobile_slider))
                        <div class="banner-slider-item">
                            <a href="{{ $slider->data_values->link ?? '#' }}" class="d-inline-block w-100">
                                <img class="w-100 h-auto"
                                     src="{{ frontendImage('lgbtq_banner', $slider->data_values->mobile_slider, '425x643') }}"
                                     alt="@lang('LGBTQ+ Banner Image')">
                            </a>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- No banner categories for LGBTQ+ page unless specifically requested --}}
            {{-- @include('Template::partials.banner_categories') --}}

            <!-- Left and Right Buttons -->
            <button class="custom-banner-nav left-nav">&lt;</button>
            <button class="custom-banner-nav right-nav">&gt;</button>
        </div>
    </div>
</div>

@push('style-lib')
   <link rel="stylesheet" href="{{ asset($activeTemplateTrue. 'css/banner.css') }}">
@endpush

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize desktop slider
        var desktopSlider = document.querySelector('.desktop-slider .banner-slider');
        if(desktopSlider && $(desktopSlider).hasClass('owl-carousel')) {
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

        // Initialize mobile slider
        var mobileSlider = document.querySelector('.mobile-slider .banner-slider');
        if(mobileSlider && $(mobileSlider).hasClass('owl-carousel')) {
            var owlMobile = $(mobileSlider).owlCarousel({
                items: 1,
                loop: true,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true
            });

            // Use same navigation buttons for both sliders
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

<style>
    .overflow-hidden {
        overflow: hidden !important;
        padding: 0px 23px;
    }

    /* Hide desktop slider on mobile and vice versa */
    .desktop-slider {
        display: block;
    }
    .mobile-slider {
        display: none;
    }

    @media (max-width: 767px) {
        .desktop-slider {
            display: none;
        }
        .mobile-slider {
            display: block;
        }
    }
</style>