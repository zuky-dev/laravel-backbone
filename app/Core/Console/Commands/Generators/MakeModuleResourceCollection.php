<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleResourceCollection extends AbstractGeneratorCommand
{
    protected $name = 'make:module:resource-collection';
    protected $description = 'Create a new resource-collection in a specific module';
    protected $type = 'ResourceCollection';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/resource-collection.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Http\\Resources";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the resource-collection'],
            ['module', InputArgument::REQUIRED, 'The module where the resource-collection should be created'],
        ];
    }
}
