<?php

use App\Auth\Constants\AuthConstants;
use App\Core\Http\Controllers\Admin\DynamicConfigController;
use App\Core\Http\Controllers\Admin\EnvController;
use App\Core\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('core.admin.home'))->name('home');

Route::get('my-profile', [UserController::class, 'profile'])->name('user.profile');

Route::group([
    'middleware' => 'can:' . AuthConstants::CAN_ADMIN
], function () {
    Route::live('users', UserController::class);
});

Route::group([
    'middleware' => 'can:' . AuthConstants::CAN_SUPERADMIN
], function () {
    Route::live('dynamic-config', DynamicConfigController::class);
    Route::get('env', [EnvController::class, 'show'])->name('env.show');
});
