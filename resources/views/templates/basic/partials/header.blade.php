@php
    $bannerContent = getContent('banner.content', true);
    $announcementText = @$bannerContent->data_values->announcement_text ?: 'Free shipping on orders over ₹1499';
    $isHome = request()->routeIs('home');
    $isOverlayHeader = $isHome || request()->routeIs('product.all', 'product.by.category', 'product.by.brand');
@endphp

<!-- ==========================================================================
     1. TOP ANNOUNCEMENT BAR (DARK #0B0D14 - FAITH DEMO STYLE)
     ========================================================================== -->
<div class="faith-topbar" aria-label="Store Announcements">
    <div class="container-fluid px-3 px-md-4 px-xl-5">
        <div class="faith-topbar-inner">
            <!-- Left: Social Icons -->
            <div class="faith-topbar-social d-none d-md-flex align-items-center gap-3">
                <a href="#" aria-label="Facebook" class="faith-social-link"><i class="lab la-facebook-f"></i></a>
                <a href="#" aria-label="Instagram" class="faith-social-link"><i class="lab la-instagram"></i></a>
                <a href="#" aria-label="YouTube" class="faith-social-link"><i class="lab la-youtube"></i></a>
            </div>

            <!-- Center: Announcement + Details Pill -->
            <div class="faith-topbar-center">
                <span class="faith-topbar-text">{{ __($announcementText) }}</span>
                <a href="{{ route('product.all') }}" class="faith-details-pill">
                    <span>&raquo;</span> Details
                </a>
            </div>

            <!-- Right: Support / Packaging -->
            <div class="faith-topbar-right d-none d-md-flex align-items-center">
                <span class="faith-topbar-phone">100% Discreet Packaging</span>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     2. MAIN OVERLAY HEADER + FULL-WIDTH MEGA MENU (FAITH DEMO STYLE)
     ========================================================================== -->
<header class="faith-header {{ $isOverlayHeader ? 'faith-header--overlay' : 'faith-header--solid' }}" id="tsbMainHeader">
    <div class="container-fluid px-3 px-md-4 px-xl-5">
        <div class="faith-header-grid">

            <!-- Left: Mobile Menu Button + Brand Logo -->
            <div class="faith-col-left">
                <button type="button" class="faith-mobile-btn primary-menu-button d-xl-none" aria-label="Open Navigation Menu" title="Open Menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>

                <a href="{{ route('home') }}" class="faith-brand-link faith-brand-logo-swap" aria-label="{{ gs('site_name') }}">
                    <img src="{{ siteLogo('light') }}?v={{ time() }}" alt="{{ gs('site_name') }}" class="faith-logo-img faith-logo-img--light" onerror="this.onerror=null; this.src='{{ siteLogo() }}';">
                    <img src="{{ siteLogo('dark') }}?v={{ time() }}" alt="{{ gs('site_name') }}" class="faith-logo-img faith-logo-img--dark" onerror="this.onerror=null; this.src='{{ siteLogo() }}';">
                </a>
                <style>
                    .faith-brand-logo-swap {
                        display: inline-grid !important;
                        align-items: center;
                        position: relative;
                    }
                    .faith-brand-logo-swap .faith-logo-img {
                        grid-area: 1 / 1;
                        transition: opacity 0.38s cubic-bezier(0.22, 1, 0.36, 1), transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
                        will-change: opacity, transform;
                    }
                    /* Default (overlay before scroll): show Light logo */
                    #tsbMainHeader.faith-header--overlay:not(.is-scrolled):not(.is-megamenu-open) .faith-logo-img--light {
                        opacity: 1;
                        transform: translateY(0) scale(1);
                        pointer-events: auto;
                    }
                    #tsbMainHeader.faith-header--overlay:not(.is-scrolled):not(.is-megamenu-open) .faith-logo-img--dark {
                        opacity: 0;
                        transform: translateY(4px) scale(0.97);
                        pointer-events: none;
                    }
                    /* Scrolled, megamenu open, or solid white header: show Dark logo */
                    #tsbMainHeader.is-scrolled .faith-logo-img--light,
                    #tsbMainHeader.is-megamenu-open .faith-logo-img--light,
                    #tsbMainHeader.faith-header--solid .faith-logo-img--light {
                        opacity: 0;
                        transform: translateY(-4px) scale(0.97);
                        pointer-events: none;
                    }
                    #tsbMainHeader.is-scrolled .faith-logo-img--dark,
                    #tsbMainHeader.is-megamenu-open .faith-logo-img--dark,
                    #tsbMainHeader.faith-header--solid .faith-logo-img--dark {
                        opacity: 1;
                        transform: translateY(0) scale(1);
                        pointer-events: auto;
                    }
                </style>
            </div>

            <!-- Center: Clean Single-Row Navigation (Dynamic via Admin Settings) -->
            @php
                $dynamicNavItems = \App\Support\NavigationSettings::navMenuItems();
                $dynamicMegaCols = \App\Support\NavigationSettings::megaMenuColumns();
                $dynamicMegaPromo = \App\Support\NavigationSettings::megaMenuPromo();
                $currentPath = '/'.ltrim(request()->path(), '/');
            @endphp
            <nav class="faith-nav d-none d-xl-flex" aria-label="Main Navigation">
                <ul class="faith-nav-list">
                    @foreach($dynamicNavItems as $navItem)
                        @if(! empty($navItem['enabled']))
                            @php
                                $navUrl = $navItem['url'] ?? '/';
                                $isActiveNav = ($navUrl === '/' && $isHome) || ($navUrl !== '/' && $navUrl === $currentPath);
                                $hasMega = ! empty($navItem['has_megamenu']);
                            @endphp
                            @if($hasMega)
                                <li class="faith-nav-item faith-has-megamenu" id="faithShopMenuTrigger">
                                    <a href="{{ $navUrl }}" class="faith-nav-link faith-shop-pill-trigger {{ $isActiveNav ? 'is-active' : '' }}">
                                        {{ $navItem['label'] }} <svg class="faith-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                    </a>

                                    <!-- Full-Width Mega Menu -->
                                    <div class="faith-megamenu" id="faithShopMegaMenu">
                                        <div class="container-fluid px-4 px-xl-5">
                                            <div class="faith-megamenu-grid">
                                                @foreach($dynamicMegaCols as $megaCol)
                                                    @if(! empty($megaCol['enabled']))
                                                        <div class="faith-megamenu-col">
                                                            @if(! empty($megaCol['title']))
                                                                <h6 class="faith-megamenu-title">{{ $megaCol['title'] }}</h6>
                                                            @endif
                                                            @foreach(($megaCol['links'] ?? []) as $megaLink)
                                                                @if(! empty($megaLink['enabled']))
                                                                    <a href="{{ $megaLink['url'] ?? '/' }}" class="faith-megamenu-link">
                                                                        {{ $megaLink['label'] }}
                                                                        @if(! empty($megaLink['badge']))
                                                                            <span class="{{ \App\Support\NavigationSettings::badgeClass($megaLink['badge']) }}">{{ ucfirst($megaLink['badge']) }}</span>
                                                                        @endif
                                                                    </a>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                @endforeach

                                                <div class="faith-megamenu-featured">
                                                    <h6 class="faith-megamenu-title">{{ $dynamicMegaPromo['title'] }}</h6>
                                                    <a href="{{ $dynamicMegaPromo['cta_url'] }}" class="faith-megamenu-card">
                                                        <img src="{{ $dynamicMegaPromo['image_url'] }}" alt="{{ $dynamicMegaPromo['title'] }}" class="faith-megamenu-img" loading="lazy">
                                                    </a>
                                                    @if($dynamicMegaPromo['desc'] !== '')
                                                        <p class="faith-megamenu-desc">{{ $dynamicMegaPromo['desc'] }}</p>
                                                    @endif
                                                    <a href="{{ $dynamicMegaPromo['cta_url'] }}" class="faith-megamenu-cta">{{ $dynamicMegaPromo['cta_text'] }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @else
                                <li class="faith-nav-item">
                                    <a href="{{ $navUrl }}" class="faith-nav-link {{ $isActiveNav ? 'is-active' : '' }}">{{ $navItem['label'] }}</a>
                                </li>
                            @endif
                        @endif
                    @endforeach
                </ul>
            </nav>

            <!-- Right: Search, Account, Wishlist, Bag -->
            <div class="faith-col-right">
                <button type="button" class="faith-icon-btn" id="faithSearchOpenBtn" aria-label="Search" title="Search">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </button>

                @auth
                    <a href="{{ route('user.home') }}" class="faith-icon-btn" title="My Account">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                @else
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#loginModal" class="faith-icon-btn" title="Sign In">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                @endauth

                @if (gs('product_wishlist'))
                    <a href="javascript:void(0)" class="faith-icon-btn wish-button position-relative d-none d-sm-inline-flex" title="Wishlist">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        <span class="faith-badge-dot wishlist-count d-none">0</span>
                    </a>
                @endif

                <a href="javascript:void(0)" class="faith-icon-btn cart-button position-relative" title="Shopping Bag">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="faith-badge-dot cart-count cartItemCount d-none">0</span>
                </a>
            </div>

        </div>
    </div>
</header>

<!-- ==========================================================================
     3. FULL-SCREEN SEARCH OVERLAY (FAITH DEMO STYLE)
     ========================================================================== -->
@php
    $recommendedProducts = App\Models\Product::published()->latest()->take(5)->get();
@endphp
<div class="faith-search-overlay" id="faithSearchOverlay" aria-hidden="true">
    <div class="container-fluid px-3 px-md-5 py-4">
        <div class="d-flex justify-content-end mb-3">
            <button type="button" class="faith-search-close" id="faithSearchCloseBtn" aria-label="Close Search">&times;</button>
        </div>

        <div class="faith-search-container">
            <form action="{{ route('product.all') }}" method="GET" class="faith-search-pill-form" id="faithSearchForm">
                <input type="hidden" name="category" id="faithSearchCatValue" value="">
                <div class="faith-custom-cat" id="faithCustomCat">
                    <button type="button" class="faith-custom-cat-btn" id="faithCustomCatBtn" aria-expanded="false">
                        <span id="faithCustomCatLabel">All categories</span>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="faith-custom-cat-menu" id="faithCustomCatMenu">
                        <button type="button" class="faith-custom-cat-opt is-selected" data-val="">All categories</button>
                        <button type="button" class="faith-custom-cat-opt" data-val="bras">Bras</button>
                        <button type="button" class="faith-custom-cat-opt" data-val="panties">Panties</button>
                        <button type="button" class="faith-custom-cat-opt" data-val="iintimate-wear1">Nightwear</button>
                        <button type="button" class="faith-custom-cat-opt" data-val="shape-wear">Shapewear</button>
                        <button type="button" class="faith-custom-cat-opt" data-val="swim-wear">Swimwear</button>
                        <button type="button" class="faith-custom-cat-opt" data-val="active-wear">Activewear</button>
                        <button type="button" class="faith-custom-cat-opt" data-val="prothesis">Prothesis</button>
                    </div>
                </div>
                <span class="faith-search-divider"></span>
                <input type="text" name="search" id="faithSearchInput" class="faith-search-field" placeholder="Search bras, panties, nightwear..." value="{{ request()->search }}" autocomplete="off">
                <button type="submit" class="faith-search-go" aria-label="Submit Search">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </button>
            </form>

            <!-- Suggested Searches -->
            <div class="faith-suggested-row">
                <span class="faith-suggested-label">Suggested searches</span>
                <div class="faith-suggested-chips">
                    <a href="{{ route('product.all', ['search' => 'bra']) }}" class="faith-chip">Bras</a>
                    <a href="{{ route('product.all', ['search' => 'panty']) }}" class="faith-chip">Panties</a>
                    <a href="{{ route('product.all', ['search' => 'nightwear']) }}" class="faith-chip">Nightwear</a>
                    <a href="{{ route('product.all', ['search' => 'shapewear']) }}" class="faith-chip">Shapewear</a>
                    <a href="{{ route('product.all', ['search' => 'swimwear']) }}" class="faith-chip">Swimwear</a>
                </div>
            </div>

            <!-- Recommended Products -->
            @if($recommendedProducts->count())
                <div class="faith-rec-section">
                    <div class="faith-rec-heading">
                        <span class="faith-rec-underline">Recommended</span> products
                    </div>
                    <div class="faith-rec-grid">
                        @foreach($recommendedProducts as $recProduct)
                            @php
                                $saleP = $recProduct->salePrice();
                                $regP  = $recProduct->regular_price;
                                $avgRating = round($recProduct->reviews()->avg('rating') ?? 5, 1);
                                $revCount  = $recProduct->reviews()->count();
                            @endphp
                            <div class="faith-rec-card">
                                <a href="{{ $recProduct->link() }}" class="faith-rec-img-wrap d-block">
                                    @if($saleP < $regP)
                                        <span class="faith-rec-badge">Sale</span>
                                    @endif
                                    <img src="{{ $recProduct->mainImage() }}" alt="{{ $recProduct->name }}" class="faith-rec-img" loading="lazy">
                                </a>

                                <div class="faith-rec-meta-row">
                                    <div class="faith-rec-swatches">
                                        <span class="faith-swatch is-active" style="background:#0B0D14;"></span>
                                        <span class="faith-swatch" style="background:#e5d3b3;"></span>
                                        <span class="faith-swatch" style="background:#9ca3af;"></span>
                                    </div>
                                    <a href="{{ $recProduct->link() }}" class="faith-rec-plus-btn" title="View Product" aria-label="View {{ $recProduct->name }}">+</a>
                                </div>

                                <a href="{{ $recProduct->link() }}" class="faith-rec-title d-block">{{ Str::limit($recProduct->name, 42) }}</a>

                                <div class="faith-rec-rating">
                                    <span class="faith-rec-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                    <span class="faith-rec-score">{{ number_format($avgRating > 0 ? $avgRating : 5, 1) }} <span class="faith-rec-count">({{ $revCount > 0 ? $revCount : 3 }})</span></span>
                                </div>

                                <div class="faith-rec-price-row">
                                    <span class="faith-rec-price">{{ showAmount($saleP) }}</span>
                                    @if($saleP < $regP)
                                        <span class="faith-rec-old-price">{{ showAmount($regP) }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('Template::partials.mobile_menu')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const header = document.getElementById('tsbMainHeader');
        const shopTrigger = document.getElementById('faithShopMenuTrigger');
        if (!header) return;

        let lastScrollY = window.scrollY;
        const onScroll = () => {
            const currentY = window.scrollY;
            if (currentY > 40) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }

            if (currentY <= 120) {
                header.classList.remove('is-scroll-hidden');
                lastScrollY = currentY <= 0 ? 0 : currentY;
                return;
            }

            if (currentY - lastScrollY > 12) {
                header.classList.add('is-scroll-hidden');
                lastScrollY = currentY;
            } else if (lastScrollY - currentY > 12) {
                header.classList.remove('is-scroll-hidden');
                lastScrollY = currentY;
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        if (shopTrigger) {
            shopTrigger.addEventListener('mouseenter', () => header.classList.add('is-megamenu-open'));
            shopTrigger.addEventListener('mouseleave', () => header.classList.remove('is-megamenu-open'));
        }

        const searchOpenBtn = document.getElementById('faithSearchOpenBtn');
        const searchCloseBtn = document.getElementById('faithSearchCloseBtn');
        const searchOverlay = document.getElementById('faithSearchOverlay');
        const searchInput = document.getElementById('faithSearchInput');

        const openSearch = () => {
            if (!searchOverlay) return;
            searchOverlay.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            setTimeout(() => searchInput && searchInput.focus(), 120);
        };

        const closeSearch = () => {
            if (!searchOverlay) return;
            searchOverlay.classList.remove('is-open');
            document.body.style.overflow = '';
        };

        if (searchOpenBtn) searchOpenBtn.addEventListener('click', openSearch);
        if (searchCloseBtn) searchCloseBtn.addEventListener('click', closeSearch);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeSearch();
        });

        const catWrap = document.getElementById('faithCustomCat');
        const catBtn = document.getElementById('faithCustomCatBtn');
        const catLabel = document.getElementById('faithCustomCatLabel');
        const catVal = document.getElementById('faithSearchCatValue');
        if (catWrap && catBtn) {
            catBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                catWrap.classList.toggle('is-open');
            });
            catWrap.querySelectorAll('.faith-custom-cat-opt').forEach(opt => {
                opt.addEventListener('click', () => {
                    catWrap.querySelectorAll('.faith-custom-cat-opt').forEach(o => o.classList.remove('is-selected'));
                    opt.classList.add('is-selected');
                    if (catLabel) catLabel.textContent = opt.textContent;
                    if (catVal) catVal.value = opt.dataset.val || '';
                    catWrap.classList.remove('is-open');
                });
            });
            document.addEventListener('click', () => catWrap.classList.remove('is-open'));
        }
    });
</script>
