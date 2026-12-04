@php
    $lgbtqCategory = $parentCategories->first(function ($category) {
        return strtolower($category->name) === 'lgbtq' || strtolower($category->name) === 'lgbtq+';
    });
@endphp

<div class="mobile-menu-body">
    <h4 class="mobile-menu-title">LGBTQ+</h4>
    <ul class="mobile-category-menu">
        @if ($lgbtqCategory)
            @foreach($lgbtqCategory->allSubcategories as $subcategory)
                @php
                    $isNonClickable = isset($nonClickableSlugs) && in_array($subcategory->slug, $nonClickableSlugs);
                @endphp
                <li class="mobile-menu-item {{ $subcategory->allSubcategories->count() ? 'has-submenu' : '' }}">
                    @if ($isNonClickable)
                        <a href="javascript:void(0)" style="cursor: default;">{{ __($subcategory->name) }}</a>
                    @else
                        <a href="{{ $subcategory->shopLink() }}">{{ __($subcategory->name) }}</a>
                    @endif
                    @if ($subcategory->allSubcategories->count())
                        <span class="submenu-toggle"><i class="fa fa-chevron-down"></i></span>
                        <ul class="mobile-submenu">
                            @foreach ($subcategory->allSubcategories as $childCat)
                                @php
                                    $isChildNonClickable = isset($nonClickableSlugs) && in_array($childCat->slug, $nonClickableSlugs);
                                @endphp
                                <li class="{{ $childCat->allSubcategories->count() ? 'has-submenu' : '' }}">
                                    @if ($isChildNonClickable)
                                        <a href="javascript:void(0)" style="cursor: default;">{{ __($childCat->name) }}</a>
                                    @else
                                        <a href="{{ $childCat->shopLink() }}">{{ __($childCat->name) }}</a>
                                    @endif
                                    @if ($childCat->allSubcategories->count())
                                        <span class="submenu-toggle"><i class="fa fa-chevron-down"></i></span>
                                        <ul class="mobile-submenu">
                                            @foreach ($childCat->allSubcategories as $grandChild)
                                                @php
                                                    $isGrandChildNonClickable = isset($nonClickableSlugs) && in_array($grandChild->slug, $nonClickableSlugs);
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
        @endif
    </ul>
</div>
