<?php

namespace App\Core\Livewire\Admin\Logs;

use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Models\Logs\InfoLog;
use Illuminate\Contracts\View\Factory;
use App\Core\Traits\Livewire\LivewireModalTrait;
use App\Core\Services\Logs\InfoLogService;

class InfoLogShow extends Component
{
    use LivewireModalTrait;

    private InfoLogService $infoLogService;

    public InfoLog $infoLog;

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        InfoLogService $infoLogService
    ): void {
        $this->infoLogService = $infoLogService;
    }

    /**
     * Pass variables from view
     */
    public function mount(string $uuid): void
    {
        $this->infoLog = $this->infoLogService->findByUuid($uuid);
    }

    public function render(): Factory | View
    {
        return view('livewire.core.admin.logs.info-log-show');
    }
}
