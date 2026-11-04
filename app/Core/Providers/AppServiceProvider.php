<?php

namespace App\Core\Providers;

use App\Core\Constants\Admin\Logs\ExecutionContextConstants;
use App\Core\Livewire\Hooks\ExecutionContextLivewireHook;
use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\ResourceRegistrar as BaseResourceRegistrar;
use App\Core\Routing\ResourceRegistrar;
use App\Core\Services\Cjmellor\BrowserSessions;
use MarkWalet\GitState\Drivers\GitDriver;
use App\Core\Services\Git\GitInfoService;
use App\Core\Http\Middleware\Telescope\TelescopeUserTrack;
use App\Core\Support\ExecutionContext;
use Route;
use Livewire\Livewire;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobExceptionOccurred;
use Illuminate\Support\Facades\Event;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\Facades\Activity as ActivityFacade;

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

        $this->app->singleton(ExecutionContext::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->setExecutionContext();
        $this->setActivityLogProperties();

        logger()->debug('AppServiceProvider booted');

        Livewire::componentHook(ExecutionContextLivewireHook::class);

        logger()->debug('Livewire hook registered');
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
                // Route::get('create', [$class, 'create'])->name('create');
                // Route::get('{model}', [$class, 'show'])->name('show');
            });
        });
    }

    private function setActivityLogProperties(): void
    {
        ActivityFacade::beforeLogging(function (Activity $activity) {
            $activity->properties = $activity->properties
                ->put(
                    'execution',
                    app(ExecutionContext::class)->get()
                )
                ->put(
                    'git',
                    app(GitInfoService::class)->getInfo()
                );
        });
    }

    private function setExecutionContext(): void
    {
        Event::listen(CommandStarting::class, function (CommandStarting $event) {
            app(ExecutionContext::class)->set(
                ExecutionContextConstants::TYPE_COMMAND,
                $event->command,
                [
                    'arguments' => $event->input->getArguments(),
                    'options' => $event->input->getOptions(),
                ]
            );
        });

        Event::listen(CommandFinished::class, function () {
            app(ExecutionContext::class)->clear();
        });

        // Jobs
        Event::listen(JobProcessing::class, function (JobProcessing $event) {
            app(ExecutionContext::class)->set(
                ExecutionContextConstants::TYPE_JOB,
                $event->job->resolveName()
            );
        });

        Event::listen(JobProcessed::class, function () {
            app(ExecutionContext::class)->clear();
        });

        Event::listen(JobExceptionOccurred::class, function () {
            app(ExecutionContext::class)->clear();
        });
    }
}
