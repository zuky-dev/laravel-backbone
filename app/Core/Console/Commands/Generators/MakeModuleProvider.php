<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleProvider extends AbstractGeneratorCommand
{
    protected $name = 'make:module:provider';
    protected $description = 'Create a new provider in a specific module';
    protected $type = 'Provider';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/provider.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Providers";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the provider'],
            ['module', InputArgument::REQUIRED, 'The module where the provider should be created'],
        ];
    }
}
