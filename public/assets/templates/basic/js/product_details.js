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

        const addToCartButton = $(this).find($(".addToCart"));
        var initialized = false;

        function init() {
            if (initialized) return;
            setStockBadge(trackInventory, stockQuantity, showStockQuantity);
            addEventListeners();
            updateInitialAvailability(); // Out of stock buttons ko disable karega
            initialized = true;
        }

        // NEW FUNCTION: Sirf out of stock variants ko disable karo
        function updateInitialAvailability() {
            if (!allVariants || allVariants.length === 0) return;
            
            // Get all attribute buttons
            const allButtons = $(".attributeBtn");
            
            // Create a set of all available attribute IDs from variants that are in stock
            const availableAttrIds = new Set();
            allVariants.forEach(variant => {
                if (variant.manage_stock ? variant.in_stock > 0 : true) {
                    variant.attribute_values.forEach(attrId => {
                        availableAttrIds.add(attrId);
                    });
                }
            });

            // Update button states based on availability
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
            const previousMediaIds = [];

            $(document).find(`.media-item-nav`).each((index, element) => {
                previousMediaIds.push($(element).data('media_id'));
            });

            $.get(url, { attribute_values: JSON.stringify(attributeArray) }).done((response) => {
                if (!response.error) {
                    if (JSON.stringify(response.media_ids) != JSON.stringify(previousMediaIds)) {
                        if (typeof response.images === 'string' && response.images.trim() !== '') {
                            $('#variantImages').html(response.images);
                        }
                        if (typeof initializeXZOOM === 'function') initializeXZOOM();
                        if (typeof initImgSlider === 'function') initImgSlider();

                        let activeElements = $('.attributeBtn.active');
                        let filteredElements = activeElements.filter(function () {
                            return $(this).data('media_id') > 0;
                        });

                        $(document).find(`.media-item-nav[data-media_id=${filteredElements.data('media_id')}]`).click();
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

            // === SIMPLE LOGIC: Sirf final variant check karo ===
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

                            // Dynamically update SAVE pill badge
                            if (response.regular_price && response.price && (response.regular_price > response.price)) {
                                let saveAmt = response.regular_price - response.price;
                                let savePct = Math.round((saveAmt / response.regular_price) * 100);
                                if (response.formatted_regular_price) {
                                    $('#productRegularPrice').text(response.formatted_regular_price).removeClass('d-none');
                                }
                                $('#saveBadge').text('SAVE ' + savePct + '%').removeClass('d-none');
                            } else {
                                $('#productRegularPrice').addClass('d-none');
                                $('#saveBadge').addClass('d-none');
                            }

                            if (!response.track_inventory) {
                                setStockBadge(response.track_inventory);
                                addToCartButton.attr('disabled', false);
                            } else {
                                setStockBadge(response.track_inventory, response.stock_quantity, response.show_stock);
                                addToCartButton.attr('disabled', response.price == null);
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
                if (attributeArea.find('.attributeBtn.active').length > 0) return; // Skip attributes that are already selected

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