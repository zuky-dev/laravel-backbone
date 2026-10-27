<?php

namespace App\Core\Http\Controllers\Auth;

use Auth;
use RuntimeException;
use Illuminate\View\View;
use Illuminate\Routing\Redirector;
use App\Core\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;

class AuthController extends Controller
{
    public function login(): Factory|View|Redirector|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.home');
        }

        return view('auth.login');
    }

    public function verifyRegister(): Factory|View
    {
        throw new RuntimeException('Not implemented yet');
        // return view('auth.verify-register');
    }

    public function resetPassword(): Factory|View
    {
        throw new RuntimeException('Not implemented yet');
        // return view('auth.reset-password');
    }
}
