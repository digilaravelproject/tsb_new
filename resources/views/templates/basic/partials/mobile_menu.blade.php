@php
    use Illuminate\Support\Str;
    $nonClickableSlugs = ['by-collections', 'by-styles', 'by-features', 'by-collection1', 'by-style1', 'by-features1', 'by-length', 'lgbtq-by-collection', 'lgbtq-by-style'];
@endphp

<!-- ==========================================================================
     MODERN FLOATING MOBILE BOTTOM NAVIGATION DOCK
     ========================================================================== -->
<nav class="sind-mobile-dock d-lg-none" aria-label="Mobile Bottom Navigation">
    <a href="{{ route('home') }}" class="sind-dock-item {{ request()->routeIs('home') ? 'active' : '' }}" title="Home">
        <span class="sind-dock-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10.5L12 3l9 7.5V20a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 20v-9.5z"/>
            </svg>
        </span>
        <span class="sind-dock-label">Home</span>
    </a>

    <a href="{{ route('product.all') }}" class="sind-dock-item {{ request()->routeIs('product.all') ? 'active' : '' }}" title="Search">
        <span class="sind-dock-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="10.5" cy="10.5" r="7"/>
                <line x1="16" y1="16" x2="21" y2="21"/>
            </svg>
        </span>
        <span class="sind-dock-label">Search</span>
    </a>

    <a href="javascript:void(0);" class="sind-dock-item wish-button position-relative" title="Likes">
        <span class="sind-dock-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
        </span>
        <span class="tsb-dock-badge wishlist-count d-none">0</span>
        <span class="sind-dock-label">Likes</span>
    </a>

    <a href="javascript:void(0);" class="sind-dock-item cart-button position-relative" title="Bag">
        <span class="sind-dock-icon">
            <svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
        </span>
        <span class="tsb-dock-badge cart-count cartItemCount d-none">0</span>
        <span class="sind-dock-label">Bag</span>
    </a>

    @auth
        <a href="{{ route('user.home') }}" class="sind-dock-item" title="Profile">
            <span class="sind-dock-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
                </svg>
            </span>
            <span class="sind-dock-label">Profile</span>
        </a>
    @else
        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginModal" class="sind-dock-item" title="Profile">
            <span class="sind-dock-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
                </svg>
            </span>
            <span class="sind-dock-label">Profile</span>
        </a>
    @endauth
</nav>

<!-- ==========================================================================
     REDESIGNED HIGH-END MOBILE DRAWER MENU (HUMAN CRAFTED)
     ========================================================================== -->
