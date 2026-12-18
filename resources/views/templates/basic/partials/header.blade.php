@php
    $headerThree = App\Models\Frontend::where('data_keys', 'header_three.content')->first()?->data_values;
    $bannerContent = getContent('banner.content', true);
    $announcementText = @$bannerContent->data_values->announcement_text ?: 'Free shipping on orders over ₹1499';
    $isHome = request()->routeIs('home');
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

            <!-- Right: Phone / Support -->
            <div class="faith-topbar-right d-none d-md-flex align-items-center">
                <span class="faith-topbar-phone">100% Discreet Packaging</span>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     2. MAIN OVERLAY HEADER (TRANSPARENT ON HERO, DARK ON SCROLL/INNER PAGES)
     ========================================================================== -->
<header class="faith-header {{ $isHome ? 'faith-header--overlay' : 'faith-header--solid' }}" id="tsbMainHeader">
    <div class="container-fluid px-3 px-md-4 px-xl-5">
        <div class="faith-header-grid">

            <!-- Left: Mobile Menu Button + Brand Logo -->
            <div class="faith-col-left">
                <button type="button" class="faith-mobile-btn primary-menu-button d-xl-none" aria-label="Open Navigation Menu" title="Open Menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>

                <a href="{{ route('home') }}" class="faith-brand-link">
                    <img src="{{ siteLogo('light') }}?v={{ time() }}" alt="{{ gs('site_name') }}" class="faith-logo-img" onerror="this.onerror=null; this.src='{{ siteLogo() }}';">
                </a>
            </div>

            <!-- Center: Clean Single-Row Navigation -->
            <nav class="faith-nav d-none d-xl-flex" aria-label="Main Navigation">
                <ul class="faith-nav-list">
                    <li class="faith-nav-item">
                        <a href="{{ route('home') }}" class="faith-nav-link {{ $isHome ? 'is-active' : '' }}">Home</a>
                    </li>
                    <li class="faith-nav-item faith-has-dropdown">
                        <a href="{{ route('product.all') }}" class="faith-nav-link">
                            Shop <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </a>
                        <div class="faith-dropdown">
                            <a href="{{ route('product.all') }}" class="faith-dropdown-link">New In</a>
                            <a href="{{ route('product.by.category', 'bras') }}" class="faith-dropdown-link">Bras</a>
                            <a href="{{ route('product.by.category', 'panties') }}" class="faith-dropdown-link">Panties</a>
                            <a href="{{ route('product.by.category', 'iintimate-wear1') }}" class="faith-dropdown-link">Nightwear</a>
                            <a href="{{ route('product.by.category', 'shape-wear') }}" class="faith-dropdown-link">Shapewear</a>
                            <a href="{{ route('product.by.category', 'swim-wear') }}" class="faith-dropdown-link">Swimwear</a>
                            <a href="{{ route('product.by.category', 'active-wear') }}" class="faith-dropdown-link">Activewear</a>
                            <a href="{{ route('product.by.category', 'prothesis') }}" class="faith-dropdown-link">Prothesis</a>
                        </div>
                    </li>
                    <li class="faith-nav-item">
                        <a href="{{ route('product.by.category', 'bras') }}" class="faith-nav-link">Bras</a>
                    </li>
                    <li class="faith-nav-item">
                        <a href="{{ route('product.by.category', 'panties') }}" class="faith-nav-link">Panties</a>
                    </li>
                    <li class="faith-nav-item">
                        <a href="{{ route('product.by.category', 'iintimate-wear1') }}" class="faith-nav-link">Nightwear</a>
                    </li>
                    <li class="faith-nav-item">
                        <a href="{{ route('lgbtq') }}" class="faith-nav-link">LGBTQ+</a>
                    </li>
                </ul>
            </nav>

            <!-- Right: Search, Account, Wishlist, Bag -->
            <div class="faith-col-right">
                <!-- Search Dropdown -->
                <div class="dropdown">
                    <button type="button" class="faith-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Search">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end faith-search-popover shadow-lg border-0 p-2">
                        <form action="{{ route('product.all') }}" method="GET" class="d-flex align-items-center gap-2">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search bras, sleepwear, panties..." value="{{ request()->search }}" required>
                            <button type="submit" class="btn btn-sm faith-search-submit"><i class="las la-search"></i></button>
                        </form>
                    </div>
                </div>

                <!-- User Account -->
                @auth
                    <a href="{{ route('user.home') }}" class="faith-icon-btn" title="My Account">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                @else
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#loginModal" class="faith-icon-btn" title="Sign In">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                @endauth

                <!-- Wishlist -->
                @if (gs('product_wishlist'))
                    <a href="javascript:void(0)" class="faith-icon-btn wish-button position-relative d-none d-sm-inline-flex" title="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        <span class="faith-badge-dot wishlist-count d-none">0</span>
                    </a>
                @endif

                <!-- Shopping Bag -->
                <a href="javascript:void(0)" class="faith-icon-btn cart-button position-relative" title="Shopping Bag">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="faith-badge-dot cart-count cartItemCount d-none">0</span>
                </a>
            </div>

        </div>
    </div>
</header>

@include('Template::partials.mobile_menu')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const header = document.getElementById('tsbMainHeader');
        if (!header) return;
        const onScroll = () => {
            if (window.scrollY > 40) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    });
</script>
