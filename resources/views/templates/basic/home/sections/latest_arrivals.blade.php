<!-- ==========================================================================
     3. "OUR LATEST ARRIVALS" PRODUCT GRID (MATCHING LUXURY REFERENCE UI)
     ========================================================================== -->
<section class="ola-section">
    <div class="ola-container">
        
        @php
            $dynamicTabCategories = $dynamicTabCategories ?? collect();
            $latestCategoryProducts = $latestCategoryProducts ?? [];
            $laHeadingText = trim((string) ($homeLatestHeading['text'] ?? \App\Models\Setting::getValue('home_latest_heading', 'Our Latest')));
            $laHeadingAccent = trim((string) ($homeLatestHeading['accent'] ?? \App\Models\Setting::getValue('home_latest_heading_accent', 'Arrivals')));
        @endphp

        <!-- Header with Title & Faith-Style Pill Tabs -->
        <div class="ola-header faith-ola-header">
            <h2 class="ola-title">{{ $laHeadingText }}@if($laHeadingAccent !== '') <em>{{ $laHeadingAccent }}</em>@endif</h2>
            <div class="ola-nav-tabs faith-ola-tabs" id="faithOlaTabs" style="max-width: 100%; overflow-x: auto;">
                <span class="faith-tab-slider" id="faithTabSlider" aria-hidden="true"></span>
                <button type="button" class="ola-tab-btn faith-ola-tab active" data-ola-target="#ola-grid-latest">New ({{ $newArrivals->count() }})</button>
                <button type="button" class="ola-tab-btn faith-ola-tab" data-ola-target="#ola-grid-trending">Best Sellers ({{ $bestSellers->count() }})</button>
                @foreach($dynamicTabCategories as $dCat)
                    <button type="button" class="ola-tab-btn faith-ola-tab" data-ola-target="#ola-grid-cat-{{ $dCat->id }}">{{ $dCat->name }} ({{ $dCat->products_count }})</button>
                @endforeach
            </div>
        </div>

        <!-- Tab 1: New in (Swiper Slider) -->
        <div class="ola-grid ola-grid-active faith-slider-panel" id="ola-grid-latest">
            <div class="faith-product-slider-wrap position-relative">
                <div class="swiper faithProductSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($newArrivals as $product)
                            <div class="swiper-slide">
                                @include('Template::partials.faith_product_card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="faith-pslider-arrows">
                    <button type="button" class="faith-pslider-nav faith-pslider-prev" aria-label="Previous">&#8598;</button>
                    <button type="button" class="faith-pslider-nav faith-pslider-next" aria-label="Next">&#8599;</button>
                </div>
            </div>
        </div>

        <!-- Tab 2: Best Sellers (Swiper Slider) -->
        <div class="ola-grid ola-grid-hidden faith-slider-panel" id="ola-grid-trending" style="display: none; opacity: 0;">
            <div class="faith-product-slider-wrap position-relative">
                <div class="swiper faithProductSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($bestSellers as $product)
                            <div class="swiper-slide">
                                @include('Template::partials.faith_product_card', ['product' => $product, 'isBestsellerTab' => true])
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="faith-pslider-arrows">
                    <button type="button" class="faith-pslider-nav faith-pslider-prev" aria-label="Previous">&#8598;</button>
                    <button type="button" class="faith-pslider-nav faith-pslider-next" aria-label="Next">&#8599;</button>
                </div>
            </div>
        </div>

        @foreach($dynamicTabCategories as $dCat)
            @php
                $catProducts = $latestCategoryProducts[$dCat->id] ?? collect();
            @endphp
            <div class="ola-grid ola-grid-hidden faith-slider-panel" id="ola-grid-cat-{{ $dCat->id }}" style="display: none; opacity: 0;">
                <div class="faith-product-slider-wrap position-relative">
                    <div class="swiper faithProductSwiper">
                        <div class="swiper-wrapper">
                            @foreach ($catProducts as $product)
                                <div class="swiper-slide">
                                    @include('Template::partials.faith_product_card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="faith-pslider-arrows">
                        <button type="button" class="faith-pslider-nav faith-pslider-prev" aria-label="Previous">&#8598;</button>
                        <button type="button" class="faith-pslider-nav faith-pslider-next" aria-label="Next">&#8599;</button>
                    </div>
                </div>
            </div>
        @endforeach

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const tabsWrap = document.getElementById('faithOlaTabs');
                const slider = document.getElementById('faithTabSlider');
                const productSwipers = [];

                document.querySelectorAll('.faith-product-slider-wrap').forEach(wrap => {
                    const el = wrap.querySelector('.faithProductSwiper');
                    const prevBtn = wrap.querySelector('.faith-pslider-prev');
                    const nextBtn = wrap.querySelector('.faith-pslider-next');
                    if (el && typeof Swiper !== 'undefined') {
                        const slideCount = el.querySelectorAll('.swiper-slide').length;
                        productSwipers.push(new Swiper(el, {
                            slidesPerView: 1.25,
                            spaceBetween: 14,
                            loop: slideCount >= 6,
                            rewind: slideCount < 6,
                            speed: 650,
                            autoplay: slideCount > 1 ? {
                                delay: 3200,
                                disableOnInteraction: false,
                                pauseOnMouseEnter: true
                            } : false,
                            navigation: { prevEl: prevBtn, nextEl: nextBtn },
                            breakpoints: {
                                576: { slidesPerView: 2.2, spaceBetween: 16 },
                                992: { slidesPerView: 3, spaceBetween: 18 },
                                1200: { slidesPerView: 4, spaceBetween: 20 }
                            }
                        }));
                    }
                });

                if (!tabsWrap || !slider) return;

                const moveSlider = (btn) => {
                    if (!btn) return;
                    slider.style.width = btn.offsetWidth + 'px';
                    slider.style.height = btn.offsetHeight + 'px';
                    slider.style.transform = 'translate3d(' + btn.offsetLeft + 'px, ' + (btn.offsetTop - 6) + 'px, 0)';
                };

                const activeBtn = tabsWrap.querySelector('.faith-ola-tab.active');
                moveSlider(activeBtn);
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(() => moveSlider(tabsWrap.querySelector('.faith-ola-tab.active')));
                }

                tabsWrap.querySelectorAll('.faith-ola-tab').forEach(btn => {
                    btn.addEventListener('click', () => {
                        moveSlider(btn);
                        setTimeout(() => productSwipers.forEach(s => s.update()), 60);
                    });
                });

                window.addEventListener('resize', () => {
                    moveSlider(tabsWrap.querySelector('.faith-ola-tab.active'));
                });
            });
        </script>

    </div>
</section>