<div class="site-sidebar mobile-menu sidebar-nav d-xl-none tsb-mobile-drawer">
    
    <!-- Drawer Header with Brand Logo & Close Icon -->
    <div class="tsb-drawer-header">
        <div class="tsb-drawer-brand">
            <a href="{{ route('home') }}">
                <img src="{{ siteLogo('dark') }}?v={{ time() }}" alt="{{ gs('site_name') }}" class="tsb-drawer-logo-img" style="max-height: 60px; width: auto; object-fit: contain;" onerror="this.onerror=null; this.src='{{ siteLogo() }}';">
            </a>
        </div>
        <button type="button" class="sidebar-close-btn tsb-drawer-close" aria-label="Close Menu">
            <i class="las la-times"></i>
        </button>
    </div>

    <!-- Quick Search Field Inside Drawer -->
    <div class="tsb-drawer-search-box">
        <form action="{{ route('product.all') }}" method="GET" class="position-relative">
            <i class="las la-search tsb-drawer-search-ico"></i>
            <input type="text" name="search" class="tsb-drawer-search-input" placeholder="Search intimates, bras, nightwear..." value="{{ request()->search }}">
        </form>
    </div>

    @php
        $isLgbtqPage = Request::is('lgbtq*') || 
                       Request::is('products/lgbtq*') ||
                       (isset($isLgbtqRelated) && $isLgbtqRelated) ||
                       (isset($category) && $category instanceof \App\Models\Category && 
                        (strtolower($category->name) === 'lgbtq+' || 
                         $category->allParents()->contains('name', 'LGBTQ+'))) ||
                       (isset($product) && $product->categories->contains(function($cat) {
                            return strtolower($cat->name) === 'lgbtq+' 
                                   || $cat->allParents()->contains('name', 'LGBTQ+');
                       }));
    @endphp

    @if ($isLgbtqPage)
        @include('Template::partials.lgbtq_mobile_menu', ['nonClickableSlugs' => $nonClickableSlugs])
    @else
        <div class="mobile-menu-body tsb-drawer-body">
            
            <!-- Quick Feature Tabs -->
            <div class="tsb-drawer-pills d-flex align-items-center gap-2 mb-3">
                <a href="{{ route('product.all') }}" class="tsb-drawer-pill-item active">New Arrivals</a>
                <a href="{{ route('product.all', ['search' => 'sale']) }}" class="tsb-drawer-pill-item tsb-pill-sale">Sale</a>
                <a href="{{ route('lgbtq') }}" class="tsb-drawer-pill-item tsb-pill-pride">LGBTQ+</a>
            </div>

            <div class="tsb-drawer-section-heading">EXPLORE CATEGORIES</div>

            <ul class="mobile-category-menu tsb-category-menu">
                @php $lgbtq_rendered = false; @endphp
                @foreach ($parentCategories as $category)
                    @if (strtolower($category->name) === 'lgbtq' || strtolower($category->name) === 'lgbtq+')
                        @if (!$lgbtq_rendered)
                            <li class="mobile-menu-item tsb-menu-item {{ $category->allSubcategories->count() ? 'has-submenu' : '' }}">
                                <a href="{{ route('lgbtq') }}" class="tsb-menu-link tsb-lgbtq-category">
                                    <span class="tsb-cat-name">{{ __($category->name) }}</span>
                                </a>
                            </li>
                            @php $lgbtq_rendered = true; @endphp
                        @endif
                    @else
                        @php
                            $isNonClickable = in_array($category->slug, $nonClickableSlugs);
                        @endphp
                        <li class="mobile-menu-item tsb-menu-item {{ $category->allSubcategories->count() ? 'has-submenu' : '' }}">
                            @if ($isNonClickable)
                                <a href="javascript:void(0)" class="tsb-menu-link" style="cursor: default;">
                            @else
                                <a href="{{ $category->shopLink() }}" class="tsb-menu-link">
                            @endif
                                <span class="tsb-cat-name">{{ __($category->name) }}</span>
                            </a>
                            @if ($category->allSubcategories->count())
                                <span class="submenu-toggle tsb-submenu-arrow"><i class="las la-angle-down"></i></span>
                                <ul class="mobile-submenu tsb-submenu">
                                    @foreach ($category->allSubcategories as $subCat)
                                        @php
                                            $isSubNonClickable = in_array($subCat->slug, $nonClickableSlugs);
                                        @endphp
                                        <li class="tsb-sub-item {{ $subCat->allSubcategories->count() ? 'has-submenu' : '' }}">
                                            @if ($isSubNonClickable)
                                                <a href="javascript:void(0)" class="tsb-sub-link" style="cursor: default;">{{ __($subCat->name) }}</a>
                                            @else
                                                <a href="{{ $subCat->shopLink() }}" class="tsb-sub-link">{{ __($subCat->name) }}</a>
                                            @endif
                                            @if ($subCat->allSubcategories->count())
                                                <span class="submenu-toggle tsb-submenu-arrow"><i class="las la-angle-down"></i></span>
                                                <ul class="mobile-submenu tsb-grand-submenu">
                                                    @foreach ($subCat->allSubcategories as $childCat)
                                                        @php
                                                            $isChildNonClickable = in_array($childCat->slug, $nonClickableSlugs);
                                                        @endphp
                                                        <li class="tsb-grand-item {{ $childCat->allSubcategories->count() ? 'has-submenu' : '' }}">
                                                            @if ($isChildNonClickable)
                                                                <a href="javascript:void(0)" class="tsb-grand-link" style="cursor: default;">{{ __($childCat->name) }}</a>
                                                            @else
                                                                <a href="{{ $childCat->shopLink() }}" class="tsb-grand-link">{{ __($childCat->name) }}</a>
                                                            @endif
                                                            @if ($childCat->allSubcategories->count())
                                                                <span class="submenu-toggle tsb-submenu-arrow"><i class="las la-angle-down"></i></span>
                                                                <ul class="mobile-submenu">
                                                                    @foreach ($childCat->allSubcategories as $grandChild)
                                                                        @php
                                                                            $isGrandChildNonClickable = in_array($grandChild->slug, $nonClickableSlugs);
                                                                        @endphp
                                                                        <li>
                                                                            @if ($isGrandChildNonClickable)
                                                                                <a href="javascript:void(0)" style="cursor: default;">{{ __($grandChild->name) }}</a>
                                                                            @else
                                                                                <a href="{{ $grandChild->shopLink() }}">{{ __($grandChild->name) }}</a>
                                                                            @endif
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>

            <!-- Drawer Footer Trust Info -->
            <div class="tsb-drawer-footer">
                <div class="tsb-drawer-trust-badge">
                    <i class="las la-shield-alt text-muted me-1"></i>
                    <span>100% Discreet &amp; Private Packaging</span>
                </div>
                <div class="tsb-drawer-links d-flex align-items-center gap-3 mt-3">
                    <a href="{{ route('order.track') }}" class="tsb-footer-link">Track Order</a>
                    <span class="text-muted">&bull;</span>
                    <a href="{{ route('contact') }}" class="tsb-footer-link">Customer Care</a>
                </div>
            </div>

        </div>
    @endif
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Lock background scroll when drawer is open
    const observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            if (mutation.attributeName === "class") {
                const drawer = document.querySelector(".site-sidebar.mobile-menu");
                if (drawer && drawer.classList.contains("active")) {
                    document.documentElement.classList.add("tsb-drawer-open");
                    document.body.classList.add("tsb-drawer-open");
                } else {
                    document.documentElement.classList.remove("tsb-drawer-open");
                    document.body.classList.remove("tsb-drawer-open");
                }
            }
        });
    });

    const mobileDrawer = document.querySelector(".site-sidebar.mobile-menu");
    if (mobileDrawer) {
        observer.observe(mobileDrawer, { attributes: true });
    }

    // Direct close button helper
    document.querySelectorAll(".tsb-drawer-close, .sidebar-close-btn, .body-overlay").forEach(function(el) {
        el.addEventListener("click", function() {
            document.documentElement.classList.remove("tsb-drawer-open");
            document.body.classList.remove("tsb-drawer-open");
        });
    });

    function handleSubmenuToggle(toggle) {
        let parent = toggle.closest("li");
        parent.classList.toggle("active");

        let submenu = parent.querySelector(".mobile-submenu");
        if (submenu) {
            if (submenu.style.display === "block") {
                submenu.style.display = "none";
                closeAllChildSubmenus(submenu);
            } else { submenu.style.display = "block"; }
        }

        let icon = toggle.querySelector("i");
        if (icon) { icon.style.transform = icon.style.transform === "rotate(180deg)" ? "rotate(0deg)" : "rotate(180deg)"; }
    }

    function closeAllChildSubmenus(parentMenu) {
        const childSubmenus = parentMenu.querySelectorAll(".mobile-submenu");
        const childToggles = parentMenu.querySelectorAll(".submenu-toggle");
        childSubmenus.forEach(submenu => { submenu.style.display = "none"; });
        childToggles.forEach(toggle => {
            let icon = toggle.querySelector("i");
            if (icon) { icon.style.transform = "rotate(0deg)"; }
            toggle.closest("li").classList.remove("active");
        });
    }

    document.querySelectorAll(".submenu-toggle, .tsb-submenu-arrow").forEach(function (toggle) {
        toggle.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            handleSubmenuToggle(this);
        });
    });

    document.querySelectorAll(".tsb-menu-item.has-submenu > a[href='javascript:void(0)'], .tsb-sub-item.has-submenu > a[href='javascript:void(0)'], .tsb-grand-item.has-submenu > a[href='javascript:void(0)'], .mobile-menu-item.has-submenu > a[href='javascript:void(0)']").forEach(function(link) {
        link.addEventListener("click", function(e) {
            e.preventDefault();
            const toggle = this.parentElement.querySelector(":scope > .submenu-toggle, :scope > .tsb-submenu-arrow");
            if (toggle) handleSubmenuToggle(toggle);
        });
    });

    // Smart Scroll Direction Dock (Zara / Nykaa / Modern E-Commerce Standard)
    // 1. Initial Top (0 - 90px): Completely hidden so product image & gallery are 100% visible
    // 2. Scroll Down: Stays hidden for clean, uninterrupted browsing
    // 3. Scroll Up: Smoothly slides in when user wants to navigate
    const mobileDock = document.querySelector(".sind-mobile-dock");
    if (mobileDock) {
        let lastScrollY = window.pageYOffset || document.documentElement.scrollTop;
        let ticking = false;

        function updateDockVisibility() {
            const currentScrollY = window.pageYOffset || document.documentElement.scrollTop;

            // If Sticky Add to Cart bar is active on product page, dock stays hidden
            const stickyCta = document.getElementById("mobileStickyCta");
            if (stickyCta && stickyCta.classList.contains("show")) {
                mobileDock.classList.remove("dock-visible");
                document.body.classList.remove("tsb-dock-visible");
                lastScrollY = currentScrollY <= 0 ? 0 : currentScrollY;
                ticking = false;
                return;
            }

            // Near top (under 90px) -> always hidden so hero image isn't covered
            if (currentScrollY <= 90) {
                mobileDock.classList.remove("dock-visible");
                document.body.classList.remove("tsb-dock-visible");
            } else if (currentScrollY > lastScrollY + 8) {
                // Scrolling down -> hide dock
                mobileDock.classList.remove("dock-visible");
                document.body.classList.remove("tsb-dock-visible");
            } else if (currentScrollY < lastScrollY - 8) {
                // Scrolling up -> show dock
                mobileDock.classList.add("dock-visible");
                document.body.classList.add("tsb-dock-visible");
            }

            lastScrollY = currentScrollY <= 0 ? 0 : currentScrollY;
            ticking = false;
        }

        window.addEventListener("scroll", function () {
            if (!ticking) {
                window.requestAnimationFrame(updateDockVisibility);
                ticking = true;
            }
        }, { passive: true });
    }
});
</script>
