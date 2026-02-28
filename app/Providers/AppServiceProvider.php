<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Http\View\Composers\BreadcrumbComposer;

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
        // Terapkan View Composer ke layout utama
        View::composer(['components.dashboard.admin-navbar', 'components.dashboard.customer-navbar', 'components.dashboard.merchant-navbar'], BreadcrumbComposer::class);
    }
}
