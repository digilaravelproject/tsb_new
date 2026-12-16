<div class="cart-items-wrapper d-flex flex-column gap-3">
    @forelse ($wishlist as $wishlistitem)
        @php
            $wProduct = $wishlistitem->product;
            $wThumb = ($wProduct && !empty($cartVariantImages[$wProduct->id]))
                ? $cartVariantImages[$wProduct->id]
                : ($wProduct?->mainImage(true) ?? asset('assets/images/default.png'));
        @endphp
        @if ($wProduct)
            <div class="d-flex gap-3 p-3 rounded-3 align-items-center" style="background: #FFFAF8; border: 1px solid #EAD8D4;">
                <a href="{{ $wProduct->link() }}" class="d-block flex-shrink-0" style="width: 68px; height: 84px; border-radius: 10px; overflow: hidden; background: #FFF5F3; border: 1px solid #EAD8D4;">
                    <img src="{{ $wThumb }}" alt="{{ __($wProduct->name) }}" class="w-100 h-100 object-fit-cover">
                </a>

                <div class="flex-grow-1" style="min-width: 0;">
                    <a class="d-block text-decoration-none fw-semibold text-truncate mb-1" href="{{ $wProduct->link() }}" style="color: #23181C; font-size: 14px;">
                        {{ __($wProduct->name) }}
                    </a>
                    <div class="fw-bold mb-2" style="color: #590018; font-size: 13.5px;">
                        @php echo $wProduct->formattedPrice(); @endphp
                    </div>
                    <a href="{{ $wProduct->link() }}" class="text-decoration-none fw-semibold" style="font-size: 11.5px; color: #78051F; letter-spacing: 0.04em; text-transform: uppercase;">
                        @lang('View Product') <i class="las la-angle-right"></i>
                    </a>
                </div>

                <button type="button"
                        class="removeWishlist flex-shrink-0"
                        data-page="0"
                        data-id="{{ $wishlistitem->id }}"
                        data-pid="{{ $wProduct->id }}"
                        title="@lang('Remove')"
                        style="width: 32px; height: 32px; border-radius: 999px; border: 1px solid #EAD8D4; background: #FFFFFF; color: #78051F; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">
                    <i class="las la-trash-alt" style="font-size: 14px;"></i>
                </button>
            </div>
        @endif
    @empty
        <div class="text-center py-5 px-3">
            <div class="mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 999px; background: #FFF5F3; border: 1px solid #EAD8D4; display: inline-flex; align-items: center; justify-content: center; color: #78051F; font-size: 26px;">
                <i class="lar la-heart"></i>
            </div>
            <h6 class="mb-1" style="font-family: 'Cormorant', Georgia, serif; font-size: 1.4rem; font-weight: 600; color: #23181C;">@lang('Your wishlist is empty')</h6>
            <p class="text-muted mb-4" style="font-size: 13px;">@lang('Save your favourite silhouettes here to revisit them anytime.')</p>
            <a href="{{ route('product.all') }}" class="btn text-white fw-semibold px-4 py-2" style="background: linear-gradient(135deg, #78051F 0%, #590018 100%); border-radius: 999px; font-size: 13px;">
                @lang('Explore Collection')
            </a>
        </div>
    @endforelse

    @if ($wishlistCount && $wishlistCount > 9)
        <div class="text-center pt-2">
            <a href="{{ route('wishlist.page') }}" class="btn btn-sm text-white fw-semibold px-4 py-2" style="background: #5c0f1b; border-radius: 999px;">
                @lang('View All') ({{ $wishlistCount }})
            </a>
        </div>
    @endif
</div>
