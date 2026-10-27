<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleJob extends AbstractGeneratorCommand
{
    protected $name = 'make:module:job';
    protected $description = 'Create a new job in a specific module';
    protected $type = 'Job';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/job.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Jobs";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the job'],
            ['module', InputArgument::REQUIRED, 'The module where the job should be created'],
        ];
    }
}
