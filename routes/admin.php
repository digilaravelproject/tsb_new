<?php

use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomePageSetupController;
use App\Http\Controllers\Admin\LgbtqController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingMethodController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::post('login/send-otp', [AuthController::class, 'sendOtp'])->middleware('throttle:6,1')->name('login.send_otp');
    Route::post('login/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('login.verify_otp');

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('stats/refresh', [DashboardController::class, 'refreshStats'])->name('dashboard.stats_refresh');

        Route::get('products/low-stock', [ProductController::class, 'lowStock'])->name('products.low_stock');
        Route::get('products/out-of-stock', [ProductController::class, 'outOfStock'])->name('products.out_of_stock');
        Route::get('products/top-selling', [ProductController::class, 'topSelling'])->name('products.top_selling');
        Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
        Route::post('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
        Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force_delete');
        Route::get('products/bulk-import', [ProductController::class, 'bulkImportForm'])->name('products.bulk_import');
        Route::post('products/bulk-import', [ProductController::class, 'bulkImportStore'])->name('products.bulk_import.store');
        Route::post('products/bulk-import/upload-chunk', [ProductController::class, 'bulkImportUploadChunk'])->name('products.bulk_import.upload_chunk');
        Route::get('products/bulk-import/status', [ProductController::class, 'bulkImportStatus'])->name('products.bulk_import.status');
        Route::post('products/bulk-import/jobs/{job}/tick', [ProductController::class, 'bulkImportTick'])->name('products.bulk_import.tick');
        Route::post('products/bulk-import/jobs/{job}/dismiss', [ProductController::class, 'bulkImportDismiss'])->name('products.bulk_import.dismiss');
        Route::get('products/bulk-import/sample', [ProductController::class, 'downloadSampleCsv'])->name('products.bulk_import.sample');
        Route::get('products/bulk-import/template', [ProductController::class, 'downloadTemplateCsv'])->name('products.bulk_import.template');
        Route::get('products/bulk-import/ref/{type}', [ProductController::class, 'downloadReferenceCsv'])->name('products.bulk_import.ref');
        Route::get('products/bulk-export', [ProductController::class, 'bulkExportForm'])->name('products.bulk_export');
        Route::post('products/bulk-export', [ProductController::class, 'bulkExportDownload'])->name('products.bulk_export.download');
        Route::get('products/reviews', [ProductController::class, 'reviews'])->name('products.reviews');
        Route::post('products/reviews/{review}/status', [ProductController::class, 'updateReviewStatus'])->name('products.reviews.status');
        Route::delete('products/reviews/{review}', [ProductController::class, 'destroyReview'])->name('products.reviews.destroy');

        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('products/{product}/duplicate', [ProductController::class, 'duplicate'])->name('products.duplicate');
        Route::post('products/{product}/toggle-publish', [ProductController::class, 'togglePublish'])->name('products.toggle_publish');
        Route::post('products/{product}/generate-variants', [ProductController::class, 'generateVariants'])->name('products.generate_variants');
        Route::delete('products/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');

        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('brands', BrandController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('attributes', AttributeController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('attributes/{attribute}/values', [AttributeController::class, 'values'])->name('attributes.values');
        Route::post('attributes/{attribute}/values', [AttributeController::class, 'addValue'])->name('attributes.values.store');
        Route::put('attributes/values/{value}', [AttributeController::class, 'updateValue'])->name('attributes.values.update');
        Route::delete('attributes/values/{value}', [AttributeController::class, 'destroyValue'])->name('attributes.values.destroy');

        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('orders/{order}/tracking', [OrderController::class, 'updateTracking'])->name('orders.tracking');
        Route::post('orders/{order}/shiprocket', [OrderController::class, 'createShiprocket'])->name('orders.shiprocket.create');
        Route::post('orders/{order}/shiprocket/sync', [OrderController::class, 'syncShiprocket'])->name('orders.shiprocket.sync');
        Route::post('orders/{order}/shiprocket/cancel', [OrderController::class, 'cancelShiprocket'])->name('orders.shiprocket.cancel');

        Route::resource('coupons', CouponController::class)->except(['show']);
        Route::post('coupons/{coupon}/toggle', [CouponController::class, 'toggleStatus'])->name('coupons.toggle');

        Route::resource('offers', OfferController::class)->except(['show']);
        Route::post('offers/{offer}/toggle', [OfferController::class, 'toggleStatus'])->name('offers.toggle');

        Route::get('lgbtq-banners', [LgbtqController::class, 'bannersIndex'])->name('lgbtq_banners.index');
        Route::get('lgbtq-banners/create', [LgbtqController::class, 'bannersCreate'])->name('lgbtq_banners.create');
        Route::get('lgbtq-banners/{banner}/edit', [LgbtqController::class, 'bannersEdit'])->name('lgbtq_banners.edit');
        Route::resource('shipping', ShippingMethodController::class)->only(['index', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['shipping' => 'shippingMethod']);
        Route::resource('banners', BannerController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::patch('banners/{banner}/toggle', [BannerController::class, 'toggle'])->name('banners.toggle');

        Route::get('lgbtq', [LgbtqController::class, 'index'])->name('lgbtq.index');
        Route::post('lgbtq/collections', [LgbtqController::class, 'storeCollection'])->name('lgbtq.collections.store');
        Route::put('lgbtq/collections/{collection}', [LgbtqController::class, 'updateCollection'])->name('lgbtq.collections.update');
        Route::delete('lgbtq/collections/{collection}', [LgbtqController::class, 'destroyCollection'])->name('lgbtq.collections.destroy');
        Route::post('lgbtq/banners', [LgbtqController::class, 'storePromoBanner'])->name('lgbtq.banners.store');
        Route::put('lgbtq/banners/{banner}', [LgbtqController::class, 'updatePromoBanner'])->name('lgbtq.banners.update');
        Route::delete('lgbtq/banners/{banner}', [LgbtqController::class, 'destroyPromoBanner'])->name('lgbtq.banners.destroy');

        Route::resource('pages', PageController::class)->only(['index', 'store', 'destroy']);

        Route::get('home-page-setup', [HomePageSetupController::class, 'index'])->name('homepage.index');
        Route::post('home-page-setup', [HomePageSetupController::class, 'update'])->name('homepage.update');
        Route::post('home-page-setup/reorder', [HomePageSetupController::class, 'reorder'])->name('homepage.reorder');
        Route::post('home-page-setup/toggle', [HomePageSetupController::class, 'toggle'])->name('homepage.toggle');
        Route::post('home-page-setup/banners', [HomePageSetupController::class, 'storeBanner'])->name('homepage.banners.store');
        Route::put('home-page-setup/banners/{banner}', [HomePageSetupController::class, 'updateBanner'])->name('homepage.banners.update');
        Route::delete('home-page-setup/banners/{banner}', [HomePageSetupController::class, 'destroyBanner'])->name('homepage.banners.destroy');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('settings/search-products', [SettingController::class, 'searchFreshProducts'])->name('settings.search-products');
        Route::get('settings/search-categories', [SettingController::class, 'searchFreshCategories'])->name('settings.search-categories');
        Route::post('settings/gokwik/test', [SettingController::class, 'testGoKwik'])->name('settings.gokwik.test');
        Route::post('settings/sms/test', [SettingController::class, 'testSms'])->name('settings.sms.test');

        Route::get('profile', [AuthController::class, 'profile'])->name('profile');
        Route::put('profile', [AuthController::class, 'updateProfile'])->name('profile.update');
        Route::put('profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

        Route::get('logs/sms', [LogController::class, 'smsLogs'])->name('logs.sms');
        Route::get('logs/payments', [LogController::class, 'paymentLogs'])->name('logs.payments');
    });
});
