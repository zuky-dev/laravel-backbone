<?php

use App\Core\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('core.admin.home'))->name('home');

Route::get('my-profile', [UserController::class, 'profile'])->name('user.profile');
