@php
    $headerThreeKeys = array_keys((array) $headerThree->group);

    $firstLetters = array_map(function ($key) {
        return $key[0];
    }, $headerThreeKeys);

    $layoutClass = 'primary-menu-' . implode('', $firstLetters);

    $headerColor = $headerThree?->background_color ?? gs('base_color');
    
    // ✅ Check if current page is LGBTQ+ related
    $isLgbtqPage = Request::is('lgbtq*') || 
                   Request::is('products/lgbtq*') ||
                   (isset($isLgbtqRelated) && $isLgbtqRelated) ||
                   (isset($category) && $category instanceof \App\Models\Category && 
                    (strtolower($category->name) === 'lgbtq+' || 
                     $category->allParents()->contains('name', 'LGBTQ+'))) ||
                   // ✅ NEW: also check current product belongs to LGBTQ+ category
                   (isset($product) && $product->categories->contains(function($cat) {
                        return strtolower($cat->name) === 'lgbtq+' 
                               || $cat->allParents()->contains('name', 'LGBTQ+');
                   }));
    $nonClickableSlugs = ['by-collections', 'by-styles', 'by-features', 'by-collection1', 'by-style1', 'by-features1', 'by-length', 'lgbtq-by-collection', 'lgbtq-by-style'];
@endphp


