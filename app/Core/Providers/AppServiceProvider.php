<?php

namespace App\Core\Providers;


use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\ResourceRegistrar as BaseResourceRegistrar;
use App\Core\Routing\ResourceRegistrar;
use App\Core\Services\Cjmellor\BrowserSessions;
use MarkWalet\GitState\Drivers\GitDriver;
use App\Core\Services\Git\GitInfoService;
use App\Core\Http\Middleware\Telescope\TelescopeUserTrack;
use Illuminate\Routing\Route;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BaseResourceRegistrar::class, ResourceRegistrar::class);

        $this->app->singleton(
            abstract: 'browser-sessions',
            concrete: fn() => new BrowserSessions()
        );

        $this->app->singleton(GitInfoService::class, function ($app) {
            return new GitInfoService($app->make(GitDriver::class));
        });

        Livewire::addPersistentMiddleware([
            TelescopeUserTrack::class
        ]);

        $this->registerLiveRouteMacro();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    private function registerLiveRouteMacro(): void
    {
        // TODO: add except and delete and only
        Route::macro('live', function (string $prefix, string $class, array $config = []) {
            Route::group(array_merge([
                'prefix' => $prefix,
                'as' => "$prefix."
            ], $config), function () use ($class) {
                Route::get('/', [$class, 'index'])->name('index');
                Route::get('create', [$class, 'create'])->name('create');
                Route::get('{model}', [$class, 'show'])->name('show');
            });
        });
    }
}
