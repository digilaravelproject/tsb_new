<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GoKwikController;
use App\Http\Controllers\MagicCheckoutDemoController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Storefront Pages
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/lgbtq', 'lgbtq')->name('lgbtq');
    Route::get('/categories', 'categories')->name('categories');
    Route::get('/brands', 'brands')->name('brands');
    Route::get('/offers', 'offers')->name('offers');
    Route::get('/offer-products', 'offers')->name('offer.products');
    Route::get('/track-order', 'orderTrack')->name('order.track');
    Route::post('/track-order', 'orderTrack')->name('track.order');
    Route::get('/about-us', 'about')->name('about');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact-submit', 'contactSubmit')->name('contact.submit');
    Route::get('/policy/{slug}', 'policyPages')->name('policy.pages');
    Route::post('/subscribe', 'subscribe')->name('subscribe');
    Route::post('/popup-submit', 'popupSubmit')->name('popup.submit');
    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');
    Route::get('/cookie-policy', 'cookiePolicy')->name('cookie.policy');
});

// Products & Catalog
Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'products')->name('product.all');
    Route::get('/products/{slug}', 'productByCategory')->name('product.by.category');
    Route::get('/category/{slug}/{id?}', fn (string $slug) => redirect()->route('product.by.category', $slug));
    Route::get('/product/{slug?}', 'productDetails')->name('product.detail');
    Route::get('/product/{slug}/stock-by-variant', 'stockByVariant')->name('product.variant.stock');
    Route::get('/images-by-variant/{productId}', 'imagesByVariant')->name('product.variant.image');
    Route::post('/product/{productId}/review', 'submitReview')->name('product.review.store');

    // Recently Viewed Products
    Route::post('/recently-viewed/remove', 'removeRecentlyViewed')->name('recently-viewed.remove');
    Route::post('/recently-viewed/clear', 'clearRecentlyViewed')->name('recently-viewed.clear');
    Route::get('/recently-viewed', 'getRecentlyViewed')->name('recently-viewed.list');
});

// Cart & Coupons
Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart.page');
    Route::post('/add-to-cart/{productId?}', 'add')->name('cart.add');
    Route::get('/cart/partial', 'partial')->name('cart.partial');
    Route::post('/cart-update/{id?}', 'update')->name('cart.update');
    Route::post('/remove-from-cart/{id?}', 'remove')->name('cart.remove');
    Route::get('/cart-shortlist', 'shortlist')->name('cart.shortlist');
    Route::get('/cart-items-count', 'itemsCount')->name('cart.items.count');
    Route::get('/cart-subtotal', 'subtotal')->name('cart.items.subtotal');
    Route::post('/apply-coupon', 'applyCoupon')->name('cart.coupon.apply');
    Route::post('/remove-coupon', 'removeCoupon')->name('cart.coupon.remove');
});

// Wishlist & Compare
Route::controller(WishlistController::class)->group(function () {
    Route::get('/wishlist', 'index')->name('wishlist.page');
    Route::post('/add-to-wishlist/{productId?}', 'add')->name('wishlist.add');
    Route::post('/remove-from-wishlist/{id?}', 'remove')->name('wishlist.remove');
    Route::get('/wishlist-items-count', 'itemsCount')->name('wishlist.items.count');
    Route::get('/wishlist-shortlist', 'shortlist')->name('wishlist.shortlist');
    Route::post('/add-to-compare/{productId?}', 'compareAdd')->name('compare.add');
    Route::get('/compare-count', 'compareCount')->name('compare.count');
    Route::get('/compare-wishlist-cart-data', 'compareWishlistCartData')->name('product.compare.wishlist.cart.data');
});

// Checkout, Razorpay & GoKwik
Route::controller(CheckoutController::class)->group(function () {
    Route::get('/checkout', 'index')->name('checkout.index');
    Route::get('/checkout/shipping-info', 'shippingInfo')->name('checkout.shipping.info');
    Route::post('/checkout/guest-info', 'storeGuestInfo')->name('checkout.guest.info.store');
    Route::post('/checkout/guest-shipping-info', 'storeShippingInfo')->name('checkout.guest.shipping.info.store');
    Route::post('/checkout/shipping-info', 'storeShippingInfo')->name('checkout.shipping.info.add');
    Route::get('/checkout/delivery-methods', 'deliveryMethods')->name('checkout.delivery.methods');
    Route::post('/checkout/delivery-methods', 'selectDeliveryMethod')->name('checkout.delivery.method.add');
    Route::get('/checkout/payment-methods', 'paymentMethods')->name('checkout.payment.methods');
    Route::post('/checkout/complete', 'complete')->name('checkout.complete');
    Route::post('/checkout/place-order', 'placeOrder')->name('checkout.place');
    Route::post('/checkout/razorpay/verify', 'razorpayVerify')->name('checkout.razorpay.verify');
    Route::get('/order-confirmation/{orderNumber}', 'confirmation')->name('checkout.confirmation');
    Route::get('/order-invoice/{orderNumber}', 'invoice')->name('checkout.invoice');
    Route::post('/gokwik/session', 'gokwikSession')->name('gokwik.session');
});

