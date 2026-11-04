<?php

namespace App\Core\Http\Controllers\Admin;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use Illuminate\View\View;
use App\Core\Http\Controllers\Controller;
use App\Core\Models\Logs\AbstractTelescopeEntry;
use App\Core\Models\Logs\InfoLog;
use App\Core\Models\Logs\RequestLog;
use App\Core\Models\Logs\ExceptionLog;
use App\Core\Traits\General\ActivityLogTrait;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TelescopeController extends Controller
{
    use ActivityLogTrait;

    public function infoLogs(): View
    {
        return view('core.admin.telescope.info-logs');
    }

    public function infoLogDownload(InfoLog $infoLog): StreamedResponse
    {
        $response = response()->streamDownload(
            function () use ($infoLog) {
                echo view('core.templates.info-log-txt', ['infoLog' => $infoLog])->render();
            },
            config('app.name') . '-log-' . $infoLog->reference . '-at-' .
                $infoLog->createdAt->format('Y-m-d') . '.txt'
        );

        $this->logDownload($infoLog);

        return $response;
    }

    public function exceptionLogs(): View
    {
        return view('core.admin.telescope.exception-logs');
    }

    public function exceptionLogDownload(ExceptionLog $exceptionLog): StreamedResponse
    {
        $response = response()->streamDownload(
            function () use ($exceptionLog) {
                echo view('core.templates.exception-log-txt', ['exceptionLog' => $exceptionLog])->render();
            },
            config('app.name') . '-exception-' . $exceptionLog->reference . '-at-' .
                $exceptionLog->createdAt->format('Y-m-d') . '.txt'
        );

        $this->logDownload($exceptionLog);

        return $response;
    }

    public function requestLogs(): View
    {
        return view('core.admin.telescope.request-logs');
    }

    public function requestLogDownload(RequestLog $requestLog): StreamedResponse
    {
        $response = response()->streamDownload(
            function () use ($requestLog) {
                echo view('core.templates.request-log-txt', ['requestLog' => $requestLog])->render();
            },
            config('app.name') . '-access-log-' . $requestLog->reference . '-at-' .
                $requestLog->createdAt->format('Y-m-d') . '.txt'
        );

        $this->logDownload($requestLog);

        return $response;
    }

    public function scheduleLogs(): View
    {
        return view('core.admin.telescope.schedule-logs');
    }

    private function logDownload(AbstractTelescopeEntry $model): void
    {
        $this->logActivity(
            ActivityLogConstants::LOG_AUDIT_LOG_NAME,
            ActivityLogConstants::LOG_AUDIT_DOWNLOAD_LOG,
            $model
        );
    }
}
