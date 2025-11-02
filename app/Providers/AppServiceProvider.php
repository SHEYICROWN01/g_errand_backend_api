<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; 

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
        // This is the definitive fix: It forces Laravel to always use the
        // correct APP_URL from your .env file when generating links.
        if ($this->app->environment('local')) {
            URL::forceRootUrl(config('app.url'));
        }
    }
}
