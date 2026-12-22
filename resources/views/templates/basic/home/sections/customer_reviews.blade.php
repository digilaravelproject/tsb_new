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

    @media (max-width: 767px) {
        .tsb-v2-reviews {
            padding: 16px 0 10px;
        }
    }
</style>

@php
    $rcData = $homeReviewsConfig ?? \App\Support\HomePageSettings::reviewsConfig();
    $rcHeading = trim((string) ($rcData['heading'] ?? 'Customer'));
    $rcAccent = trim((string) ($rcData['heading_accent'] ?? 'Reviews'));
    $rcSub = trim((string) ($rcData['subtitle'] ?? ''));
    $displayTestis = collect($rcData['items'] ?? []);
    if ($displayTestis->isEmpty() && isset($testimonialElements) && $testimonialElements->count() > 0) {
        $displayTestis = $testimonialElements;
    }
    if ($displayTestis->isEmpty()) {
        $displayTestis = collect(\App\Support\HomePageSettings::defaultReviews());
    }
@endphp

<section class="tsb-v2-reviews faith-rev-section">
    <div class="container">
        <div class="faith-rev-header">
            <h2 class="faith-rev-title">
                {{ $rcHeading }}@if($rcAccent !== '') <span class="faith-rev-lime">{{ $rcAccent }}</span>@endif
            </h2>
            @if($rcSub !== '')
                <p class="faith-rev-sub">{{ $rcSub }}</p>
            @endif
        </div>
    </div>

    <div class="swiper faithReviewsSwiper">
        <div class="swiper-wrapper">
            @foreach ($displayTestis as $testi)
                @php
                    $tName = is_array($testi) ? ($testi['name'] ?? '') : @$testi->data_values->name;
                    $tDesignation = is_array($testi) ? ($testi['designation'] ?? 'Verified buyer') : (@$testi->data_values->designation ?: 'Verified buyer');
                    $tText = is_array($testi) ? ($testi['text'] ?? '') : @$testi->data_values->testimonial_text;
                    $tRating = is_array($testi) ? max(1, min(5, (int) ($testi['rating'] ?? 5))) : 5;

                    $parts = explode(' ', trim($tName ?: 'Client'));
                    $initials = count($parts) >= 2
                        ? strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1))
                        : strtoupper(substr($parts[0], 0, 2));
                @endphp
                <div class="swiper-slide">
                    <div class="faith-rev-card">
                        <span class="faith-rev-watermark" aria-hidden="true">&#8221;</span>
                        <div class="faith-rev-stars">{!! str_repeat('&#9733;', $tRating) !!}{!! str_repeat('&#9734;', 5 - $tRating) !!}</div>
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
