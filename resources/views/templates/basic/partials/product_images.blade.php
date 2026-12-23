<div class="xzoom-container product-gallery vertical-gallery-layout">
    
    <!-- 1. Main Large Image with Zoom & Badges + Faith-style Prev/Next Arrows -->
    <div class="main-zoom-image-wrapper position-relative">
        <img class="@if ($product->is_downloadable) downloadable_image @else xzoom5 @endif main-zoom-image" id="xzoom-magnific" src="{{ $images->first()?->full_url ?? asset('assets/images/default.png') }}" xoriginal="{{ $images->first()?->full_url }}" alt="{{ $product->name }}" />
        
        @if ($images->count() > 1)
            <button type="button" class="faith-pdp-gal-arrow faith-pdp-gal-arrow--prev" aria-label="Previous image">
                <i class="las la-chevron-left"></i>
            </button>
            <button type="button" class="faith-pdp-gal-arrow faith-pdp-gal-arrow--next" aria-label="Next image">
                <i class="las la-chevron-right"></i>
            </button>
        @endif
        
        <div class="gallery-badge-wrapper position-absolute top-0 start-0 m-3 d-flex flex-column gap-1">
            @if ($product->salePrice() && $product->price > $product->salePrice())
                @php
                    $discountPercent = round((($product->price - $product->salePrice()) / $product->price) * 100);
                @endphp
                <span class="badge bg-danger text-white rounded-pill px-2 py-1 shadow-sm fs-12 fw-semibold">
                    -{{ $discountPercent }}% OFF
                </span>
            @endif
        </div>
    </div>
    
    <div class="d-none">
        @foreach ($images as $image)
            <img class="zoom-image" src="{{ $image->full_url }}" data-zoom-image="{{ $image->full_url }}" alt="{{ $product->name }}">
        @endforeach
    </div>

    <!-- 2. Thumbnails (Vertical on desktop, horizontal scroll on mobile) -->
    <div class="xzoom-thumbs vertical-thumbnails">
        <div class="d-flex flex-row flex-lg-column gap-2 thumbnail-slider-track">
            @foreach ($images as $image)
                <a href="{{ $image->full_url }}" class="media-item-nav @if($loop->first) active @endif" data-media_id="{{ $image->id }}">
                    <img class="@if ($product->is_downloadable) downloadable_gallery @else xzoom-gallery5 @endif" src="{{ $image->full_url }}" xpreview="{{ $image->full_url }}" alt="thumbnail">
                </a>
            @endforeach
        </div>
    </div>

</div>

{{-- Mobile Fullscreen Swipeable Image Lightbox --}}
<div id="tsbImgLightbox" role="dialog" aria-modal="true" aria-label="@lang('Product Image Viewer')" style="display:none;position:fixed;inset:0;z-index:99999;background:rgba(12,8,10,0.96);align-items:center;justify-content:center;flex-direction:column;touch-action:pan-y;">
    <button type="button" id="tsbLbClose" aria-label="@lang('Close')" style="position:absolute;top:16px;right:16px;width:40px;height:40px;border-radius:999px;border:1px solid rgba(255,255,255,0.22);background:rgba(255,255,255,0.12);color:#fff;font-size:22px;line-height:1;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:3;">&times;</button>
    <div id="tsbLbCounter" style="position:absolute;top:24px;left:20px;color:rgba(255,255,255,0.85);font-size:13px;font-weight:600;letter-spacing:.03em;z-index:3;"></div>
    <button type="button" id="tsbLbPrev" aria-label="@lang('Previous image')" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);width:40px;height:40px;border-radius:999px;border:1px solid rgba(255,255,255,0.22);background:rgba(255,255,255,0.12);color:#fff;font-size:20px;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:3;"><i class="las la-chevron-left"></i></button>
    <img id="tsbLbImg" src="" alt="{{ $product->name }}" style="max-width:94vw;max-height:82vh;object-fit:contain;border-radius:8px;user-select:none;-webkit-user-drag:none;">
    <button type="button" id="tsbLbNext" aria-label="@lang('Next image')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);width:40px;height:40px;border-radius:999px;border:1px solid rgba(255,255,255,0.22);background:rgba(255,255,255,0.12);color:#fff;font-size:20px;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:3;"><i class="las la-chevron-right"></i></button>