Route::controller(GoKwikController::class)->group(function () {
    Route::post('/api/gokwik/user/login', 'userLogin')->name('api.gokwik.user.login');
    Route::post('/api/gokwik/user/create', 'userCreate')->name('api.gokwik.user.create');
    Route::get('/api/gokwik/cart/{cartToken}', 'cartDetails')->name('api.gokwik.cart');
    Route::post('/gokwik/session-login', 'sessionLogin')->name('gokwik.session_login');
    Route::post('/gokwik/verify-payment', 'verifyPayment')->name('gokwik.verify_payment');
});

// Webhooks (CSRF-exempt in bootstrap/app.php)
Route::prefix('webhooks')->name('webhooks.')->controller(WebhookController::class)->group(function () {
    Route::post('/razorpay', 'razorpay')->name('razorpay');
    Route::post('/shiprocket', 'shiprocket')->name('shiprocket');
    Route::post('/gokwik', 'gokwik')->name('gokwik');
});

// Razorpay Magic Checkout Isolated Demo (api/magic-demo/* is CSRF-exempt)
Route::controller(MagicCheckoutDemoController::class)->group(function () {
    Route::get('/magic-checkout-demo', 'index')->name('magic.demo.index');
    Route::post('/magic-checkout-demo/order', 'createOrder')->name('magic.demo.order');
    Route::post('/magic-checkout-demo/verify', 'verify')->name('magic.demo.verify');
    Route::post('/api/magic-demo/shipping-info', 'shippingInfo')->name('magic.demo.shipping_info');
    Route::post('/api/magic-demo/promotions', 'getPromotions')->name('magic.demo.promotions');
    Route::post('/api/magic-demo/promotions/apply', 'applyPromotions')->name('magic.demo.promotions.apply');
    Route::post('/api/magic-demo/abandoned', 'abandonedWebhook')->name('magic.demo.abandoned');
});

// Customer Auth & Account
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::get('/account', fn () => redirect()->route('user.home'))->name('account.redirect');
    Route::get('/user/login', 'showLogin')->name('user.login');
    Route::post('/user/login', 'login')->middleware('throttle:10,1')->name('user.login.submit');
    Route::post('/user/send-otp', 'sendOtp')->middleware('throttle:6,1')->name('user.sendOtp');
    Route::get('/user/otp', 'showOtpForm')->name('user.otp.form');
    Route::post('/user/verify-otp', 'verifyOtp')->middleware('throttle:10,1')->name('user.verifyOtp');
    Route::get('/user/register', 'showRegister')->name('user.register');
    Route::post('/user/register', 'register')->middleware('throttle:6,1')->name('user.register.submit');
    Route::post('/user/check-user', 'checkUser')->middleware('throttle:10,1')->name('user.checkUser');
    Route::get('/user/social-login/{provider?}', 'socialLogin')->name('user.social.login');
    Route::get('/user/password/reset', 'passwordRequest')->name('user.password.request');
    Route::post('/user/password/email', 'sendResetEmail')->middleware('throttle:6,1')->name('user.password.email');
    Route::get('/user/password/reset/{token}', 'showResetForm')->name('user.password.reset');
    Route::post('/user/password/reset', 'resetPassword')->middleware('throttle:6,1')->name('user.password.update');

    Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/dashboard', 'dashboard')->name('home');
        Route::get('/orders', 'orders')->name('orders.all');
        Route::get('/orders/pending', fn () => app(AuthController::class)->orders('pending'))->name('orders.pending');
        Route::get('/orders/processing', fn () => app(AuthController::class)->orders('processing'))->name('orders.processing');
        Route::get('/orders/dispatched', fn () => app(AuthController::class)->orders('dispatched'))->name('orders.dispatched');
        Route::get('/orders/completed', fn () => app(AuthController::class)->orders('completed'))->name('orders.completed');
        Route::get('/orders/canceled', fn () => app(AuthController::class)->orders('canceled'))->name('orders.canceled');
        Route::get('/reviews', fn () => redirect()->route('user.orders.all'))->name('review.index');
        Route::get('/profile-setting', 'profile')->name('profile.setting');
        Route::post('/profile-setting', 'updateProfile')->name('data.submit');
        Route::get('/change-password', 'changePassword')->name('change.password');
        Route::post('/change-password', 'updatePassword')->name('change.password.submit');
        Route::get('/addresses', 'shippingAddresses')->name('addresses');
        Route::post('/shipping-address/store/{id?}', 'saveShippingAddress')->name('shipping.address.store');
        Route::post('/shipping-address/default/{id}', 'setDefaultShippingAddress')->name('shipping.address.default');
        Route::post('/shipping-address/delete/{id?}', 'deleteShippingAddress')->name('shipping.address.delete');
        Route::get('/notification/read/{id?}', 'notificationRead')->name('notification.read');
    });
});

Route::middleware('auth')->get('/user/order/{orderNumber}', [AuthController::class, 'orderDetails'])->name('orders.details');

// Admin Routes
require __DIR__.'/admin.php';

// Brand Products (keep near bottom so it doesn't shadow static routes)
Route::get('/{slug}/products', [ProductController::class, 'productsByBrand'])->name('product.by.brand');
