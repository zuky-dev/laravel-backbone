<?php

namespace App\Auth\Http\Controllers;

use App\Auth\Services\UserSwitchService;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;

class UserSwitchController
{
    public function stop(UserSwitchService $switch): RedirectResponse
    {
        $switch->stop();

        return redirect()->back(fallback: Filament::getDefaultPanel()->getUrl());
    }
}
