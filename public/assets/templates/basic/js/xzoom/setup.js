function initializeXZOOM() {
  var isDesktop = window.innerWidth >= 992;

  // Mobile / Tablet devices (< 992px): Completely disable xzoom lens, previews and popups
  if (!isDesktop) {
    // Destroy any existing xzoom artifacts and popups
    $('.xzoom-preview, .xzoom-lens, .xzoom-source, .xzoom-loading, .mfp-bg, .mfp-wrap').remove();
    $('.xzoom5').off();
    $('#xzoom-magnific').off();

    // Prevent default click on main image so no modal/popup opens
    $('#xzoom-magnific').on('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
    });

    // Seamless thumbnail switcher for mobile: changes image in-place with zero popup/zoom
    $(document).off('click.mobileThumb', '.media-item-nav').on('click.mobileThumb', '.media-item-nav', function (e) {
      e.preventDefault();
      e.stopPropagation();
      e.stopImmediatePropagation();

      var targetSrc = $(this).attr('href') || $(this).find('img').attr('xpreview');
      if (targetSrc) {
        $('#xzoom-magnific').attr('src', targetSrc);
        $('#xzoom-magnific').attr('xoriginal', targetSrc);
      }
      $('.media-item-nav').removeClass('active');
      $(this).addClass('active');
    });

    return;
  }

  // Desktop Only (>= 992px): Normal hover zoom lens
  try {
    $('.xzoom5, .xzoom-gallery5').xzoom({
      tint: '#78051F',
      tintOpacity: 0.1,
      Xoffset: 20,
      zoomWidth: 460,
      zoomHeight: 460,
      scroll: false,
      adaptive: false,
      lensCollision: true
    });
  } catch (err) {
    // fallback if xzoom plugin not ready
  }

  // Desktop thumbnail switcher
  $(document).off('click.desktopThumb', '.media-item-nav').on('click.desktopThumb', '.media-item-nav', function (e) {
    e.preventDefault();
    var targetSrc = $(this).attr('href') || $(this).find('img').attr('xpreview');
    if (targetSrc) {
      $('#xzoom-magnific').attr('src', targetSrc);
      $('#xzoom-magnific').attr('xoriginal', targetSrc);
    }
    $('.media-item-nav').removeClass('active');
    $(this).addClass('active');
  });

  // Desktop click on main image - prevent popup
  $('#xzoom-magnific').off('click.magnific').on('click.magnific', function (e) {
    e.preventDefault();
  });
}

// Initialize on load and resize
$(document).ready(function () {
  initializeXZOOM();
});

var resizeTimer;
$(window).on('resize', function () {
  clearTimeout(resizeTimer);
  resizeTimer = setTimeout(function () {
    initializeXZOOM();
  }, 200);
});
