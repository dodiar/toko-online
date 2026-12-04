<?php

namespace App\Providers;

use App\Http\View\CategoryComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        RateLimiter::for('authentication', fn (Request $request) => Limit::perMinute(5)->by($request->path().'|'.$request->ip()));
        Paginator::useBootstrapFive();
        View::composer(['ecommerce.index', 'categories.index'], CategoryComposer::class);
    }
}
