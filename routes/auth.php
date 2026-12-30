<?php

use App\Auth\Http\Controllers\UserSwitchController;
use Illuminate\Support\Facades\Route;

// Guests are sent to the route named "login", the login form itself belongs to Filament
Route::get('login', fn() => to_route('filament.admin.auth.login'))->name('login');

Route::post('user-switch/stop', [UserSwitchController::class, 'stop'])
    ->middleware('auth')
    ->name('user-switch.stop');
