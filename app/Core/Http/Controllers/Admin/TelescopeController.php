<?php

namespace App\Core\Http\Controllers\Admin;

use Illuminate\View\View;
use App\Core\Http\Controllers\Controller;
use App\Core\Traits\General\ActivityLogTrait;

class TelescopeController extends Controller
{
    use ActivityLogTrait;

    public function infoLogs(): View
    {
        return view('core.admin.telescope.info-logs');
    }

    public function exceptionLogs(): View
    {
        return view('core.admin.telescope.exception-logs');
    }

    public function requestLogs(): View
    {
        return view('core.admin.telescope.request-logs');
    }

    public function scheduleLogs(): View
    {
        return view('core.admin.telescope.schedule-logs');
    }
}