</div>

<script>
(function () {
    var wrapper = document.querySelector('.main-zoom-image-wrapper');
    var mainImg = document.getElementById('xzoom-magnific');
    if (!wrapper || !mainImg) return;

    // 1. Desktop Hover Zoom (cursor-following, smooth easing)
    wrapper.style.overflow = 'hidden';
    mainImg.style.willChange = 'transform';
    mainImg.style.transition = 'transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), transform-origin 0.15s ease-out';
    mainImg.style.cursor = window.innerWidth >= 992 ? 'zoom-in' : 'pointer';

    wrapper.addEventListener('mousemove', function (e) {
        if (window.innerWidth < 992) return;
        var rect = wrapper.getBoundingClientRect();
        var x = ((e.clientX - rect.left) / rect.width) * 100;
        var y = ((e.clientY - rect.top) / rect.height) * 100;
        mainImg.style.transformOrigin = x + '% ' + y + '%';
        mainImg.style.transform = 'scale(2)';
    });

    wrapper.addEventListener('mouseleave', function () {
        if (window.innerWidth < 992) return;
        mainImg.style.transform = 'scale(1)';
        mainImg.style.transformOrigin = 'center center';
    });

    // 2. Mobile Fullscreen Lightbox + Swipe
    var lb = document.getElementById('tsbImgLightbox');
    var lbImg = document.getElementById('tsbLbImg');
    var lbCounter = document.getElementById('tsbLbCounter');
    var lbClose = document.getElementById('tsbLbClose');
    var lbPrev = document.getElementById('tsbLbPrev');
    var lbNext = document.getElementById('tsbLbNext');
    if (!lb || !lbImg) return;

    function getGalleryUrls() {
        var links = document.querySelectorAll('.vertical-thumbnails .media-item-nav');
        var urls = [];
        links.forEach(function (a) {
            var href = a.getAttribute('href');
            if (href) urls.push(href);
        });
        if (!urls.length && mainImg.src) urls.push(mainImg.src);
        return urls;
    }

    var urls = [];
    var currentIdx = 0;

    function showSlide(idx) {
        if (!urls.length) return;
        currentIdx = (idx + urls.length) % urls.length;
        lbImg.src = urls[currentIdx];
        lbCounter.textContent = (currentIdx + 1) + ' / ' + urls.length;
        var multi = urls.length > 1;
        lbPrev.style.display = multi ? 'flex' : 'none';
        lbNext.style.display = multi ? 'flex' : 'none';
    }

    function openLightbox() {
        urls = getGalleryUrls();
        var activeSrc = mainImg.getAttribute('src') || mainImg.src;
        var found = urls.indexOf(activeSrc);
        showSlide(found >= 0 ? found : 0);
        lb.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lb.style.display = 'none';
        document.body.style.overflow = '';
    }

    mainImg.addEventListener('click', function () {
        if (window.innerWidth < 992) {
            openLightbox();
        }
    });

    lbClose.addEventListener('click', closeLightbox);
    lb.addEventListener('click', function (e) {
        if (e.target === lb) closeLightbox();
    });
    lbPrev.addEventListener('click', function (e) {
        e.stopPropagation();
        showSlide(currentIdx - 1);
    });
    lbNext.addEventListener('click', function (e) {
        e.stopPropagation();
        showSlide(currentIdx + 1);
    });

    document.addEventListener('keydown', function (e) {
        if (lb.style.display !== 'flex') return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') showSlide(currentIdx - 1);
        if (e.key === 'ArrowRight') showSlide(currentIdx + 1);
    });

    // Touch swipe left/right inside lightbox
    var touchStartX = 0;
    lb.addEventListener('touchstart', function (e) {
        if (e.changedTouches && e.changedTouches.length) {
            touchStartX = e.changedTouches[0].clientX;
        }
    }, { passive: true });
    lb.addEventListener('touchend', function (e) {
        if (!e.changedTouches || !e.changedTouches.length) return;
        var diff = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(diff) > 45) {
            showSlide(diff < 0 ? currentIdx + 1 : currentIdx - 1);
        }
    }, { passive: true });
})();
</script>