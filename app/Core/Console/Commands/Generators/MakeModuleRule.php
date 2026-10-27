<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleRule extends AbstractGeneratorCommand
{
    protected $name = 'make:module:rule';
    protected $description = 'Create a new rule in a specific module';
    protected $type = 'Rule';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/rule.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Rules";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the rule'],
            ['module', InputArgument::REQUIRED, 'The module where the rule should be created'],
        ];
    }
}