@if (@$headerThree->status == 'on')
    <div class="header-bottom @if (gs('homepage_layout') == 'full_width_banner') without-category @endif">
        <div class="container">
            <div class="row g-0">
                <div class="header-bottom-wrapper {{ $layoutClass }}">

                    <button class="primary-menu-button d-lg-none">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>

                    @foreach ($headerThree->group as $key => $group)
                        @if ($key == 'category_widget' && isset($group->status) && $group->status == 'on')
                            <div class="d-none d-lg-block view-category-wrapper">
                                <div class="view-category">
                                    <div class="menu-category-btn" @if (@$group->background_color) style="background-color: {{ '#' . $group->background_color }}" @endif>
                                        <x-svg.category-icon />
                                        @lang('Categories')
                                    </div>
                                </div>

                                <div class="category-dropdown-menu">
                                    @if ($isLgbtqPage)
                                        @include('Template::partials.lgbtq_left_category_menu', ['limit' => null, 'nonClickableSlugs' => $nonClickableSlugs])
                                    @else
                                        @include('Template::partials.left_category_menu', ['limit' => null, 'nonClickableSlugs' => $nonClickableSlugs])
                                    @endif
                                </div>
                            </div>
                        @elseif($key == 'links')
                            <div class="d-none d-lg-flex category-menu-wrapper justify-between">
                                {{-- Normal categories (hide on LGBTQ+ related pages) --}}
                                @if (!$isLgbtqPage)
                                    <div class="category-menu-horizontal">
                                        <ul class="list-inline mega-menu horizontal-megamenu">
                                            @foreach ($parentCategories as $category)
                                                @if (__($category->name) !== 'LGBTQ+')
                                                    @php
                                                        $isNonClickable = in_array($category->slug, $nonClickableSlugs);
                                                    @endphp
                                                    <li class="fluid-menu {{ $category->allSubcategories->count() && !multiLayerCategory($category) ? 'dropdown has-submenu' : '' }}">
                                                        @if ($isNonClickable)
                                                            <a href="javascript:void(0)" style="cursor: default;"
                                                               class="nav-link menu-item @if ($category->allSubcategories->count()) dropdown has-submenu @endif">
                                                        @else
                                                            <a href="{{ $category->shopLink() }}"
                                                               class="nav-link menu-item @if ($category->allSubcategories->count()) dropdown has-submenu @endif">
                                                        @endif
                                                            <span class="menu-item-icon">
                                                                @if (!empty($category->icon))
                                                                    <img src="{{ $category->categoryIcon() }}" alt="icon">
                                                                @endif
                                                            </span>

                                                            {{ __($category->name) }}
                                                            
                                                            @if ($category->allSubcategories->count())
                                                                <!--<span class="menu-item-arrowicon">-->
                                                                <!--    <i class="las la-angle-down"></i>-->
                                                                <!--</span>-->
                                                            @endif
                                                        </a>
                                                        
                                                        {{-- Submenu (unchanged) --}}
                                                        @if ($category->allSubcategories->count())
                                                            @if (multiLayerCategory($category))
                                                                <ul class="list-inline categories__mega-menu-wrap categories__mega-menu d-none d-lg-block">
                                                                    <li>
                                                                        <div class="categories__mega-menu-content">
                                                                            @foreach ($category->allSubcategories as $subcategory)
                                                                                <div class="categories__mega-menu-list">
                                                                                    <h5 class="categories__mega-menu-title">
                                                                                        @php
                                                                                            $isSubNonClickable = in_array($subcategory->slug, $nonClickableSlugs);
                                                                                        @endphp
                                                                                        @if ($isSubNonClickable)
                                                                                            <a href="javascript:void(0)" style="cursor: default;">{{ __($subcategory->name) }}</a>
                                                                                        @else
                                                                                            <a href="{{ $subcategory->shopLink() }}">{{ __($subcategory->name) }}</a>
                                                                                        @endif
                                                                                    </h5>
                                                                                    @if ($subcategory->allSubcategories)
                                                                                        <ul class="list-inline cate__mega-menu-list">
                                                                                            @foreach ($subcategory->allSubcategories as $subCat)
                                                                                                @php
                                                                                                    $isSubNonClickable = in_array($subCat->slug, $nonClickableSlugs);
                                                                                                @endphp
                                                                                                <li>
                                                                                                    @if ($isSubNonClickable)
                                                                                                        <a href="javascript:void(0)" style="cursor: default;">{{ __($subCat->name) }}</a>
                                                                                                    @else
                                                                                                        <a href="{{ $subCat->shopLink() }}">{{ __($subCat->name) }}</a>
                                                                                                    @endif
                                                                                                    @if ($subCat->allSubcategories)
                                                                                                        <ul class="categories__mega-submenu">
                                                                                                            @foreach ($subCat->allSubcategories as $childCategory)
                                                                                                                @include($activeTemplate . 'partials.subcategory_list', [
                                                                                                                    'childCategory' => $childCategory,
                                                                                                                    'nonClickableSlugs' => $nonClickableSlugs
                                                                                                                ])
                                                                                                            @endforeach
                                                                                                        </ul>
                                                                                                    @endif
                                                                                                </li>
                                                                                            @endforeach
                                                                                        </ul>
                                                                                    @endif
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                            @else
                                                                <ul class="list-inline sub-menu">
                                                                    @foreach ($category->allSubcategories as $subCat)
                                                                        @php
                                                                            $isSubNonClickable = in_array($subCat->slug, $nonClickableSlugs);
                                                                        @endphp
                                                                        <li>
                                                                            @if ($isSubNonClickable)
                                                                                <a href="javascript:void(0)" style="cursor: default;">{{ __($subCat->name) }}</a>
                                                                            @else
                                                                                <a href="{{ $subCat->shopLink() }}">{{ __($subCat->name) }}</a>
                                                                            @endif
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        @endif
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                
                                {{-- LGBTQ+ subcategories on left when on LGBTQ+ related pages --}}
                                @if ($isLgbtqPage)
                                    @foreach ($parentCategories as $category)
                                        @if (__($category->name) === 'LGBTQ+' && $category->allSubcategories->count())
                                            <div class="category-menu-horizontal lgbtq-subcategories-left">
                                                <ul class="list-inline mega-menu horizontal-megamenu">
                                                    @foreach ($category->allSubcategories as $subCat)
                                                        @php
                                                            $isNonClickable = in_array($subCat->slug, $nonClickableSlugs);
                                                        @endphp
                                                        <li class="fluid-menu {{ $subCat->allSubcategories->count() && !multiLayerCategory($subCat) ? 'dropdown has-submenu' : '' }}">
                                                            @if ($isNonClickable)
                                                                <a href="javascript:void(0)" style="cursor: default;"
                                                                    class="nav-link menu-item @if ($subCat->allSubcategories->count()) dropdown has-submenu @endif">
                                                            @else
                                                                <a href="{{ $subCat->shopLink() }}" 
                                                                    class="nav-link menu-item @if ($subCat->allSubcategories->count()) dropdown has-submenu @endif">
                                                            @endif
                                                                <span class="menu-item-icon">
                                                                    @if (!empty($subCat->icon))
                                                                        <img src="{{ $subCat->categoryIcon() }}" alt="icon">
                                                                    @elseif (!empty($category->icon))
                                                                        <img src="{{ $category->categoryIcon() }}" alt="icon">
                                                                    @endif
                                                                </span>

                                                                {{ __($subCat->name) }}
                                
                                                                @if ($subCat->allSubcategories->count())
                                                                    <!--<span class="menu-item-arrowicon">-->
                                                                    <!--    <i class="las la-angle-down"></i>-->
                                                                    <!--</span>-->
                                                                @endif
                                                            </a>
                                
                                                            {{-- Dropdown --}}
                                                            @if ($subCat->allSubcategories->count())
                                                                @if (multiLayerCategory($subCat))
                                                                    {{-- Mega Menu (multi-layer) --}}
                                                                    <ul class="list-inline categories__mega-menu-wrap categories__mega-menu d-none d-lg-block">
                                                                        <li>
                                                                            <div class="categories__mega-menu-content">
                                                                                @foreach ($subCat->allSubcategories as $childCategory)
                                                                                    <div class="categories__mega-menu-list">
                                                                                        <h5 class="categories__mega-menu-title">
                                                                                            @php
                                                                                                $isSubNonClickable = in_array($childCategory->slug, $nonClickableSlugs);
                                                                                            @endphp
                                                                                            @if ($isSubNonClickable)
                                                                                                <a href="javascript:void(0)" style="cursor: default;">{{ __($childCategory->name) }}</a>
                                                                                            @else
                                                                                                <a href="{{ $childCategory->shopLink() }}">{{ __($childCategory->name) }}</a>
                                                                                            @endif
                                                                                        </h5>
                                                                                        @if ($childCategory->allSubcategories)
                                                                                            <ul class="list-inline cate__mega-menu-list">
                                                                                                @foreach ($childCategory->allSubcategories as $grandChild)
                                                                                                    <li>
                                                                                                        @php
                                                                                                            $isGrandChildNonClickable = in_array($grandChild->slug, $nonClickableSlugs);
                                                                                                        @endphp
                                                                                                        @if ($isGrandChildNonClickable)
                                                                                                            <a href="javascript:void(0)" style="cursor: default;">{{ __($grandChild->name) }}</a>
                                                                                                        @else
                                                                                                            <a href="{{ $grandChild->shopLink() }}">{{ __($grandChild->name) }}</a>
                                                                                                        @endif
                                                                                                        @if ($grandChild->allSubcategories)
                                                                                                            <ul class="categories__mega-submenu">
                                                                                                                @foreach ($grandChild->allSubcategories as $deepChild)
                                                                                                                    @include($activeTemplate . 'partials.subcategory_list', [
                                                                                                                        'childCategory' => $deepChild,
                                                                                                                        'nonClickableSlugs' => $nonClickableSlugs
                                                                                                                    ])
                                                                                                                @endforeach
                                                                                                            </ul>
                                                                                                        @endif
                                                                                                    </li>
                                                                                                @endforeach
                                                                                            </ul>
                                                                                        @endif
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                @else
                                                                    {{-- Normal small dropdown --}}
                                                                    <ul class="list-inline sub-menu">
                                                                        @foreach ($subCat->allSubcategories as $childCategory)
                                                                            <li>
                                                                                @php
                                                                                    $isSubNonClickable = in_array($childCategory->slug, $nonClickableSlugs);
                                                                                @endphp
                                                                                @if ($isSubNonClickable)
                                                                                    <a href="javascript:void(0)" style="cursor: default;">{{ __($childCategory->name) }}</a>
                                                                                @else
                                                                                    <a href="{{ $childCategory->shopLink() }}">{{ __($childCategory->name) }}</a>
                                                                                @endif
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif

                                
                                {{-- LGBTQ+ parent category on right --}}
                                <div class="category-menu-lgbtq">
                                    @foreach ($parentCategories as $category)
                                        @if (__($category->name) === 'LGBTQ+')
                                            <ul class="list-inline horizontal-megamenu">
                                                <li class="fluid-menu">
                                                    <a href="{{ route('lgbtq') }}"
                                                       class="nav-link menu-item rainbow-text">
                                                        <span class="menu-item-icon">
                                                            <img src="{{ $category->categoryIcon() }}" alt="icon" style="width:24px; height:24px; object-fit:contain;">
                                                        </span>
                                                        {{ __($category->name) }}
                                                    </a>
                                                </li>
                                            </ul>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($key == 'widgets')
                            <div class="action-btn-inner d-flex">
                                @foreach (collect($group)->where('status', 'on') as $widget)
                                    @include('Template::partials.widgets', ['widget' => $widget])
                                @endforeach
                            </div>
                            <a href="{{ route('lgbtq') }}" class="lgbtq-menu-button d-lg-none rainbow-text">
                                @foreach ($parentCategories as $category)
                                    @if (__($category->name) === 'LGBTQ+')
                                        @if (!empty($category->icon))
                                            <img src="{{ $category->categoryIcon() }}" alt="icon" class="lgbtq-icon">
                                        @else
                                            <i class="las la-rainbow lgbtq-icon"></i>
                                        @endif
                                    @endif
                                @endforeach
                                <span class="lgbtq-text">LGBTQ+</span>
                            </a>

                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif

