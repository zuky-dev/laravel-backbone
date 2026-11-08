<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Traits\Livewire\Logs\DownloadLogTrait;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use Illuminate\Contracts\View\Factory;
use App\Core\Models\Logs\ExceptionLog;
use App\Core\Traits\Livewire\LivewireModalTrait;
use App\Core\Services\Logs\ExceptionService;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Livewire\Attributes\Renderless;

class ExceptionLogShow extends Component
{
    use LivewireModalTrait;
    use DownloadLogTrait;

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

    #[Renderless]
    public function download(): StreamedResponse
    {
        $log = $this->exceptionLog;

        return $this->logDownload(
            $log,
            'core.templates.exception-log-txt',
            config('app.name') .
                '-exception-' .
                $log->reference .
                '-at-' .
                $log->createdAt->format('Y-m-d') .
                '.txt'
        );
    }
}
