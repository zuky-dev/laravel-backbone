<?php

namespace App\Core\Livewire\Admin\Logs;

use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use Illuminate\Contracts\View\Factory;
use App\Core\Models\Logs\ExceptionLog;
use App\Core\Traits\Livewire\LivewireModalTrait;
use App\Core\Services\Logs\ExceptionService;

class ExceptionLogShow extends Component
{
    use LivewireModalTrait;

    private ExceptionService $exceptionService;

    public ExceptionLog $exceptionLog;

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        ExceptionService $exceptionService
    ): void {
        $this->exceptionService = $exceptionService;
    }

    /**
     * Pass variables from view
     */
    public function mount(string $uuid): void
    {
        $this->exceptionLog = $this->exceptionService->findByUuid($uuid);
    }

    public function render(): Factory | View
    {
        return view('livewire.core.admin.logs.exception-log-show');
    }
}
