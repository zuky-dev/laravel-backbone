<?php

namespace App\Core\Http\Controllers\Admin;

use App\Core\Http\Controllers\Controller;
use App\Core\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

class UserController extends Controller
{
    // public function index(): View
    // {
    //     return view('admin.users.index');
    // }

    // public function form(?User $user = null): View
    // {
    //     return view('admin.users.form', compact('user'));
    // }

    public function profile(): View
    {
        return view('core.admin.user.profile');
    }
}
