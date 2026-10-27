<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleTrait extends AbstractGeneratorCommand
{
    protected $name = 'make:module:trait';
    protected $description = 'Create a new trait in a specific module';
    protected $type = 'Trait';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/trait.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Traits";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the trait'],
            ['module', InputArgument::REQUIRED, 'The module where the trait should be created'],
        ];
    }
}
