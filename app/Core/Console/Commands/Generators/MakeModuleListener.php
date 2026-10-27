<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleListener extends AbstractGeneratorCommand
{
    protected $name = 'make:module:listener';
    protected $description = 'Create a new listener in a specific module';
    protected $type = 'Listener';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/listener.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Listeners";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the listener'],
            ['module', InputArgument::REQUIRED, 'The module where the listener should be created'],
        ];
    }
}
