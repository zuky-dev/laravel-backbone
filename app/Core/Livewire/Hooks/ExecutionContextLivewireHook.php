<?php

namespace App\Core\Livewire\Hooks;

use App\Core\Constants\Admin\Logs\ExecutionContextConstants;
use App\Core\Support\ExecutionContext;
use Livewire\ComponentHook;

class ExecutionContextLivewireHook extends ComponentHook
{
    public function boot(): void
    {
        app(ExecutionContext::class)->set(
            ExecutionContextConstants::TYPE_LIVEWIRE,
            $this->component::class . '@request'
        );
    }

    public function update($property, $path, $value)
    {
        app(ExecutionContext::class)->set(
            ExecutionContextConstants::TYPE_LIVEWIRE,
            $this->component::class . '@update'
        );
    }

    public function call($method, $params, $returnEarly)
    {
        app(ExecutionContext::class)->set(
            ExecutionContextConstants::TYPE_LIVEWIRE,
            $this->component::class . '@' . $method
        );
    }
}
