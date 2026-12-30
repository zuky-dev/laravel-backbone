<?php

namespace App\Core\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\ResourceRegistrar as BaseResourceRegistrar;
use App\Core\Routing\ResourceRegistrar;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BaseResourceRegistrar::class, ResourceRegistrar::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
