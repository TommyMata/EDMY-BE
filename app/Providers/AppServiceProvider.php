<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use URL;
use App;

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
        // Force HTTPS in production
        if (!App::environment('local')) {
            URL::forceScheme('https');
        }
    }
}
