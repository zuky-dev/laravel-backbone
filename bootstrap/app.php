<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Auth\Http\Middleware\SwitchUser;
use App\Core\Http\Middleware\Telescope\TelescopeReferenceUuid;
use App\Core\Http\Middleware\Support\ExecutionContextMiddleware;
use App\Core\Initializers\AppModuleRegistrar;
use Illuminate\Console\Scheduling\Schedule;

$appBuilder = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/auth.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        $middleware->append(TelescopeReferenceUuid::class);

        $middleware->web(append: [
            // Covers the website and every Livewire request, the panel has its own list
            SwitchUser::class,
            ExecutionContextMiddleware::class,
        ]);

        $middleware->api(append: [
            ExecutionContextMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    });

$moduleRegistrar = new AppModuleRegistrar();

return $appBuilder
    ->withCommands([
        ...$moduleRegistrar->getPaths('Console/Commands'),
        // Filament make commands with a required --module option (override Filament's own)
        __DIR__ . '/../app/Core/Filament/Commands',
    ])
    ->create();