@push('style')
<style>
.nav-link.menu-item.rainbow-text {
    /*font-weight: bolder;*/
    font-family: system-ui;
    font-weight: 800;
}

/* Rainbow text like desktop */
.rainbow-text .lgbtq-text {
    background: linear-gradient(90deg, #ff0000,#ff7f00,#ffff00,#00ff00,#3399ff,#9370ff,#d580ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-size: 400% 100%;
    animation: rainbowMove 2s linear infinite;
    font-weight: bolder;
    font-size: 18px;
    display: inline-block;
}

/* Icon next to text */
.lgbtq-icon {
    width: 20px;
    height: 20px;
    object-fit: contain;
    margin-right: 5px;
}

/* Rainbow animation */
@keyframes rainbowMove { 
    0% { background-position:0% 50%; } 
    100% { background-position:100% 50%; } 
}

/* General Layout */
.category-menu-wrapper { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    width: 100%; 
}
.category-menu-horizontal { 
    flex-grow: 1; 
}
.category-menu-lgbtq { 
    margin-left: auto; 
}

/* LGBTQ+ rainbow text */
.rainbow-text {
    background: linear-gradient(90deg, #ff0000,#ff7f00,#ffff00,#00ff00,#3399ff,#9370ff,#d580ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-size: 400% 100%;
    animation: rainbowMove 2s linear infinite;
   font-family: system-ui;
    font-weight: 800;
    font-size: 18px;
    display: flex;
    align-items: center;
}
@keyframes rainbowMove { 
    0% { background-position:0% 50%; } 
    100% { background-position:100% 50%; } 
}

.header-bottom {
  position: -webkit-sticky;
  position: sticky;
  top: 0;
  z-index: 999;
  background-color: #fff;
  transition: all 0.3s ease;
}

.header-bottom.active {
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}


.header-bottom::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 2px; /* border thickness */
  border-radius: 2px; /* optional */
  
  /* Linear rainbow gradient */
background: linear-gradient(90deg, #ff0000, #ffa603, #ffff00, #04ff04, #0000ff, #9400ff, #ff00ff, red);
  
  /* Make gradient twice as wide so animation looks smooth */
  background-size: 200% 100%;
  
  z-index: 2;
  pointer-events: none;

  /* Animate background position to move colors */
  animation: rainbow-move 3s linear infinite;
}

/* Animation to move gradient left to right */
@keyframes rainbow-move {
  0% {
    background-position: 0% 0%;
  }
  100% {
    background-position: 100% 0%;
  }
}


/* Hide pseudo dot for LGBTQ+ menu items */
.category-menu-lgbtq li,
.lgbtq-subcategories-left li {
    list-style: none;  /* Remove bullets */
    margin: 0;
    padding: 0;
}
.category-menu-lgbtq .menu-item-icon::before {
    display: inline-block !important;
}

/* Hide pseudo dots for menu icons specifically in LGBTQ+ */
.category-menu-lgbtq .menu-item-icon::before,
.category-menu-lgbtq .menu-item-icon::after { 
    display: none !important; 
}
.category-menu-lgbtq .menu-item-icon img { 
    display: inline-block !important; 
    width:24px;
    height:24px;
    object-fit:contain; 
}

/* Subcategories on left for LGBTQ+ page */
.lgbtq-subcategories-left {
    flex-grow: 1;
}
.lgbtq-subcategories-left .horizontal-megamenu {
    display: flex;
    gap: 15px;
}
.lgbtq-subcategories-left .nav-link {
    color: #fff;
    font-weight: 500;
    padding: 5px 10px;
    display: flex;
    align-items: center;
}

/* Dot container */
.lgbtq-subcategories-left .menu-item-icon {
    display: flex;
    position: relative; /* Needed for ::after absolute positioning */
    margin-right: 5px;
}

/* Small dot ::before */
.lgbtq-subcategories-left .menu-item-icon::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    background: #cf9b49;
    position: relative;
    z-index: 9;
}

/* Pulsing glow ::after */
.lgbtq-subcategories-left .menu-item-icon::after {
    content: "";
    width: 25px;
    height: 25px;
    border-radius: 50%;
    position: absolute;
    top: -4px;
    left: -7px;
    background: rgba(208, 156, 73, 0.5);
    animation: pulse 1.4s ease-out infinite;
    z-index: 0;
}

/* Horizontal category menu styles */
.horizontal-megamenu {
    display: flex;
    margin: 0;
    padding: 0;
    list-style: none;
    height: 100%;
    padding: 0px 0px;
}

.horizontal-megamenu > .fluid-menu {
    position: relative;
    height: 100%;
    display: flex;
    align-items: center;
}

.horizontal-megamenu .nav-link {
    color: #000;
    padding: 8px 14px;
    text-decoration: none;
    display: flex;
    align-items: center;
    height: 100%;
    transition: background-color 0.3s;
    font-weight: 500;
    font-size: 15px;
}
.header-bottom-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: stretch;
     padding: 0px !important;
}

