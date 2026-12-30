<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'core.frontend.home')
    ->name('home');
