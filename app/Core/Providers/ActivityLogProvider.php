<?php

namespace App\Core\Providers;

use App\Core\Constants\Admin\Logs\ExecutionContextConstants;
use App\Core\Livewire\Hooks\ExecutionContextLivewireHook;
use Illuminate\Support\ServiceProvider;
use App\Core\Services\Git\GitInfoService;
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

class ActivityLogProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(ExecutionContext::class);

        Livewire::componentHook(ExecutionContextLivewireHook::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->setExecutionContext();
        $this->setActivityLogProperties();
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
