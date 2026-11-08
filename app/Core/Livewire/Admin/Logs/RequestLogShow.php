<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Traits\Livewire\Logs\DownloadLogTrait;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use Illuminate\Contracts\View\Factory;
use App\Core\Models\Logs\RequestLog;
use App\Core\Traits\Livewire\LivewireModalTrait;
use App\Core\Services\Logs\RequestLogService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RequestLogShow extends Component
{
    use LivewireModalTrait;
    use DownloadLogTrait;

    private RequestLogService $requestLogService;

    public RequestLog $requestLog;

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        RequestLogService $requestLogService
    ): void {
        $this->requestLogService = $requestLogService;
    }

    /**
     * Pass variables from view
     */
    public function mount(string $uuid): void
    {
        $this->requestLog = $this->requestLogService->findByUuid($uuid);
    }

    public function render(): Factory | View
    {
        return view('livewire.core.admin.logs.request-log-show');
    }

    public function download(): StreamedResponse
    {
        $log = $this->requestLog;

        return $this->logDownload(
            $log,
            'core.templates.request-log-txt',
            config('app.name') .
                '-request-log-' .
                $log->reference .
                '-at-' .
                $log->createdAt->format('Y-m-d') .
                '.txt'
        );
    }
}
