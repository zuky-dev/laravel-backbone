<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleClass extends AbstractGeneratorCommand
{
    protected $name = 'make:module:class';
    protected $description = 'Create a new class in a specific module';
    protected $type = 'Class';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/class.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Classes";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the class'],
            ['module', InputArgument::REQUIRED, 'The module where the class should be created'],
        ];
    }
}
