<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View;
use App\Models\Custom_page_model;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Make header data available to ALL views
        View::composer('layout_public.header_navigation', function ($view) {
            $custom_page = Custom_page_model::find(1); 
            $view->with('custom_page', $custom_page);
        });

        // Make footer data available to ALL views
        View::composer('layout_public.footer_navigation', function ($view) {
            $custom_page = Custom_page_model::find(1); 
            $view->with('custom_page', $custom_page);
        });
    }
}
