<?php

namespace App\Core\Providers;

use App\Auth\Services\UserSwitchService;
use App\Core\Models\Logs\Activity;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\ResourceRegistrar as BaseResourceRegistrar;
use App\Core\Routing\ResourceRegistrar;
use App\Core\Services\Cjmellor\BrowserSessions;
use MarkWalet\GitState\Drivers\GitDriver;
use App\Core\Services\Git\GitInfoService;
use App\Core\View\Components\UserBar;
use Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Holds the state of one request
        $this->app->scoped(UserSwitchService::class);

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
    public function boot(): void
    {
        Blade::component('user-bar', UserBar::class);

        // The causer is the super admin, this tells as whom they did it
        Activity::creating(function (Activity $activity): void {
            if (app(UserSwitchService::class)->isSwitched()) {
                $activity->properties = collect($activity->properties)->put('switched_to_user_id', auth()->id());
            }
        });
    }
}
