<!-- ==========================================================================
     12. PROMOTIONAL PRODUCT OFFER BANNER (HAUTE COUTURE EDITORIAL - ADMIN MANAGEABLE)
     Inspired by Life Shine, Swiss Beauty & Luvlette Luxe Lingerie Banners
     ========================================================================== -->
@php
    $homeOfferBanner = $offerBanner ?? \App\Models\Banner::placement('home_offer')->active()->ordered()->first();
    $fallbackOfferImg = file_exists(public_path('assets/images/offer_banner/home_offer_banner.jpg'))
        ? asset('assets/images/offer_banner/home_offer_banner.jpg')
        : null;

    $offerDesktopImg = !empty($homeOfferBanner?->desktop_image)
        ? asset($homeOfferBanner->desktop_image)
        : $fallbackOfferImg;
    $offerMobileImg = !empty($homeOfferBanner?->mobile_image)
        ? asset($homeOfferBanner->mobile_image)
        : $offerDesktopImg;

    $offerHeading = $homeOfferBanner?->title ?: 'Special Offer';
    $offerBtnLink = $homeOfferBanner?->link ?: route('product.all');
    $offerWidth = $homeOfferBanner?->width ?: '100%';
    // HEIGHT IS LOCKED TO HERO SECTION — not configurable via admin
@endphp

@if ($offerDesktopImg)
<section class="tsb-promo-offer-section tsb-hero-section faith-hero-wrap px-0" style="width: 100%; overflow: hidden; margin-top: 0 !important; padding: 0 !important;">
    <div class="tsb-offer-full-graphic-banner" style="border-radius: 0 !important; border: none !important; box-shadow: none !important; margin: 0 auto !important; width: {{ $offerWidth }}; max-width: 100%; height: 100%;">
        <a href="{{ $offerBtnLink }}" class="d-block w-100 h-100 position-relative tsb-offer-artwork-link">
            <picture>
                @if ($offerMobileImg)
                    <source media="(max-width: 767px)" srcset="{{ $offerMobileImg }}">
                @endif
                <img src="{{ $offerDesktopImg }}" 
                     alt="{{ $offerHeading }}" 
                     width="2400" height="1200"
                     loading="eager" 
                     fetchpriority="high"
                     class="tsb-hero-img faith-slide-img w-100 h-100"
                     style="object-fit: cover; object-position: center 20%;">
            </picture>
        </a>
    </div>
</section>
@endif

