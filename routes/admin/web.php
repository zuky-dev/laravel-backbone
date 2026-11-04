<?php

use App\Auth\Constants\AuthConstants;
use App\Core\Http\Controllers\Admin\ActivityLogController;
use App\Core\Http\Controllers\Admin\DynamicConfigController;
use App\Core\Http\Controllers\Admin\EnvController;
use App\Core\Http\Controllers\Admin\TelescopeController;
use App\Core\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/**
 * CORE
 */

Route::group([
    'middleware' => 'can:' . AuthConstants::CAN_SUPERADMIN
], function () {
    Route::live('dynamic-config', DynamicConfigController::class);
    Route::get('env', [EnvController::class, 'show'])->name('env.show');
});

Route::group([
    'middleware' => 'can:' . AuthConstants::CAN_LOGWATCH,
    'prefix' => 'logs',
    'as' => 'logs.'
], function () {
    Route::get('exception-logs', [TelescopeController::class, 'exceptionLogs'])->name('exception-log.index');
    Route::get('exceptions-logs/{exceptionLog}/download', [TelescopeController::class, 'exceptionLogDownload'])->name('exception-log.download');

    Route::get('info-logs', [TelescopeController::class, 'infoLogs'])->name('info-log.index');
    Route::get('info-logs/{infoLog}/download', [TelescopeController::class, 'infoLogDownload'])->name('info-log.download');

    Route::get('request-logs', [TelescopeController::class, 'requestLogs'])->name('request-log.index');
    Route::get('request-logs/{requestLog}/download', [TelescopeController::class, 'requestLogDownload'])->name('request-log.download');

    Route::get('schedule-logs', [TelescopeController::class, 'scheduleLogs'])->name('schedule-log.index');

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-log.index');
});

/**
 * END CORE
 */

Route::get('/', fn() => view('core.admin.home'))->name('home');

Route::get('my-profile', [UserController::class, 'profile'])->name('user.profile');

Route::group([
    'middleware' => 'can:' . AuthConstants::CAN_ADMIN
], function () {
    Route::live('users', UserController::class);
});
