<?php

namespace App\Core\Http\Controllers\Admin;

use Illuminate\View\View;
use App\Core\Http\Controllers\Controller;
use App\Core\Models\Logs\InfoLog;
use App\Core\Models\Logs\RequestLog;
use App\Core\Models\Logs\ExceptionLog;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TelescopeController extends Controller
{
    public function infoLogs(): View
    {
        return view('core.admin.telescope.info-logs');
    }

    public function infoLogDownload(InfoLog $infoLog): StreamedResponse
    {
        return response()->streamDownload(
            function () use ($infoLog) {
                echo view('core.templates.info-log-txt', ['infoLog' => $infoLog])->render();
            },
            config('app.name') . '-log-' . $infoLog->reference . '-at-' .
                $infoLog->createdAt->format('Y-m-d') . '.txt'
        );
    }

    public function exceptionLogs(): View
    {
        return view('core.admin.telescope.exception-logs');
    }

    public function exceptionLogDownload(ExceptionLog $exceptionLog): StreamedResponse
    {
        return response()->streamDownload(
            function () use ($exceptionLog) {
                echo view('core.templates.exception-log-txt', ['exceptionLog' => $exceptionLog])->render();
            },
            config('app.name') . '-exception-' . $exceptionLog->reference . '-at-' .
                $exceptionLog->createdAt->format('Y-m-d') . '.txt'
        );
    }

    public function requestLogs(): View
    {
        return view('core.admin.telescope.request-logs');
    }

    public function requestLogDownload(RequestLog $requestLog): StreamedResponse
    {
        return response()->streamDownload(
            function () use ($requestLog) {
                echo view('core.templates.request-log-txt', ['requestLog' => $requestLog])->render();
            },
            config('app.name') . '-access-log-' . $requestLog->reference . '-at-' .
                $requestLog->createdAt->format('Y-m-d') . '.txt'
        );
    }

    public function scheduleLogs(): View
    {
        return view('core.admin.telescope.schedule-logs');
    }

    public function cache(): View
    {
        return view('core.admin.telescope.cache');
    }
}
