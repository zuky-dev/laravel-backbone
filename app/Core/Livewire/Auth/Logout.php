<?php

namespace App\Core\Livewire\Auth;

use Auth;
use Illuminate\View\View;
use App\Core\Livewire\Component;
use Illuminate\Routing\Redirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;

class Logout extends Component
{
    public function render(): Factory | View
    {
        return view('livewire.auth.logout');
    }

    public function logout(): Redirector|RedirectResponse
    {
        Auth::logout();

        return redirect()->route('login');
    }
}
