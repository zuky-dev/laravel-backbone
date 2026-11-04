<?php

namespace App\Core\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\ResourceRegistrar as BaseResourceRegistrar;
use App\Core\Routing\ResourceRegistrar;
use App\Core\Services\Cjmellor\BrowserSessions;
use MarkWalet\GitState\Drivers\GitDriver;
use App\Core\Services\Git\GitInfoService;
use Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            abstract: 'browser-sessions',
            concrete: fn() => new BrowserSessions()
        );

        $this->app->singleton(GitInfoService::class, function ($app) {
            return new GitInfoService($app->make(GitDriver::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
