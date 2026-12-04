@php
    $sliders = getContent('video_slider.element', false, null, true);
@endphp

@if($sliders->count())
<div class="container-fluid video-slider-container p-0 mb-60">
    <div class="video-slider owl-carousel owl-theme">
        @foreach ($sliders as $slider)
            <div class="video-slider-item">
                @if($slider->data_values->video)
                    <video class="w-100" controls>
                        <source src="{{ asset('assets/videos/frontend/video_slider/' . $slider->data_values->video) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @elseif($slider->data_values->link)
                    <a href="{{ $slider->data_values->link }}" class="d-inline-block w-100">
                        <img class="w-100 h-auto" src="{{ frontendImage('banner', $slider->data_values->slider, '1584x800') }}" alt="@lang('Video Slider Image')">
                    </a>
                @endif
            </div>
        @endforeach
    </div>
</div>

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('.video-slider').owlCarousel({
            items: 1,
            loop: true,
            nav: false,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true
        });
    });
</script>
@endpush
@endif
