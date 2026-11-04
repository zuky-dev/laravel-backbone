<?php

namespace App\Core\Providers;

use App\Core\Facades\Git\GitInfo;
use Arr;
use Laravel\Telescope\Telescope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Laravel\Telescope\IncomingEntry;
use Laravel\Telescope\TelescopeApplicationServiceProvider;
use Livewire\Livewire;
use App\Core\Http\Middleware\Telescope\TelescopeUserTrack;

class TelescopeServiceProvider extends TelescopeApplicationServiceProvider
{
    private const HIDE_PARAMETERS = [
        '_token',
        'password',
        'passwordOld',
        'passwordConfirm',
    ];
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Telescope::night();

        $this->hideSensitiveRequestDetails();

        $this->addTags();

        Telescope::filter(function (IncomingEntry $entry) {
            if (
                $entry->isRequest() ||
                $entry->isReportableException() ||
                $entry->isLog() ||
                $entry->isFailedJob() ||
                $entry->isScheduledTask()
            ) {
                return true;
            }

            return false;
        });

        Livewire::addPersistentMiddleware([
            TelescopeUserTrack::class
        ]);
    }

    /**
     * Prevent sensitive request details from being logged by Telescope.
     */
    protected function hideSensitiveRequestDetails(): void
    {
        Telescope::hideRequestParameters(self::HIDE_PARAMETERS);

        Telescope::hideRequestHeaders([
            'cookie',
            'x-csrf-token',
            'x-xsrf-token',
        ]);

        $this->hideLivewireParameters();
    }

    /**
     * Register the Telescope gate.
     *
     * This gate determines who can access Telescope in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewTelescope', function ($user) {
            return true;
            // return in_array($user->email, [
            //     //
            // ]);
        });
    }

    private function addTags(): void
    {
        Telescope::tag(function () {
            return [
                'project.git.commit:' . GitInfo::commit(),
                'project.git.branch:' . GitInfo::branch(),
                'project.enviroment.env:' . config('app.env'),
                'project.enviroment.debug:' . (config('app.debug') ? 'true' : 'false'),
                'project.setup.php:' . phpversion(),
                'project.setup.laravel:' . app()->version(),
            ];
        });
    }

    private function hideLivewireParameters(): void
    {
        Telescope::filter(function ($entry) {
            if ($entry->type === 'request') {
                $entry->content = $this->processContent($entry->content);
            }

            return true;
        });
    }

    private function processContent(array $content): array
    {
        if (isset($content['payload']['components'])) {
            $content['payload']['components'] = array_map(function ($component) {
                return $this->processComponent($component);
            }, $content['payload']['components']);
        }

        return $content;
    }

    private function processComponent(array $component): array
    {
        if (isset($component['calls'])) {
            $component['calls'] = array_map(function ($call) {
                return $this->processCall($call);
            }, $component['calls']);
        }

        return $component;
    }

    private function processCall(array $call): array
    {
        if (isset($call['params'])) {
            $call['params'] = array_map(function ($param) {
                return $this->hideParameters($param, self::HIDE_PARAMETERS);
            }, $call['params']);
        }

        return $call;
    }

    protected function hideParameters($data, $hidden)
    {
        foreach ($hidden as $parameter) {
            if (Arr::get($data, $parameter)) {
                Arr::set($data, $parameter, '********');
            }
        }

        return $data;
    }
}
