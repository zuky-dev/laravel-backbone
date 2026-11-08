<?php

namespace App\Core\Traits\Livewire\Logs;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Livewire\Component;
use App\Core\Models\Logs\AbstractTelescopeEntry;
use App\Core\Traits\General\ActivityLogTrait;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * @mixin Component
 */
trait DownloadLogTrait
{
    use ActivityLogTrait;

    public function logDownload(
        AbstractTelescopeEntry $model,
        string $view,
        string $name,
    ): StreamedResponse {
        $response = response()->streamDownload(
            function () use ($model, $view) {
                echo view($view, ['log' => $model])->render();
            },
            $name
        );

        $this->logDownloadActivity($model);
        $this->dispatch('activity-log-updated');

        return $response;
    }

    private function logDownloadActivity(AbstractTelescopeEntry $model): void
    {
        $this->logActivity(
            ActivityLogConstants::LOG_AUDIT_LOG_NAME,
            ActivityLogConstants::LOG_AUDIT_DOWNLOAD_LOG,
            $model
        );
    }
}
