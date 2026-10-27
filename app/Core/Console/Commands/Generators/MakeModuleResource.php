<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleResource extends AbstractGeneratorCommand
{
    protected $name = 'make:module:resource';
    protected $description = 'Create a new resource in a specific module';
    protected $type = 'Resource';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/resource.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Http\\Resources";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the resource'],
            ['module', InputArgument::REQUIRED, 'The module where the resource should be created'],
        ];
    }
}
