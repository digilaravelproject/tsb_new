{{-- Professional Testimonials Section for LGBTQ Page --}}
@php
    $testimonialContent = getContent('lgbtq_testimonials.content', true);
    $testimonialElements = getContent('lgbtq_testimonials.element', false, null, true);
@endphp

@if ($testimonialContent && $testimonialElements->count() > 0)
<section class="testimonial-section pb-5" style="background-color:#f9f9f9;">
    <div class="container pb-5">
        {{-- Section Header --}}
        <div class="text-center mb-5 pt-5">
            <h1 class="fw-bold" style="color:#774b46;">{{ __(@$testimonialContent->data_values->title) }}</h1>
            <p class="text-muted fs-5">{{ __(@$testimonialContent->data_values->subtitle) }}</p>
        </div>

        {{-- Testimonials Carousel --}}
        <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-touch="true">
    <div class="carousel-inner">
        @php $chunkedTestimonials = $testimonialElements->chunk(3); @endphp
        @foreach($chunkedTestimonials as $index => $testimonialChunk)
        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
            <div class="row g-4 justify-content-center">
                @foreach($testimonialChunk as $testimonial)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm p-3 zoom-card">
                        <div class="d-flex align-items-start">
                            {{-- Left: Image --}}
                            <img src="{{ getImage('assets/images/frontend/lgbtq_testimonials/' . @$testimonial->data_values->avatar, '120x120') }}" 
                                 alt="avatar" class=" flex-shrink-0 me-3" width="120" height="120"style="border-radius:8px;">

                           {{-- Right: Content --}}
                            <div>
                                <h6 class="mb-1">{{ __(@$testimonial->data_values->name) }}</h6>
                                <small class="text-muted d-block mb-2">{{ __(@$testimonial->data_values->designation) }}</small>
                                @php
                                    $fullText = __(@$testimonial->data_values->testimonial_text);
                                    $words = explode(' ', $fullText);
                                    $shortText = count($words) > 15 ? implode(' ', array_slice($words, 0, 15)) . '...' : $fullText;
                                @endphp
                                <p class="text-muted mb-0 testimonial-text" data-full="{{ $fullText }}">
                                    {{ $shortText }}
                                    @if(count($words) > 15)
                                        <span class="read-more" style="cursor:pointer;color: #774b46; font-weight:500;">Read more</span>
                                    @endif
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    {{-- Carousel Arrows --}}
    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.testimonial-text .read-more').forEach(function(el) {
        el.addEventListener('click', function() {
            let parent = this.parentElement;
            parent.textContent = parent.getAttribute('data-full'); // Show full text
        });
    });
});
</script>

@push('style')
<style>

/* --- Extra Smooth & Slow Zoom on Hover --- */
.zoom-card {
    transition: transform 1.2s ease-in-out, box-shadow 1.2s ease-in-out;
    will-change: transform;
}
.zoom-card:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

/* Optional: Slow zoom on image too */
.zoom-card img {
    transition: transform 1.2s ease-in-out;
}
.zoom-card:hover img {
    transform: scale(1.08);
}

/* Carousel Arrow Styles */
.carousel-control-prev, .carousel-control-next {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.9;
    border: none;
}
.carousel-control-prev { left: -25px; }
.carousel-control-next { right: -25px; }
.carousel-control-prev:hover, .carousel-control-next:hover { 
    opacity: 1;
}

.carousel-control-prev-icon, .carousel-control-next-icon {
    background-image: none;
    position: relative;
}
.carousel-control-prev-icon:after {
    content: '‹';
    font-size: 49px;
    font-weight: 400;
    color: #d09c49;
    line-height: 1;
}
.carousel-control-next-icon:after {
    content: '›';
    font-size: 49px;
    font-weight: 400;
    color: #d09c49;
    line-height: 1;
}

.carousel-item {
    transition: transform .5s ease-in-out;
}

/* Hide arrows on mobile */
@media (max-width: 768px) {
    .carousel-control-prev, .carousel-control-next { 
        display: none; 
    }
}
</style>
@endpush



@else
<div class="container pb-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color:#774b46;">No LGBTQ Testimonials Found</h1>
        <p class="text-muted fs-5">Please add testimonials for the LGBTQ section in the admin panel.</p>
    </div>
</div>
@endif
