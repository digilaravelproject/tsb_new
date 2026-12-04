<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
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
            class_alias(\App\Constants\Status::class, 'Status');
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
        Paginator::useBootstrapFive();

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
    }
}
