@php
    $headerThree = App\Models\Frontend::where('data_keys', 'header_three.content')->first()?->data_values;
    $siteMenu = null;
    if($headerThree && property_exists($headerThree, 'group') && property_exists($headerThree->group, 'links')){
        $siteMenu = $headerThree->group->links;
    }
    $categories = App\Models\Category::whereNull('parent_id')->with('allSubcategories')->get();

    $bannerContent = getContent('banner.content', true);
    $announcementText = @$bannerContent->data_values->announcement_text ?: 'Great Festive Sale! Upto 60% off + extra 12% off on orders above Rs. 1499';
@endphp

<!-- ==========================================================================
     1. CONTINUOUS MOVING LUXURY TICKER (INFINITE MARQUEE)
     Clean Editorial Typography - No Emojis / No Clutter
     ========================================================================== -->
<div class="tsb-ticker-wrapper" aria-label="Store Announcements">
    <div class="tsb-ticker-track">
        <div class="tsb-ticker-content">
            <span class="tsb-ticker-item">
                {{ __($announcementText) }}
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                <span class="tsb-badge-discreet">DISCREET SHIPPING</span> 100% Plain Unmarked Packaging
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                Complimentary Bra Fit Consultation &middot; Find Your True Size
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                Flat 10% Off Your First Order &mdash; Use Code <strong class="tsb-code">SECRET10</strong>
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                Free Express Delivery on Orders Above &#8377;1499
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
        </div>
        <div class="tsb-ticker-content" aria-hidden="true">
            <span class="tsb-ticker-item">
                {{ __($announcementText) }}
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                <span class="tsb-badge-discreet">DISCREET SHIPPING</span> 100% Plain Unmarked Packaging
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                Complimentary Bra Fit Consultation &middot; Find Your True Size
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                Flat 10% Off Your First Order &mdash; Use Code <strong class="tsb-code">SECRET10</strong>
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
            <span class="tsb-ticker-item">
                Free Express Delivery on Orders Above &#8377;1499
            </span>
            <span class="tsb-ticker-sep">&bull;</span>
        </div>
    </div>
</div>

<!-- ==========================================================================
     2. LUXURY REDESIGNED HEADER (SIGNATURE FLOATING CAPSULE DESIGN)
     ========================================================================== -->
