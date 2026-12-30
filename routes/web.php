<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => 'hello')
    ->name('home');
