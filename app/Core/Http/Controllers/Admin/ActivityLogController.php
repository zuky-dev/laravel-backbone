<?php

namespace App\Core\Http\Controllers\Admin;

use Illuminate\View\View;
use App\Core\Http\Controllers\Controller;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        return view('core.admin.activity-log.index');
    }
}
