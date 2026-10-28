<?php

namespace App\Core\Http\Controllers\Admin;

use Illuminate\View\View;
use App\Core\Http\Controllers\Controller;

class DynamicConfigController extends Controller
{
    public function index(): View
    {
        return view('core.admin.dynamic-config.index');
    }
}
