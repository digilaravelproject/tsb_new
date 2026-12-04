@php
    $testimonialContent = getContent('testimonials.content', true);
    $testimonialElements = getContent('testimonials.element', false, null, true);
@endphp

@if ($testimonialContent)
    <div class="site-section my-60">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-header text-center">
                        <h2 class="section-header__title">{{ __(@$testimonialContent->data_values->title) }}</h2>
                        <p class="section-header__subtitle">{{ __(@$testimonialContent->data_values->subtitle) }}</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="testimonial-slider owl-carousel">
                        @foreach ($testimonialElements as $testimonial)
                            <div class="testimonial-item">
    <div class="testimonial-item__wrapper">
        <!-- Left: Avatar -->
        <div class="testimonial-item__avatar">
            <img src="{{ getImage('assets/images/frontend/testimonials/' . @$testimonial->data_values->avatar, '120x120') }}" alt="avatar">
        </div>

        <!-- Right: Content -->
        <div class="testimonial-item__content">
            <h6 class="name">{{ __(@$testimonial->data_values->name) }}</h6>
            <span class="designation">{{ __(@$testimonial->data_values->designation) }}</span>
            <p class="testimonial-item__desc">{{ __(@$testimonial->data_values->testimonial_text) }}</p>
        </div>
    </div>
</div>

                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
