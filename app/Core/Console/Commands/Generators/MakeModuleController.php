<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleController extends AbstractGeneratorCommand
{
    protected $name = 'make:module:controller';
    protected $description = 'Create a new controller in a specific module';
    protected $type = 'Controller';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/controller.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "{$rootNamespace}\\{$module}\\Http\\Controllers";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the controller'],
            ['module', InputArgument::REQUIRED, 'The module where the controller should be created'],
        ];
    }
}
