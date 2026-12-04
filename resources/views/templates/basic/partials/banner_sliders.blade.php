@php
    $sliders = getContent('banner.element');
@endphp

@if (!blank($sliders))
    <section class="full-banner">
        <div class="banner-slider owl-theme owl-carousel">
            @foreach ($sliders as $slider)
                <div class="slide-item">
                    <a href="{{ @$slider->data_values->link }}" class="d-block">
                        <img src="{{ frontendImage('banner', @$slider->data_values->slider, '1584x800') }}" alt="slider-image">
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endif

@push('script')
<script>
    (function($) {
        "use strict";
        $(".banner-slider").owlCarousel({
            items: 1,
            loop: true,
            autoplay: true,
            autoplayTimeout: 4000,
            nav: false,
            dots: false,
            animateOut: 'fadeOut'
        });
    })(jQuery);
</script>
@endpush
