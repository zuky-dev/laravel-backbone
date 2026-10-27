<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleService extends AbstractGeneratorCommand
{
    protected $name = 'make:module:service';
    protected $description = 'Create a new service in a specific module';
    protected $type = 'Service';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/service.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Services";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the service'],
            ['module', InputArgument::REQUIRED, 'The module where the service should be created'],
        ];
    }
}
