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


@php
    $renderSectionOrder = $homeSectionOrder ?? \App\Support\HomePageSettings::sectionOrder();
    $renderSectionVisibility = $homeSectionVisibility ?? \App\Support\HomePageSettings::sectionVisibility();
@endphp

@foreach($renderSectionOrder as $homeSectionKey)
    @if($renderSectionVisibility[$homeSectionKey] ?? true)
        @includeIf('Template::home.sections.' . $homeSectionKey)
    @endif
@endforeach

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
