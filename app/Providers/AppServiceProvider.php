<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // In production every link and redirect is https, so nothing travels in clear text.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
