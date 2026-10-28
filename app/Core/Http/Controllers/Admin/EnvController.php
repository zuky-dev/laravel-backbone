<?php

namespace App\Core\Http\Controllers\Admin;

use Illuminate\Http\Response;
use App\Core\Http\Controllers\Controller;

class EnvController extends Controller
{
    public function show(): Response
    {
        $response = response()->view('core.admin.env.show');
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
