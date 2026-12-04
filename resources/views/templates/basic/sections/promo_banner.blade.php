@php
    $promoImages = $data->images()->get();
@endphp

@if ($promoImages->count() > 0)
<div class="site-section my-60 pt-3">
    <div class="container">
        <div class="row gy-3 gx-3 justify-content-center">
            @php
                // Determine column size and file paths
                if ($promoImages->count() == 1) {
                    $class = 'col-12 single-banner-item';
                    $size = getFileSize('singlePromoBanner');
                    $path = getFilePath('singlePromoBanner');
                } elseif ($promoImages->count() == 2) {
                    // Desktop: col-6 (side by side), Mobile: col-12 (stacked)
                    $class = 'col-12 col-md-6 double-banner-item';
                    $size = getFileSize('doublePromoBanner');
                    $path = getFilePath('doublePromoBanner');
                } else {
                    // Desktop: col-4 (three columns), Mobile: col-12 (stacked)
                    $class = 'col-12 col-md-4 triple-banner-item';
                    $size = getFileSize('triplePromoBanner');
                    $path = getFilePath('triplePromoBanner');
                }
            @endphp

            @foreach ($promoImages as $index => $promoImage)
            <div class="{{ $class }}">
                <a href="{{ $promoImage->link ?? 'javascript:void(0)' }}" 
                   class="d-block overlay-effects rounded--5 slide-in"
                   style="--slide-direction: {{ $index % 2 == 0 ? 'left' : 'right' }}">
                    <img src="{{ str_starts_with((string) $promoImage->image, 'assets/') ? getImage($promoImage->image) : getImage($path . '/' . $promoImage->image, $size) }}" 
                         class="w-100 promo-image" alt="Promo Banner {{ $index + 1 }}">
                </a>
            </div>
            @endforeach

        </div>
    </div>
</div>
@endif

@push('style')
<style>
/* Slide-in animation */
.slide-in {
    opacity: 0;
    transform: translateX(var(--slide-start, 50px));
    transition: transform 0.8s ease-out, opacity 0.8s ease-out;
}

/* Left or right start based on --slide-direction */
.slide-in[style*="left"] {
    --slide-start: -50px;
}
.slide-in[style*="right"] {
    --slide-start: 50px;
}

.slide-in.visible {
    opacity: 1;
    transform: translateX(0);
}

/* Desktop view - natural height, side by side */
.promo-image {
    width: 100%;
    height: auto;
}

/* Mobile view - for ALL banners */
@media (max-width: 767px) {
    /* Single banner */
    .single-banner-item .overlay-effects img {
        width: 100%;
        height: 150px !important;
        transform: scale(1);
        transition: 1.4s ease-in-out;
    }
    
    /* Double banner */
    .double-banner-item .overlay-effects img {
        width: 100%;
        height: 210px !important;
        transform: scale(1);
        transition: 1.4s ease-in-out;
    }
    
    /* Triple banner - same height as double banner */
    .triple-banner-item .overlay-effects img {
        width: 100%;
        height: 300px !important;
        transform: scale(1);
        transition: 1.4s ease-in-out;
    }
    
    /* Make ALL banners stack vertically on mobile */
    .single-banner-item,
    .double-banner-item,
    .triple-banner-item {
        width: 100% !important;
        flex: 0 0 100%;
        max-width: 100%;
    }
    .site-section{
        margin:0px !important;
    }
    .site-section{
        margin:0px !important;
    }
}
    .site-section{
        margin-bottom:10px !important;
    }
    .site-section{
        margin-top:0px !important;
    }
    /*.site-section{*/
    /*    margin:0px !important;*/
    /*}*/
</style>
@endpush

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const promoItems = document.querySelectorAll('.slide-in');

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    promoItems.forEach(item => observer.observe(item));
});
</script>
@endpush