<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleRequest extends AbstractGeneratorCommand
{
    protected $name = 'make:module:request';
    protected $description = 'Create a new request in a specific module';
    protected $type = 'Request';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/request.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Http\\Requests";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the request'],
            ['module', InputArgument::REQUIRED, 'The module where the request should be created'],
        ];
    }
}
