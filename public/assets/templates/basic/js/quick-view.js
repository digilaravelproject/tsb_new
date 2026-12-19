/* ==========================================================================
   FAITH DEMO QUICK VIEW MODAL (#quickView) — Standalone Component Script
   Handles skeleton loading, AJAX fetch (?quick_view=1), gallery arrows &
   thumbnails, variant active toggle, share/copy-link, and scroll lock.
   Completely isolated from the Product Detail Page (PDP).
   ========================================================================== */
(function ($) {
    'use strict';

    const quickViewModal = $('#quickView');
    if (!quickViewModal.length) return;

    const detailBaseUrl = (quickViewModal.data('detail-base-url') || '/product').replace(/\/$/, '');

    quickViewModal.on('show.bs.modal', function () {
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
    }).on('hidden.bs.modal', function () {
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
    });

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

    const buildFaithQvGallery = ($body) => {
        const $gal = $body.find('.sticky-image-gallery');
        if ($gal.find('.faith-qv-gallery').length) return;

        const imgUrls = [];
        $gal.find('img').each(function () {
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
        galleryHtml += '</div>';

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
            $gal.find('#faithQvMainImg').attr('src', imgUrls[currentIdx]);
        };

        $gal.find('.faith-qv-thumb').on('click', function () {
            setSlide(parseInt($(this).data('idx'), 10) || 0);
        });
        $gal.find('.faith-qv-prev').on('click', () => setSlide(currentIdx - 1));
        $gal.find('.faith-qv-next').on('click', () => setSlide(currentIdx + 1));
    };

    const quickViewClickHandler = function () {
        const slug = $(this).data('product');
        if (!slug) return;

        const detailUrl = `${detailBaseUrl}/${slug}`;
        quickViewModal.find('.modal-body').html(skeletonHtml);
        quickViewModal.modal('show');

        $.get(`${detailUrl}?quick_view=1`).done((response) => {
            const $body = quickViewModal.find('.modal-body');
            $body.html(response);
            $body.find('.preloader').remove();

            const $summary = $body.find('.product-summary');
            if ($summary.length && !$body.find('.faith-qv-readmore').length) {
                $summary.after(`<a href="${detailUrl}" class="faith-qv-readmore">Read more</a>`);
            }

            buildFaithQvGallery($body);
            const galEl = $body.find('.sticky-image-gallery')[0];
            if (galEl) {
                const galObserver = new MutationObserver(() => buildFaithQvGallery($body));
                galObserver.observe(galEl, { childList: true });
            }

            // Ensure variant buttons toggle active state & label cleanly inside Quick View
            $body.find('.sinderella-variant-btn').on('click', function () {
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

            $body.find('.faith-qv-copy-link').on('click', function () {
                if (navigator.clipboard) navigator.clipboard.writeText(detailUrl);
                if (typeof notify === 'function') notify('success', 'Product link copied!');
            });

            if (typeof setBackgroundImage === 'function') setBackgroundImage();
        });
    };

    $(document).off('click.faithQv', '.quickViewBtn').on('click.faithQv', '.quickViewBtn', quickViewClickHandler);
})(jQuery);
