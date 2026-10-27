<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleMiddleware extends AbstractGeneratorCommand
{
    protected $name = 'make:module:middleware';
    protected $description = 'Create a new middleware in a specific module';
    protected $type = 'Middleware';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/middleware.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Http\\Middleware";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the middleware'],
            ['module', InputArgument::REQUIRED, 'The module where the middleware should be created'],
        ];
    }
}
