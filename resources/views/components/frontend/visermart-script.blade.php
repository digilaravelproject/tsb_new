<script>
    'use strict';
    const cartCountElement = $('.cartItemCount, .cart-count');
    const quickViewModal = $('#quickView');

    const getCartCount = () => $.get("{{ route('cart.items.count') }}");
    const getCartSubtotal = () => $.get("{{ route('cart.items.subtotal') }}");
    const getCartData = () => $.get("{{ route('cart.shortlist') }}");

    const absoluteValue = (amount) => {
        return Math.abs(parseFloat(amount).toFixed(2));
    }

    const setCartCount = (count = null) => {
        if (count === null) {
            getCartCount().then((response) => setCartCount(response?.count ?? response));
            return;
        }

        const numericCount = Number(count?.count ?? count) || 0;
        const $badges = $('.cartItemCount, .cart-count');
        if (numericCount > 0) {
            $badges.text(numericCount).removeClass('d-none');
        } else {
            $badges.text(0).addClass('d-none');
        }
    }

    const setCartSubtotal = (amount = null) => {
        if (amount === null) {
            getCartSubtotal().then((response) => updateSubtotal(response));
        }
        amount = absoluteValue(amount ?? 0);
        updateSubtotal(amount);
    }

    const updateSubtotal = function(amount) {
        $('.cartSubtotal').text(amount);
    }

    const setPartialCart = (cartData) => {
        if (!cartData) {
            refreshSmartCart();
            return;
        }

        $('.cart--products').html(cartData);
        if (typeof lazyload === 'function') lazyload();
    }

    const refreshSmartCart = () => {
        $.get("{{ route('cart.partial') }}").done((res) => {
            if (res && res.partialCartData !== undefined) {
                $('.cart--products').html(res.partialCartData);
                if (typeof setCartCount === 'function') setCartCount(res.cartItemCount);
                if (typeof setCartSubtotal === 'function') setCartSubtotal(res.cartSubtotal);
                if (typeof lazyload === 'function') lazyload();
            }
        });
    };

    $(document).ready(() => {
        refreshSmartCart();
    });

    $(document).on('click', '.tsb-qty-btn', function() {
        const id = $(this).data('id');
        const qty = $(this).data('qty');
        const url = "{{ route('cart.update', ':id') }}".replace(':id', id);
        $.post(url, { _token: "{{ csrf_token() }}", quantity: qty }).done(() => refreshSmartCart());
    });

    $(document).on('click', '.tsb-remove-btn', function() {
        const id = $(this).data('id');
        const url = "{{ route('cart.remove', ':id') }}".replace(':id', id);
        $.post(url, { _token: "{{ csrf_token() }}" }).done(() => refreshSmartCart());
    });

    $(document).on('click', '.tsb-upsell-add', function() {
        const productId = $(this).data('product-id');
        const url = "{{ route('cart.add', ':id') }}".replace(':id', productId);
        $.post(url, { _token: "{{ csrf_token() }}", quantity: 1 }).done((res) => {
            if (res.partialCartData) {
                setPartialCart(res.partialCartData);
                if (typeof setCartCount === 'function') setCartCount(res.cartItemCount);
                if (typeof setCartSubtotal === 'function') setCartSubtotal(res.cartSubtotal);
            } else {
                refreshSmartCart();
            }
            notify('success', res.message || 'Added to cart');
        });
    });

    const getCompareData = () => {
        $.get("{{ route('compare.count') }}").done((response) => {
            if (response.total) {
                $('.compare-count').text(response.total);
                $('.compare-count').removeClass('d-none');
            } else {
                $('.compare-count').addClass('d-none');
            }
        });
    }

    const getWishlistData = () => {
        $.get("{{ route('wishlist.shortlist') }}").done((response) => {

            $('.wish--products').html(response);
            lazyload();
        });
    }

    const getWishlistTotal = () => {
        $.get("{{ route('wishlist.items.count') }}").done((response) => {
            if (response > 0) {
                $('.wishlist-count').text(response).removeClass('d-none');
            } else {
                $('.wishlist-count').addClass('d-none');
            }
        });
    }

    const removeFromCartHandler = function() {
        const couponAmount = Number($('#couponAmount').text());

        if (couponAmount > 0) {
            notify('info', 'Applied coupon has been removed');
            $('.couponContent').hide();
            $('#couponAmount').text(0);
        }

        const parent = $(this).parents('.cartItem');
        const subTotal = Number($('.cartSubtotal').first().text());
        const thisPrice = Number(parent.find('.totalPrice').text());

        const sidebarCart = $(this).parents('.cart--products');

        const data = {
            _token: `{{ csrf_token() }}`
        };

        const action = `{{ route('cart.remove', '') }}/${$(this).data('id')}`;

        $.post(action, data,
            function(response) {
                if (response.status == 'success' || response.status === true) {
                    parent.remove();

                    if (thisPrice) {
                        $('.cartSubtotal').text((subTotal - thisPrice).toFixed(2));
                        $('#finalTotal').text((subTotal - thisPrice).toFixed(2));
                    }

                    if ($(".cartItem").length == 0) {
                        if (sidebarCart.length == 0) {
                            $(".cart-container").replaceWith(`
                            <div class="tsb-empty-cart-card">
                                <div class="mb-3" style="width: 72px; height: 72px; border-radius: 999px; background: #FFF5F3; border: 1px solid #EAD8D4; display: inline-flex; align-items: center; justify-content: center; color: #78051F; font-size: 30px;">
                                    <i class="las la-shopping-bag"></i>
                                </div>
                                <h5 style="font-family: 'Cormorant', Georgia, serif; font-size: 1.8rem; font-weight: 600; color: #23181C;">@lang('Your shopping bag is empty')</h5>
                                <p class="text-muted mb-4" style="font-size: 0.94rem;">@lang('Explore our curated silhouettes and add your favourites to continue.')</p>
                                <a href="{{ route('product.all') }}" class="tsb-checkout-cta-btn" style="display: inline-flex; width: auto;">@lang('Browse Collection')</a>
                            </div>
                            `);

                            $('.cart-next-step').remove();
                        } else {
                            sidebarCart.html(`
                            <div class="single-product-item no_data">
                                <div class="no_data-thumb">
                                    <img src="{{ getImage('assets/images/empty_cart.png') }}" alt="@lang('Empty Cart')">
                                </div>
                                <h6>@lang('Your cart is empty')</h6>
                            </div>
                            `);
                        }
                    }

                    setCartCount(response.cartItemCount ?? response.count ?? 0);
                } else {
                    notify(response.status, response.message);
                }
            }
        );
    }


    const updateCart = (quantity, cartItem) => {
        let couponAmount = Number($('#couponAmount').text());
        if (couponAmount > 0) {
            notify('info', 'Applied coupon has been removed');
            $('#couponAmount').text(0)
            $('.couponContent').hide();
        }


        let unitPrice = Number(cartItem.data().price);

        const data = {
            _token: `{{ csrf_token() }}`,
            quantity: quantity
        }

        $.post(`{{ route('cart.update', '') }}/${cartItem.data().id}`, data,
            function(response) {
                if (response.status === 'error' || response.status === false) {
                    if (response.quantity !== undefined) {
                        cartItem.find('[name=quantity]').val(response.quantity);
                    }
                    notify('error', response.message || 'Could not update quantity.');
                } else {
                    cartItem.find('.totalPrice').text(absoluteValue(quantity * unitPrice));

                    let priceArray = $('.cartItem .totalPrice').map((i, element) => $(element).text()).get();
                    var subtotal = priceArray.reduce((acc, element) => acc + Number(element), 0);

                    $('.cartSubtotal').text(absoluteValue(subtotal));

                    var finalAmount = subtotal - absoluteValue($('#couponAmount').text());
                    $('#finalTotal').text(absoluteValue(finalAmount));
                    if (response.cartItemCount !== undefined || response.count !== undefined) {
                        setCartCount(response.cartItemCount ?? response.count);
                    }

                    if (quantity > 1) {
                        cartItem.find('.qtyButton.minus').removeAttr('disabled');
                    } else {
                        cartItem.find('.qtyButton.minus').attr('disabled', true);
                    }
                }
            }
        ).fail(function(xhr) {
            const msg = xhr.responseJSON?.message
                || (xhr.responseJSON?.errors ? Object.values(xhr.responseJSON.errors).flat()[0] : null)
                || 'Failed to update cart quantity.';
            notify('error', msg);
        });
    }

    const quantityButtonClickHandler = function() {
        const parent = $(this).parent();
        let qty = parent.find("input").val() * 1;
        qty = $(this).hasClass('plus') ? ++qty : --qty;
        qty = qty < 1 ? 1 : qty;

        parent.find("input").val(qty);

        if ($(this).parent().data('update') != 'no') {
            updateCart(qty, $(this).parents('.cartItem'));
        }

        if (qty > 1) {
            parent.find(".minus").removeAttr('disabled');
        } else {
            parent.find(".minus").attr('disabled', true);
        }
    }

    const applyCouponClickHandler = () => {
        var code = $('input[name=coupon_code]').val();
        var subtotal = absoluteValue($('.cartSubtotal').first().text());

        if (!code) {
            notify('error', 'Coupon field is required');
            return false;
        }

        const data = {
            _token: `{{ csrf_token() }}`,
            code: code,
            subtotal: subtotal,
            categories: @json(@$productCategories),
        }

        $.post("{{ route('cart.coupon.apply') }}", data).done((response) => {
            const isOk = response.status === 'success' || response.status === true;
            notify(isOk ? 'success' : 'error', response.message || 'Coupon update');
            if (isOk) {
                let couponAmount = Number(response.amount ?? response.discount ?? 0);
                if (couponAmount > subtotal) {
                    couponAmount = subtotal;
                }

                $('#couponAmount').text(couponAmount);
                $('.couponCode').text(response.coupon_code || code);
                $('#finalTotal').text(absoluteValue((subtotal - couponAmount)));
                $('[name=coupon_code]').val('');
                $('.couponContent').removeClass('d-none').hide().show('300');
                $('#applyCoupon').attr('disabled', true);
            }
        }).fail((xhr) => {
            const msg = xhr.responseJSON?.message
                || (xhr.responseJSON?.errors ? Object.values(xhr.responseJSON.errors).flat()[0] : null)
                || 'Invalid or expired coupon code.';
            notify('error', msg);
        });
    }

    const couponCodeKeyHandler = (event) => {
        if (event.keyCode == 13) {
            applyCouponClickHandler();
        }
    }

    const removeCouponClickHandler = () => {
        $.post(`{{ route('cart.coupon.remove') }}`, {
            _token: `{{ csrf_token() }}`
        }).done((response) => {
            if (response.status == 'success' || response.status === true) {
                notify('success', response.success || response.message || 'Coupon removed.');
                $('#finalTotal').text(absoluteValue($('.cartSubtotal').first().text()));
                $('.couponContent').hide('slow');
                $('input[name=coupon_code]').val('');
                $('#applyCoupon').removeAttr('disabled');
            }
        });
    }

    const addToWishlistClickHandler = function() {
        const button = $(this);
        const productId = $(this).data('id');

        let products = $(`.addToWishlist[data-id="${productId}"]`);

        const data = {
            _token: `{{ csrf_token() }}`
        }

        $.post(`{{ route('wishlist.add', '') }}/${productId}`, data).done((response) => {
            const isOk = response.status === 'success' || response.status === true;
            if (isOk) {
                getWishlistData();
                getWishlistTotal();
                $.each(products, function(i, product) {
                    const $el = $(product);
                    $el.addClass('active');
                    $el.find('i').removeClass('lar').addClass('las');
                });
            }
            notify(isOk ? 'success' : 'error', response.message || 'Added to wishlist');
        });

    }

    const removeFromWishlistClickHandler = function(e) {

        const id = $(this).data('id');
        const productId = $(this).data('pid');
        let page = $(this).data('page');
        let parent = $(this).closest('.wishlistItem');

        const data = {
            _token: `{{ csrf_token() }}`
        }

        $.post(`{{ route('wishlist.remove', '') }}/${id}`, data).done((response) => {
            if (response.status === 'success') {
                getWishlistData();
                getWishlistTotal();


            } else {
                notify(response.status, response.message);
            }

            if (productId) {
                let products = $(`.addToWishlist[data-id="${productId}"]`);
                $.each(products, function(i, v) {

                    if ($(v).parents('.product-wishlist').find('.wishlist-label').length) {
                        $(v).parents('.product-wishlist').find('.wishlist-label').text("@lang('Add to Wishlist')")
                    }

                    if ($(v).hasClass('active')) {
                        $(v).removeClass('active');
                    }
                });
            }
            if (page == 1) {
                if (id == 0) {
                    $('.wishlist-row').html(`<x-dynamic-component :component="frontendComponent('empty-message')" />`);
                    $('.removeAllBtn').remove();
                    lazyload();
                } else {
                    parent.hide(300);
                }
            }
        });
    }

    const addToCompareClickHandler = function() {
        let productId = $(this).data('id');
        let products = $(`.addToCompare[data-id="${productId}"]`);

        $.ajax({
            url: "{{ route('compare.add') }}",
            method: "POST",
            data: {
                product_id: productId,
                _token: `{{ csrf_token() }}`
            },
            success: function(response) {
                const isOk = response.status === 'success' || response.status === true || Boolean(response.success);
                if (isOk) {
                    getCompareData();

                    $.each(products, function(i, product) {
                        $(product).toggleClass('active');
                    });

                    notify('success', response.message || response.success || 'Compare list updated.');
                } else {
                    notify('error', response.message || response.error || 'Could not update compare list.');
                }
            },
            error: function(xhr) {
                notify('error', xhr.responseJSON?.message || 'Failed to update compare list.');
            }
        });
    }

    quickViewModal.on('show.bs.modal', function() {
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
    }).on('hidden.bs.modal', function() {
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
    });

    const quickViewClickHandler = function() {
        const slug = $(this).data('product');
        const detailUrl = `{{ route('product.detail', '') }}/${slug}`;
        const skeletonHtml = `
            <div class="row g-4 align-items-start faith-qv-skeleton">
                <div class="col-12 col-lg-5">
                    <div class="faith-skel-box faith-skel-img"></div>
                    <div class="d-flex gap-2 mt-3">
                        <div class="faith-skel-box faith-skel-thumb"></div>
                        <div class="faith-skel-box faith-skel-thumb"></div>
                        <div class="faith-skel-box faith-skel-thumb"></div>
                        <div class="faith-skel-box faith-skel-thumb"></div>
                    </div>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="faith-skel-box faith-skel-title"></div>
                    <div class="faith-skel-box faith-skel-price mt-3"></div>
                    <div class="faith-skel-box faith-skel-line mt-3"></div>
                    <div class="faith-skel-box faith-skel-line mt-2"></div>
                    <div class="faith-skel-box faith-skel-line short mt-2"></div>
                    <div class="d-flex gap-2 mt-4">
                        <div class="faith-skel-box faith-skel-circle"></div>
                        <div class="faith-skel-box faith-skel-circle"></div>
                        <div class="faith-skel-box faith-skel-circle"></div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <div class="faith-skel-box faith-skel-pill"></div>
                        <div class="faith-skel-box faith-skel-pill"></div>
                        <div class="faith-skel-box faith-skel-pill"></div>
                    </div>
                    <div class="faith-skel-box faith-skel-btn mt-4"></div>
                </div>
            </div>`;
        quickViewModal.find('.modal-body').html(skeletonHtml);
        quickViewModal.modal('show');

        $.get(`${detailUrl}?quick_view=1`).done((response) => {
            quickViewModal.find('.modal-body').html(response);
            const $body = quickViewModal.find('.modal-body');
            $body.find('.preloader').remove();

            const $summary = $body.find('.product-summary');
            if ($summary.length) {
                $summary.after(`<a href="${detailUrl}" class="faith-qv-readmore">Read more</a>`);
            }

            // Build clean Faith-style main image + arrows + horizontal thumbnail strip
            // (skip when the server-rendered Faith PDP gallery is already present)
            const buildFaithQvGallery = () => {
                const $gal = $body.find('.sticky-image-gallery');
                if ($gal.find('.faith-qv-gallery').length) return;
                if ($gal.find('.faith-pdp-gallery').length || $gal.find('.faith-pdp-media').length) return;
                const imgUrls = [];
                $gal.find('img').each(function() {
                    const src = $(this).attr('data-src') || $(this).attr('src');
                    if (src && !src.includes('data:image') && !imgUrls.includes(src)) {
                        imgUrls.push(src);
                    }
                });
                if (!imgUrls.length) return;

                let galleryHtml = `<div class="faith-qv-gallery"><div class="faith-qv-main-wrap"><img id="faithQvMainImg" src="${imgUrls[0]}" alt="Product">`;
                if (imgUrls.length > 1) {
                    galleryHtml += `<button type="button" class="faith-qv-arrow faith-qv-prev" aria-label="Previous">&#8598;</button><button type="button" class="faith-qv-arrow faith-qv-next" aria-label="Next">&#8599;</button>`;
                }
                galleryHtml += `</div>`;
                if (imgUrls.length > 1) {
                    galleryHtml += '<div class="faith-qv-thumbs">';
                    imgUrls.forEach((url, i) => {
                        galleryHtml += `<button type="button" class="faith-qv-thumb ${i === 0 ? 'is-active' : ''}" data-idx="${i}" data-src="${url}"><img src="${url}" alt="Thumbnail ${i + 1}"></button>`;
                    });
                    galleryHtml += '</div>';
                }
                galleryHtml += '</div>';
                $gal.html(galleryHtml);

                let currentIdx = 0;
                const setSlide = (idx) => {
                    currentIdx = (idx + imgUrls.length) % imgUrls.length;
                    const $thumbs = $gal.find('.faith-qv-thumb');
                    $thumbs.removeClass('is-active');
                    const $active = $thumbs.eq(currentIdx).addClass('is-active');
                    if ($active.length && $active[0].scrollIntoView) {
                        $active[0].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                    }
                    $('#faithQvMainImg').attr('src', imgUrls[currentIdx]);
                };
                $gal.find('.faith-qv-thumb').on('click', function() {
                    setSlide(parseInt($(this).data('idx'), 10) || 0);
                });
                $gal.find('.faith-qv-prev').on('click', () => setSlide(currentIdx - 1));
                $gal.find('.faith-qv-next').on('click', () => setSlide(currentIdx + 1));
            };

            buildFaithQvGallery();
            const galObserver = new MutationObserver(() => buildFaithQvGallery());
            const galEl = $body.find('.sticky-image-gallery')[0];
            if (galEl) galObserver.observe(galEl, { childList: true });

            // Ensure variant buttons toggle active state & label cleanly
            $body.find('.sinderella-variant-btn').on('click', function() {
                const $wrap = $(this).closest('.attributeValueArea');
                $wrap.find('.sinderella-variant-btn').removeClass('active');
                $(this).addClass('active');
                const lbl = $(this).data('label');
                if (lbl) $wrap.find('.selected-attr-label').text(lbl);
            });

            // Replace View Full Details with Faith-style Share Row
            const $viewFullBtnWrap = $body.find('a:contains("View Full Details")').parent();
            const shareHtml = `
                <div class="faith-qv-share-box">
                    <div class="faith-qv-share-left">
                        <span>Share:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(detailUrl)}" target="_blank" aria-label="Facebook"><i class="lab la-facebook-f"></i></a>
                        <a href="https://pinterest.com/pin/create/button/?url=${encodeURIComponent(detailUrl)}" target="_blank" aria-label="Pinterest"><i class="lab la-pinterest-p"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=${encodeURIComponent(detailUrl)}" target="_blank" aria-label="X"><i class="fab fa-x-twitter"></i></a>
                        <button type="button" class="faith-qv-copy-link" aria-label="Copy link" title="Copy link"><i class="las la-link"></i></button>
                    </div>
                    <a href="${detailUrl}" class="faith-qv-need-help">Need help?</a>
                </div>`;
            if ($viewFullBtnWrap.length) {
                $viewFullBtnWrap.replaceWith(shareHtml);
            } else if (!$body.find('.faith-qv-share-box').length) {
                $body.find('.product-details-content').append(shareHtml);
            }
            $body.find('.faith-qv-copy-link').on('click', function() {
                if (navigator.clipboard) navigator.clipboard.writeText(detailUrl);
                notify('success', 'Product link copied!');
            });

            if (typeof setBackgroundImage === 'function') setBackgroundImage();
        });
    }

    const loadReviews = (url) => {

        $.get(url).done((response) => {
            $('#loadMoreBtn').remove();
            $('.review-area').append(response);
            lazyload();
        });
    }

    const loadMoreClickHandler = function() {
        $('#loadMoreBtn').html(`<i class="fa fa-spinner fa-spin"></i> @lang('Loading Reviews')`);
        loadReviews($(this).data('url'));
    }


    const quantityChangeHandler = function() {
        const parent = $(this).parent();
        let quantity = $(this).val();

        if (quantity == '' || quantity <= 0) {
            quantity = 1;
            $(this).val(quantity);
            parent.find('.minus').attr('disabled', true);
        } else if (quantity == 1) {
            parent.find('.minus').attr('disabled', true);
        } else {
            parent.find('.minus').removeAttr('disabled');
        }

        if ($(this).parent().data('update') != 'no') {
            updateCart(quantity, $(this).parents('.cartItem'));
        }
    }

    // add to cart handler
    function addToCartClickHandler() {
        let $btn = $(this);
        let productType = $btn.data('product_type');
        let productId = $btn.data('id');
        let variantId = $btn.attr('data-variant_id') || $btn.data('variant_id') || null;
        let attributeValues = $btn.parents('.product-details').find('.attributeBtn.active').map((i, element) => $(element).data('attribute').id).toArray();

        if (!variantId && attributeValues.length < 1) {
            attributeValues = $('.product-details .attributeBtn.active').map((i, element) => $(element).data('attribute').id).toArray();
        }

        // Support direct 1-click Add to Cart from cards with default variant attributes
        if (!variantId && attributeValues.length < 1 && $btn.attr('data-attributes')) {
            let directAttrs = $btn.attr('data-attributes');
            if (typeof directAttrs === 'string') {
                try { directAttrs = JSON.parse(directAttrs); } catch(e) {}
            }
            if (Array.isArray(directAttrs) && directAttrs.length > 0) {
                attributeValues = directAttrs;
            }
        }

        if (!variantId && productType == 2 && attributeValues.length < 1) {
            notify('error', 'Please select variants');
            return false;
        }

        let quantity = $btn.parent().find('[name=quantity]').val() || 1;
        if (quantity == null) {
            notify('error', 'The quantity field is required');
            return;
        }

        let origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i>');

        var data = {
            _token: "{{ csrf_token() }}",
            product_variant_id: variantId,
            attribute_values: attributeValues,
            quantity: quantity,
        }

        let addToCartUrl = "{{ route('cart.add', ':id') }}".replace(':id', productId);

        $.post(addToCartUrl, data).done((response) => {
            if (response.status === 'success' || response.status === true) {
                setPartialCart(response.partialCartData);
                setCartCount(response.cartItemCount);
                $('.cart-count').toggleClass('d-none', !(Number(response.cartItemCount) > 0));
                setCartSubtotal(response.cartSubtotal);
                notify('success', response.message);

                // Fly-to-cart animation from clicked Add to Cart button to Bag
                const $targetBag = $('.cart-button:visible').first();
                const $cardScope = $btn.closest('.faith-pcard, .faith-prow, .product-details-container, .product-card-wrapper');
                const $srcImg = $cardScope.length
                    ? $cardScope.find('#faithQvMainImg, .faith-pdp-main-img, .faith-pcard-img, .faith-prow-main-img, .sinderella-main-img, img').filter(':visible').first()
                    : $('.sinderella-main-img:visible, .faith-pdp-main-img:visible, .faith-pcard-img:visible, .faith-prow-main-img:visible, .product-gallery img:visible').first();
                if ($targetBag.length && $btn.length) {
                    const btnRect = $btn[0].getBoundingClientRect();
                    const bagRect = $targetBag[0].getBoundingClientRect();
                    const imgSrc = $srcImg.length ? $srcImg.attr('src') : '';
                    const $fly = (imgSrc ? $('<img />', { src: imgSrc }) : $('<div><i class="las la-shopping-bag"></i></div>')).css({
                        position: 'fixed',
                        zIndex: 99999,
                        top: (btnRect.top + btnRect.height / 2 - 34) + 'px',
                        left: (btnRect.left + btnRect.width / 2 - 34) + 'px',
                        width: '68px',
                        height: '68px',
                        objectFit: 'cover',
                        borderRadius: '12px',
                        border: '2px solid #ffffff',
                        boxShadow: '0 12px 28px rgba(0,0,0,0.28)',
                        opacity: 1,
                        pointerEvents: 'none',
                        transition: 'top 1.15s cubic-bezier(0.25, 0.8, 0.25, 1), left 1.15s cubic-bezier(0.25, 0.8, 0.25, 1), width 1.15s cubic-bezier(0.25, 0.8, 0.25, 1), height 1.15s cubic-bezier(0.25, 0.8, 0.25, 1), border-radius 1.15s ease, opacity 1.15s ease'
                    }).appendTo('body');

                    // Force reflow so browser paints initial position before animating
                    void $fly[0].offsetWidth;

                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            $fly.css({
                                top: (bagRect.top + bagRect.height / 2 - 14) + 'px',
                                left: (bagRect.left + bagRect.width / 2 - 14) + 'px',
                                width: '28px',
                                height: '28px',
                                borderRadius: '50%',
                                opacity: 0.75
                            });
                        });
                    });

                    setTimeout(() => {
                        $fly.remove();
                        $targetBag.first().trigger('click');
                    }, 1150);
                } else {
                    $('.cart-button').first().trigger('click');
                }
            } else {
                notify('error', response.message);
            }
        }).fail((xhr) => {
            const msg = (xhr.responseJSON && xhr.responseJSON.message)
                ? xhr.responseJSON.message
                : (xhr.status ? `Failed to add item to cart (${xhr.status})` : 'Failed to add item to cart');
            notify('error', msg);
        }).always(() => {
            $btn.prop('disabled', false).html(origHtml);
        });
    }

    const setCompareWishlistAndCartData = () => {
        $.ajax({
            type: "GET",
            url: "{{ route('product.compare.wishlist.cart.data') }}",
            dataType: "JSON",
            success: function(response) {
                const isOk = response.status === 'success' || response.status === true;
                if (isOk && response.data) {
                    let data = response.data;

                    if (data.compare_products > 0) {
                        $('.compare-count').text(data.compare_products);
                        $('.compare-count').removeClass('d-none');
                    } else {
                        $('.compare-count').addClass('d-none');
                    }

                    if (data.wishlist_products > 0) {
                        $('.wishlist-count').text(data.wishlist_products);
                        $('.wishlist-count').removeClass('d-none');
                    } else {
                        $('.wishlist-count').addClass('d-none');
                    }

                    $('.cartSubtotal').text(data.cart_subtotal.toFixed(2));

                    if(data.cart_products > 0) {
                        $('.header-middle .cartItemCount').text(data.cart_products).removeClass('d-none');
                    }else{
                        $('.header-middle .cartItemCount').text(0).addClass('d-none');
                    }

                    $('.cartItemCount').text(data.cart_products);

                } else {
                    console.warn(response.message);
                }
            }
        });
    }

    let isLoadedWishlistData = false;
    const wishBtnClickHandler = () => {
        if (isLoadedWishlistData) return false;
        $.ajax({
            type: "GET",
            url: "{{ route('wishlist.shortlist') }}",
            success: function(response) {
                $('.wish--products').html(response);
                lazyload();
                isLoadedWishlistData = true;
            }
        });
    }

    const cartBtnClickHandler = () => {
        refreshSmartCart();
    }

    $(document).on('click', '#loadMoreBtn', loadMoreClickHandler);
    $(document).on('click', '.quickViewBtn', quickViewClickHandler);
    $(document).on("click", ".qtyButton", quantityButtonClickHandler);
    $(document).on('click', ' #applyCoupon', applyCouponClickHandler);
    $(document).on('click', '.removeCart', removeFromCartHandler);
    $(document).on('click', '.removeCoupon', removeCouponClickHandler);
    $(document).on('click', '.addToWishlist', addToWishlistClickHandler);
    $(document).on('click', '.removeWishlist', removeFromWishlistClickHandler);
    $(document).on('click', '.addToCompare', addToCompareClickHandler);
    $(document).on('change, input', '[name=quantity]', quantityChangeHandler);
    $(document).on('keyup', '[name=coupon_code]', couponCodeKeyHandler);
    $(document).on('click', '.addToCart', addToCartClickHandler);
    $(document).on('click', '.wish-button', wishBtnClickHandler);
    $(document).on('click', '.cart-button', cartBtnClickHandler);

    lazyload();
    setCompareWishlistAndCartData();
</script>
