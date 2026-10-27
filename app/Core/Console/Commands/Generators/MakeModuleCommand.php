<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleCommand extends AbstractGeneratorCommand
{
    protected $name = 'make:module:command';
    protected $description = 'Create a new command in a specific module';
    protected $type = 'Command';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/console.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Console\\Commands";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the command'],
            ['module', InputArgument::REQUIRED, 'The module where the command should be created'],
        ];
    }
}