<header class="tsb-header" id="tsbMainHeader">
    
    <!-- Tier 1: Main Brand Bar -->
    <div class="tsb-header-main">
        <div class="container-fluid px-3 px-md-4 px-xl-5">
            <div class="tsb-header-grid">
                
                <!-- Left: Haute "Fries / Staggered" Menu Button + Desktop Search -->
                <div class="tsb-header-col tsb-col-left">
                    <button type="button" class="tsb-fries-btn primary-menu-button d-xl-none" aria-label="Open Navigation Menu" title="Open Menu">
                        <span class="tsb-bar bar-long"></span>
                        <span class="tsb-bar bar-short"></span>
                        <span class="tsb-bar bar-long"></span>
                    </button>
                    
                    <form action="{{ route('product.all') }}" method="GET" class="tsb-search-wrap d-none d-md-flex align-items-center">
                        <i class="las la-search tsb-search-icon"></i>
                        <input type="text" name="search" class="tsb-search-input" placeholder="Search bras, sleepwear, panties..." value="{{ request()->search }}" autocomplete="off">
                        @if(request()->search)
                            <a href="{{ route('product.all') }}" class="tsb-search-clear" title="Clear">&times;</a>
                        @endif
                    </form>
                </div>

                <!-- Center: Dynamic Admin Logo (For White/Light Background) -->
                <div class="tsb-header-col tsb-col-center">
                    <a href="{{ route('home') }}" class="tsb-brand-link">
                        <img src="{{ siteLogo('dark') }}?v={{ time() }}" alt="{{ gs('site_name') }}" class="tsb-header-logo-img" onerror="this.onerror=null; this.src='{{ siteLogo() }}';">
                    </a>
                </div>

                <!-- Right: Quick Utilities & Actions -->
                <div class="tsb-header-col tsb-col-right">
                    
                    <!-- Mobile Search Trigger -->
                    <div class="dropdown d-md-none">
                        <button type="button" class="tsb-icon-action" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Search">
                            <i class="las la-search"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end tsb-mobile-search-pop shadow-lg border-0 p-2">
                            <form action="{{ route('product.all') }}" method="GET" class="d-flex align-items-center">
                                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search intimates..." value="{{ request()->search }}" required>
                                <button type="submit" class="btn btn-dark btn-sm ms-2 px-3"><i class="las la-search"></i></button>
                            </form>
                        </div>
                    </div>

                    <!-- User Account -->
                    @auth
                        <a href="{{ route('user.home') }}" class="tsb-icon-action" title="My Account">
                            <i class="lar la-user"></i>
                            <span class="d-none d-xxl-inline tsb-action-word">Account</span>
                        </a>
                    @else
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#loginModal" class="tsb-icon-action" title="Sign In">
                            <i class="lar la-user"></i>
                            <span class="d-none d-xxl-inline tsb-action-word">Sign In</span>
                        </a>
                    @endauth

                    <!-- Wishlist -->
                    @if (gs('product_wishlist'))
                        <a href="javascript:void(0)" class="tsb-icon-action wish-button position-relative" title="Wishlist">
                            <i class="lar la-heart"></i>
                            <span class="d-none d-xxl-inline tsb-action-word">Wishlist</span>
                            <span class="tsb-badge-dot wishlist-count d-none">0</span>
                        </a>
                    @endif

                    <!-- Shopping Bag -->
                    <a href="javascript:void(0)" class="tsb-bag-button cart-button position-relative" title="Shopping Bag">
                        <i class="las la-shopping-bag tsb-bag-icon"></i>
                        <span class="tsb-bag-label d-none d-sm-inline">Bag</span>
                        <span class="tsb-bag-counter cart-count d-none">0</span>
                    </a>

                </div>

            </div>
        </div>
    </div>

    <!-- Tier 2: Clean Category Navigation Bar (Desktop) - Pill Removed -->
    <div class="tsb-navbar-tier d-none d-xl-block">
        <div class="container-fluid px-4">
            <div class="tsb-navbar-menu-wrap">
                <ul class="tsb-nav-pills d-flex align-items-center justify-content-center mb-0 list-unstyled">
                    
                    <!-- NEW IN Highlight -->
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.all') }}" class="tsb-nav-pill-link tsb-pill-new">
                            <span>New In</span>
                        </a>
                    </li>

                    <li class="tsb-pill-divider"></li>

                    <!-- Core Categories -->
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.by.category', 'bras') }}" class="tsb-nav-pill-link">
                            Bras
                        </a>
                    </li>
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.by.category', 'panties') }}" class="tsb-nav-pill-link">
                            Panties
                        </a>
                    </li>
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.by.category', 'iintimate-wear1') }}" class="tsb-nav-pill-link">
                            Nightwear
                        </a>
                    </li>
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.by.category', 'shape-wear') }}" class="tsb-nav-pill-link">
                            Shapewear
                        </a>
                    </li>
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.by.category', 'swim-wear') }}" class="tsb-nav-pill-link">
                            Swimwear
                        </a>
                    </li>
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.by.category', 'active-wear') }}" class="tsb-nav-pill-link">
                            Activewear
                        </a>
                    </li>
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('product.by.category', 'prothesis') }}" class="tsb-nav-pill-link">
                            Prothesis
                        </a>
                    </li>

                    <li class="tsb-pill-divider"></li>

                    <!-- LGBTQ+ Pride Text Link -->
                    <li class="tsb-nav-pill-item">
                        <a href="{{ route('lgbtq') }}" class="tsb-nav-pill-link tsb-pill-lgbtq">
                            <span class="tsb-pride-text">LGBTQ+</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>

@include('Template::partials.mobile_menu')
