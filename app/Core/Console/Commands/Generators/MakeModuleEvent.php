<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleEvent extends AbstractGeneratorCommand
{
    protected $name = 'make:module:event';
    protected $description = 'Create a new event in a specific module';
    protected $type = 'Event';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/event.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Events";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the event'],
            ['module', InputArgument::REQUIRED, 'The module where the event should be created'],
        ];
    }
}
