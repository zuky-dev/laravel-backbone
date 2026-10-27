<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleObserver extends AbstractGeneratorCommand
{
    protected $name = 'make:module:observer';
    protected $description = 'Create a new notification in a specific module';
    protected $type = 'Observer';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/observer.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Observers";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the observer'],
            ['module', InputArgument::REQUIRED, 'The module where the observer should be created'],
        ];
    }
}
