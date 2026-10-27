<?php

namespace App\Core\Providers\Module;

use Illuminate\Support\ServiceProvider;
use App\Core\Initializers\ModuleInitializer;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->initializeServiceProviders();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void {}

    public function initializeServiceProviders(): void
    {
        $initializer = new ModuleInitializer();
        $classes = $initializer->getClassesInDirectory('Providers', ['Core']);

        foreach ($classes as $class) {
            $this->app->register($class);
        }
    }
}
