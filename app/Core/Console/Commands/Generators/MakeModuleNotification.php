<?php

namespace App\Core\Console\Commands\Generators;

use Symfony\Component\Console\Input\InputArgument;

class MakeModuleNotification extends AbstractGeneratorCommand
{
    protected $name = 'make:module:notification';
    protected $description = 'Create a new notification in a specific module';
    protected $type = 'Notification';

    protected function getStub()
    {
        return $this->resolveStubPath('/stubs/notification.stub');
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        $module = $this->argument('module');
        return "App\\{$module}\\Notifications";
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the notification'],
            ['module', InputArgument::REQUIRED, 'The module where the notification should be created'],
        ];
    }
}
