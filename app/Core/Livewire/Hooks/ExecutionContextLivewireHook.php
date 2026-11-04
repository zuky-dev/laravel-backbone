<?php

namespace App\Core\Livewire\Hooks;

use App\Core\Constants\Admin\Logs\ExecutionContextConstants;
use App\Core\Support\ExecutionContext;
use Livewire\ComponentHook;

class ExecutionContextLivewireHook extends ComponentHook
{
    public function boot(): void
    {
        \Log::debug('Livewire execution context: boot', [
            'component' => $this->component::class,
        ]);

        app(ExecutionContext::class)->set(
            ExecutionContextConstants::TYPE_LIVEWIRE,
            $this->component::class . '@request'
        );
    }

    public function update($property, $path, $value)
    {
        \Log::debug('Livewire execution context: update', [
            'component' => $this->component::class,
            'property' => $property,
            'path' => $path,
        ]);

        app(ExecutionContext::class)->set(
            ExecutionContextConstants::TYPE_LIVEWIRE,
            $this->component::class . '@update'
        );
    }

    public function call($method, $params, $returnEarly)
    {
        \Log::debug('Livewire execution context: call', [
            'component' => $this->component::class,
            'method' => $method,
        ]);

        app(ExecutionContext::class)->set(
            ExecutionContextConstants::TYPE_LIVEWIRE,
            $this->component::class . '@' . $method
        );
    }
}