.horizontal-megamenu .menu-item-icon {
    margin-right: 3px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* Hide default category icons */
.horizontal-megamenu .menu-item-icon img {
    /*display: none;*/
}


/* Normal menu dot */
.horizontal-megamenu .menu-item-icon::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 5px;
    background: #cf9b49; /* Dot color brown */
    position: relative;
    z-index: 9;
}

/* Pulse animation for menu dots */
.horizontal-megamenu .menu-item-icon {
    position: relative;
}

.horizontal-megamenu .menu-item-icon::after {
    content: "";
    width: 25px;
    height: 25px;
    border-radius: 50%;
    position: absolute;
    top: -3.5px;
    left: -6.5px;
    background: rgba(208, 156, 73, 0.5);
    animation: pulse 1.4s ease-out infinite;
}

@keyframes pulse {
   0% { transform:scale(0); opacity:0; }
   25% { transform:scale(0.3); opacity:1; }
   50% { transform:scale(0.6); opacity:.6; }
   75% { transform:scale(.9); opacity:.3; }
   100% { transform:scale(1); opacity:0; }
}

/* LGBTQ+ ka original icon show */
.category-menu-lgbtq .menu-item-icon img {
    display: inline-block !important;
    width: 24px;
    height: 24px;
    object-fit: contain;
}

