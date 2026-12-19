(function ($) {
    'use strict';

    $.fn.productDetails = function ({
        productId,
        totalAttributes,
        stockQuantity,
        showStockQuantity,
        trackInventory,
        variantImageLoadUrl,
        checkStockUrl,
        addToCartUrl,
        csrfToken,
        allVariants = []
    }) {
        allVariants = allVariants || [];

        const addToCartButton = $(this).find($('.addToCart'));
        var initialized = false;
        let $scope = null;

        /* -----------------------------------------------------------------
         * Gallery (Faith PDP) — rebuild from JSON images array,
         * wire thumbnail / arrow / zoom / lightbox interactions.
         * ----------------------------------------------------------------- */
        function buildFaithGallery(images) {
            $scope = $('#variantImages');
            if (!$scope.length || !images || !images.length) return;

            let mainHtml = '';
            images.forEach((img, i) => {
                mainHtml += `<img class="faith-pdp-main-img" style="display:${i === 0 ? 'block' : 'none'}" src="${img.url}" alt="Product image ${i + 1}" data-img-idx="${i}">`;
            });

            let thumbHtml = '';
            images.forEach((img, i) => {
                thumbHtml += `<a href="${img.url}" class="media-item-nav faith-pdp-thumb ${i === 0 ? 'active' : ''}" data-media_id="${img.id}" data-img-idx="${i}"><img src="${img.url}" alt="thumbnail"></a>`;
            });

            $scope.html(`
                <div class="faith-pdp-gallery">
                    <div class="faith-pdp-main position-relative">
                        <div class="faith-pdp-main-wrap position-relative overflow-hidden">
                            ${mainHtml}
                            <button type="button" class="faith-pdp-arrow faith-pdp-prev" aria-label="Previous image"><i class="las la-angle-left"></i></button>
                            <button type="button" class="faith-pdp-arrow faith-pdp-next" aria-label="Next image"><i class="las la-angle-right"></i></button>
                            <button type="button" class="faith-pdp-zoom-btn" aria-label="Zoom image"><i class="las la-search-plus"></i></button>
                        </div>
                        <div class="faith-pdp-lightbox" aria-hidden="true">
                            <button type="button" class="faith-pdp-lightbox-close" aria-label="Close"><i class="las la-times"></i></button>
                            <img class="faith-pdp-lightbox-img" src="" alt="">
                        </div>
                    </div>
                    <div class="faith-pdp-thumbs">${thumbHtml}</div>
                </div>`);

            initFaithGalleryInteractions();
        }

        function initFaithGalleryInteractions() {
            const $gal = $('#variantImages .faith-pdp-gallery');
            if (!$gal.length) return;

            const $thumbs = $gal.find('.faith-pdp-thumb');
            const $mains = $gal.find('.faith-pdp-main-img');
            const $wrap = $gal.find('.faith-pdp-main-wrap');

            function setSlide(idx) {
                const count = $mains.length;
                if (!count) return;
                idx = (idx + count) % count;
                $mains.hide().eq(idx).show();
                $thumbs.removeClass('active').eq(idx).addClass('active');
                const active = $thumbs.eq(idx);
                if (active.length && active[0].scrollIntoView) {
                    active[0].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                }
                $gal.data('current-slide', idx);
            }

            $thumbs.off('click.faith').on('click.faith', function (e) {
                e.preventDefault();
                setSlide(parseInt($(this).data('img-idx'), 10) || 0);
            });

            $gal.find('.faith-pdp-prev').off('click.faith').on('click.faith', function () {
                setSlide(($gal.data('current-slide') || 0) - 1);
            });
            $gal.find('.faith-pdp-next').off('click.faith').on('click.faith', function () {
                setSlide(($gal.data('current-slide') || 0) + 1);
            });

            // Hover 2x cursor-tracking zoom on the main image (desktop only)
            $wrap.off('mouseenter.faith mousemove.faith mouseleave.faith');
            $wrap.on('mouseenter.faith', function () {
                if (window.innerWidth < 992) return;
                $mains.filter(':visible').css({
                    transform: 'scale(2)',
                    transition: 'transform 0.35s cubic-bezier(0.16,1,0.3,1)',
                    transformOrigin: 'center center'
                });
            });
            $wrap.on('mousemove.faith', function (e) {
                if (window.innerWidth < 992) return;
                const rect = $wrap[0].getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                $mains.filter(':visible').css('transformOrigin', `${x}% ${y}%`);
            });
            $wrap.on('mouseleave.faith', function () {
                $mains.filter(':visible').css('transform', 'scale(1)');
            });

            // Lightbox (open via zoom button or double-click main image)
            function openLightbox() {
                const $cur = $mains.filter(':visible').first();
                const lb = $gal.find('.faith-pdp-lightbox');
                lb.find('.faith-pdp-lightbox-img').attr('src', $cur.attr('src'));
                lb.addClass('is-open').attr('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function closeLightbox() {
                const lb = $gal.find('.faith-pdp-lightbox');
                lb.removeClass('is-open').attr('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
            $gal.find('.faith-pdp-zoom-btn').off('click.faith').on('click.faith', openLightbox);
            $gal.find('.faith-pdp-lightbox-close').off('click.faith').on('click.faith', closeLightbox);
            $gal.find('.faith-pdp-lightbox').off('click.faith').on('click.faith', function (e) {
                if (e.target === this) closeLightbox();
            });
        }

        function init() {
            if (initialized) return;
            setStockBadge(trackInventory, stockQuantity, showStockQuantity);
            addEventListeners();
            updateInitialAvailability();
            initFaithGalleryInteractions();
            initialized = true;
        }

        function updateInitialAvailability() {
            if (!allVariants || allVariants.length === 0) return;

            const allButtons = $(".attributeBtn");
            const availableAttrIds = new Set();
            allVariants.forEach(variant => {
                if (variant.manage_stock ? variant.in_stock > 0 : true) {
                    variant.attribute_values.forEach(attrId => {
                        availableAttrIds.add(attrId);
                    });
                }
            });

            allButtons.each(function() {
                const button = $(this);
                const attrData = button.data('attribute');
                const isAvailable = availableAttrIds.has(attrData.id);

                if (!isAvailable) {
                    button.addClass("disabled unavailable").attr("disabled", true);
                } else {
                    button.removeClass("disabled unavailable").attr("disabled", false);
                }
            });
        }

        function setSku(sku) {
            $('#productSku').text(sku);
        }

        function setProductPrice(priceContent) {
            $('#productPrice').html(priceContent);
        }

        function setStockBadge(trackInventory, stockQuantity = 'INFINITY', showStockQuantity = false) {
            var stockBadge = $('#stockBadge');
            stockBadge.removeClass('badge badge--success badge--danger').empty();

            if (!trackInventory) {
                stockBadge.hide();
                return;
            }

            let content;
            let badge;

            if (stockQuantity > 0) {
                content = showStockQuantity ? `In Stock: ${stockQuantity}` : 'Available in Stock';
                badge = 'badge badge--success';
            } else {
                content = `Out of Stock`;
                badge = 'badge badge--danger';
            }

            stockBadge.text(content).addClass(badge).show();
        }

        function checkStockAvailability(attributeArray) {
            return $.get(checkStockUrl, {
                attribute_values: attributeArray.sort()
            });
        }

        function loadVariantImages(attributeArray, productId) {
            const url = variantImageLoadUrl.replace(':productId', productId);

            $.get(url, { attribute_values: JSON.stringify(attributeArray) }).done((response) => {
                if (!response.error && response.images && response.images.length) {
                    buildFaithGallery(response.images);

                    const activeElements = $('.attributeBtn.active');
                    const mediaId = activeElements.filter(function () {
                        return $(this).data('media_id') > 0;
                    }).data('media_id');
                    if (mediaId) {
                        $(document).find(`.media-item-nav[data-media_id=${mediaId}]`).click();
                    }
                }
            });
        }

        function findMatchingVariant(attrIds) {
            if (!allVariants || !allVariants.length) return null;
            const target = attrIds.map(String).sort().join(',');
            return allVariants.find(v => {
                if (!Array.isArray(v.attribute_values)) return false;
                return v.attribute_values.map(String).sort().join(',') === target;
            }) || null;
        }

        function syncStickyBars(variantId, isDisabled, formattedPrice) {
            const $stickyAddBtn = $('#tsbStickyAddBtn');
            if ($stickyAddBtn.length) {
                if (variantId) {
                    $stickyAddBtn.attr('data-variant_id', variantId);
                }
                $stickyAddBtn.prop('disabled', !!isDisabled);
            }

            const $stickyDd = $('#tsbStickyVariantDropdown');
            if ($stickyDd.length && variantId) {
                const $opt = $stickyDd.find(`.tsb-custom-option[data-value="${variantId}"]`);
                if ($opt.length) {
                    $stickyDd.find('.tsb-custom-option').removeClass('is-selected').attr('aria-selected', 'false');
                    $opt.addClass('is-selected').attr('aria-selected', 'true');
                    $('#tsbStickySelectedLabel').text($opt.attr('data-label') || '');
                }
            }

            const $mobileBtns = $('#mobileStickyAddBtn, #mobileStickyBuyBtn');
            if ($mobileBtns.length) {
                if (variantId) {
                    $mobileBtns.attr('data-variant_id', variantId);
                }
                $mobileBtns.prop('disabled', !!isDisabled);
            }

            if (formattedPrice) {
                $('#mobileStickyPrice').html(formattedPrice);
                $('#faithDstickPrice').html(formattedPrice);
            }
        }

        function attributeClickHandler(e) {
            const button = $(e.currentTarget);

            if (button.hasClass("disabled")) return;

            const attributes = [];
            const mediaId = button.data('media_id');

            if (mediaId) {
                $(`.media-item-nav[data-media_id=${mediaId}]`).click();
            }

            button.closest('.attributeValueArea').find('.attributeBtn').removeClass('active');
            button.addClass('active');

            const attrText = button.attr('data-label') || button.attr('title') || button.text().trim();
            button.closest('.attributeValueArea').find('.selected-attr-label').text(attrText);

            const activeAttributes = $(document).find('.attributeBtn.active');

            updateAttributeAvailability(activeAttributes);

            if (activeAttributes.length === (totalAttributes * 1)) {
                $('#productPrice').css({ 'opacity': '0.55', 'transition': 'opacity 0.15s ease' });

                const attributeArray = activeAttributes.map(function (i, element) {
                    return $(element).data('attribute').id;
                }).get();

                loadVariantImages(attributeArray, productId);

                activeAttributes.each(function (_, attr) {
                    attributes.push($(attr).data('attribute').id.toString());
                });

                const matchedVariant = findMatchingVariant(attributeArray);
                const matchedVariantId = matchedVariant ? matchedVariant.id : null;

                checkStockAvailability(attributes)
                    .done((response) => {
                        if (response.status == 'error' || response.status === false) {
                            addToCartButton.attr('disabled', true);
                            setStockBadge(true, 0);
                            setSku(response.sku ?? 'Not Available');
                            syncStickyBars(response.variant_id || matchedVariantId, true, null);
                        } else {
                            setProductPrice(response.formatted_price);

                            if (response.regular_price && response.price && (response.regular_price > response.price)) {
                                let saveAmt = response.regular_price - response.price;
                                let savePct = Math.round((saveAmt / response.regular_price) * 100);
                                $('#saveBadge').text('SAVE ' + savePct + '%').removeClass('d-none');
                            } else {
                                $('#saveBadge').addClass('d-none');
                            }

                            const availStock = (response.in_stock !== undefined) ? parseInt(response.in_stock, 10) : parseInt(response.stock_quantity, 10);
                            const isTracked = response.track_inventory !== undefined ? !!response.track_inventory : trackInventory;
                            const hasStock = isNaN(availStock) ? true : availStock > 0;

                            if (!isTracked) {
                                setStockBadge(false);
                                addToCartButton.attr('disabled', response.price == null);
                            } else {
                                setStockBadge(true, availStock, !!response.show_stock);
                                addToCartButton.attr('disabled', response.price == null || !hasStock);
                            }

                            syncStickyBars(
                                response.variant_id || matchedVariantId,
                                addToCartButton.prop('disabled'),
                                response.formatted_price
                            );
                        }
                        $('#productPrice').css('opacity', '1');
                    })
                    .fail(() => {
                        $('#productPrice').css('opacity', '1');
                    });
            }
        }

        function updateAttributeAvailability(activeAttributes) {
            const activeAttributeIds = activeAttributes.map((i, el) => $(el).data('attribute').id).get();

            $('.attributeValueArea').each(function () {
                const attributeArea = $(this);
                if (attributeArea.find('.attributeBtn.active').length > 0) return;

                attributeArea.find('.attributeBtn').each(function () {
                    const button = $(this);
                    const buttonAttrId = button.data('attribute').id;
                    const testAttributes = [...activeAttributeIds, buttonAttrId];

                    const isAvailable = allVariants.some(variant => {
                        const variantAttrs = new Set(variant.attribute_values.map(String));
                        const hasAllAttrs = testAttributes.every(attr => variantAttrs.has(String(attr)));
                        return hasAllAttrs && (variant.manage_stock ? variant.in_stock > 0 : true);
                    });

                    if (!isAvailable) {
                        button.addClass('disabled unavailable').attr('disabled', true);
                    } else {
                        button.removeClass('disabled unavailable').attr('disabled', false);
                    }
                });
            });
        }

        function addEventListeners() {
            $(document).off('click', '.attributeBtn').on('click', '.attributeBtn', (e) => attributeClickHandler(e));
        }

        init();

        return this;

    };

    })(jQuery);
