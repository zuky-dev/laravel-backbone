<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Core\Http\Middleware\Telescope\TelescopeReferenceUuid;
use App\Core\Http\Middleware\Telescope\TelescopeUserTrack;
use App\Core\Constants\Dashboard\NotificationConstants;
use App\Auth\Http\Middleware\Authenticate;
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

            Route::middleware('api-admin')
                ->prefix('dashboard/api')
                ->as('api.admin.')
                ->group(base_path('routes/admin/api.php'));

            Route::middleware('admin')
                ->prefix('dashboard')
                ->as('admin.')
                ->group(base_path('routes/admin/web.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        $middleware->append(TelescopeReferenceUuid::class);

        $middleware->web(append: [
            ExecutionContextMiddleware::class,
        ]);

        $middleware->api(append: [
            ExecutionContextMiddleware::class,
        ]);

        $middleware->group('api-admin', [
            'api',
            Authenticate::class,
            TelescopeUserTrack::class
        ]);

        $middleware->group('admin', [
            'web',
            Authenticate::class,
            TelescopeUserTrack::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Exception $exception, Request $request) {
            if (config('app.debug')) {
                return response()->json([
                    'action' => 'exception',
                    'type' => NotificationConstants::TYPE_DANGER,
                    'message' => $exception->getMessage() . '<br>' . $exception->getFile() . ':' . $exception->getLine()
                ], 500);
            }

            $uuid = app()->bound('telescope.reference') ? app()->get('telescope.reference') : ''; // fallback

            $livewireHeader = $request->header('X-Livewire');
            if (isset($livewireHeader) || $request->expectsJson()) {
                return response()->json([
                    'action' => 'exception',
                    'type' => NotificationConstants::TYPE_DANGER,
                    'message' => $uuid,
                ], 500);
            }
        });
    });

$moduleRegistrar = new AppModuleRegistrar();

return $appBuilder
    ->withCommands([
        ...$moduleRegistrar->getPaths('Console/Commands'),
        // Filament make commands with a required --module option (override Filament's own)
        __DIR__ . '/../app/Core/Filament/Commands',
    ])
    ->create();