/* Dropdown arrow spacing */
.horizontal-megamenu .menu-item-arrowicon {
    margin-left: 5px;
    margin-right: -7px;
}

.horizontal-megamenu .sub-menu,
.horizontal-megamenu .categories__mega-menu-wrap {
    position: absolute;
    top: 32px !important;
    left: 0;
    background: #fff;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    min-width: 200px;
    padding: 10px 0;
    border-radius: 8px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

/* Show smoothly on hover */
.fluid-menu:hover > .sub-menu,
.fluid-menu:hover > .categories__mega-menu-wrap {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

/* Create an invisible gap to prevent hover state break */
.fluid-menu.has-submenu > .sub-menu::before,
.fluid-menu.has-submenu > .categories__mega-menu-wrap::before {
    content: '';
    position: absolute;
    top: -10px;
    left: 0;
    width: 100%;
    height: 10px;
    background: transparent;
}

/* Keep dropdown visible when hovering over it */
.fluid-menu .sub-menu:hover,
.fluid-menu .categories__mega-menu-wrap:hover {
    display: block;
}

.horizontal-megamenu .sub-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.horizontal-megamenu .sub-menu li {
    margin: 0;
}

.horizontal-megamenu .sub-menu a {
    display: block;
    padding: 8px 15px;
    color: #333;
    text-decoration: none;
    transition: background-color 0.3s;
}

.horizontal-megamenu .sub-menu a:hover {
    background-color: #f5f5f5;
    color: #000;
}

.categories__mega-menu-wrap {
    width: 880px;
    left: 0 !important;
    right: auto;
    padding: 20px;
}


@media (max-width: 1025px){
    .horizontal-megamenu .nav-link {
        padding: 0 7px;
    }
}

.lgbtq-menu-button {
    background: transparent;
    border: none;
    color: #000;
    font-size: 24px;
}
</style>
@endpush

@push('script')
<script>
(function($) {
    "use strict";
    $('.lgbtq-menu-button').on('click', function() {
        $('.lgbtq-sidebar').toggleClass('active');
    });
})(jQuery);
</script>
@endpush