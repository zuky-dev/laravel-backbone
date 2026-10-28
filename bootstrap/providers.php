<?php

return [
    // Core
    App\Core\Providers\AppServiceProvider::class,
    App\Core\Providers\ValidatorServiceProvider::class,
    App\Core\Providers\TelescopeServiceProvider::class,
    App\Core\Providers\Module\ModuleServiceProvider::class,
    // Auth
    App\Auth\Providers\AuthValidatorServiceProvider::class,
];
