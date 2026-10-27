<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleEnum extends AbstractGeneratorCommand
{
    protected $name = 'make:module:enum';
    protected $description = 'Create a new enum in a specific module';
    protected $type = 'Enum';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/enum.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Enums";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the enum'],
            ['module', InputArgument::REQUIRED, 'The module where the enum should be created'],
        ];
    }
}
