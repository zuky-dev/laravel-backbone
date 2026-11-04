<?php

return [
    // Core
    App\Core\Providers\AppServiceProvider::class,
    App\Core\Providers\ValidatorServiceProvider::class,
    App\Core\Providers\TelescopeServiceProvider::class,
    App\Core\Providers\ActivityLogProvider::class,
    App\Core\Providers\ModuleServiceProvider::class,
    App\Core\Providers\RouteServiceProvider::class,
    // Auth
    App\Auth\Providers\AuthValidatorServiceProvider::class,
];
