<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        if (
            request()->isSecure()
            || request()->header('X-Forwarded-Proto') === 'https'
            || str_contains((string) request()->header('Host'), 'trycloudflare.com')
            || str_contains((string) request()->header('Host'), 'ngrok')
        ) {
            URL::forceScheme('https');
        }
    }
}
