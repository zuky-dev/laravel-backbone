<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Traits\Livewire\Logs\DownloadLogTrait;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Models\Logs\InfoLog;
use Illuminate\Contracts\View\Factory;
use App\Core\Traits\Livewire\LivewireModalTrait;
use App\Core\Services\Logs\InfoLogService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InfoLogShow extends Component
{
    use LivewireModalTrait;
    use DownloadLogTrait;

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

    public function download(): StreamedResponse
    {
        $log = $this->infoLog;

        return $this->logDownload(
            $log,
            'core.templates.info-log-txt',
            config('app.name') .
                '-info-log-' .
                $log->reference .
                '-at-' .
                $log->createdAt->format('Y-m-d') .
                '.txt'
        );
    }
}
