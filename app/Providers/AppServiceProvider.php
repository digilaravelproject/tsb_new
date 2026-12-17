<?php

namespace App\Providers;

use App\Constants\Status;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (! class_exists('Status')) {
            class_alias(Status::class, 'Status');
        }

        $helpers = app_path('Support/helpers.php');
        if (file_exists($helpers)) {
            require_once $helpers;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::addNamespace('Template', resource_path('views/templates/basic'));
        View::share('activeTemplate', 'templates.basic.');
        View::share('activeTemplateTrue', 'assets/templates/basic/');
        View::share('emptyMessage', 'No data found');
        View::share('seo', null);

        View::composer('templates.basic.*', function ($view) {
            if (! array_key_exists('parentCategories', $view->getData()) && Schema::hasTable('categories')) {
                $view->with('parentCategories', Category::allParents());
            }
        });

        View::composer('layouts.admin', function ($view) {
            $data = $view->getData();

            if (! array_key_exists('lowStockCount', $data)) {
                $view->with('lowStockCount', Schema::hasTable('products')
                    ? Product::where('in_stock', '>', 0)->whereRaw('in_stock <= COALESCE(alert_quantity, 5)')->count()
                    : 0);
            }

            if (! array_key_exists('outOfStockCount', $data)) {
                $view->with('outOfStockCount', Schema::hasTable('products')
                    ? Product::where('in_stock', '<=', 0)->count()
                    : 0);
            }

            if (! array_key_exists('pendingReviewsCount', $data)) {
                $view->with('pendingReviewsCount', Schema::hasTable('product_reviews')
                    ? ProductReview::where('status', 'pending')->count()
                    : 0);
            }

            if (! array_key_exists('orderCounts', $data)) {
                $view->with('orderCounts', Schema::hasTable('orders')
                    ? [
                        'pending' => Order::where('order_status', 'pending')->count(),
                        'processing' => Order::where('order_status', 'processing')->count(),
                        'dispatched' => Order::where('order_status', 'dispatched')->count(),
                    ]
                    : [
                        'pending' => 0,
                        'processing' => 0,
                        'dispatched' => 0,
                    ]);
            }
        });
    }
}
