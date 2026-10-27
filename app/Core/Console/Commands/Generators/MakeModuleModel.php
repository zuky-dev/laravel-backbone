<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleModel extends AbstractGeneratorCommand
{
    protected $name = 'make:module:model';
    protected $description = 'Create a new model in a specific module';
    protected $type = 'Model';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/model.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "{$rootNamespace}\\{$module}\\Models";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the model'],
            ['module', InputArgument::REQUIRED, 'The module where the model should be created'],
        ];
    }

    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);
        $module = $this->argument('module');
        // Replace the placeholder manually
        return $this->replaceModule($stub, $module);
    }

    protected function replaceModule($stub, $module)
    {
        return str_replace('{{ module }}', $module, $stub);
    }
}
