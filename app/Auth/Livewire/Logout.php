<?php

namespace App\Auth\Livewire;

use App\Auth\Services\AuthService;
use Auth;
use Illuminate\View\View;
use App\Core\Livewire\Component;
use Illuminate\Routing\Redirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;

class Logout extends Component
{
    private AuthService $authService;

    public function boot(): void
    {
        $this->authService = resolve(AuthService::class);
    }

    public function render(): Factory | View
    {
        return view('livewire.auth.logout');
    }

    public function logout(): Redirector|RedirectResponse
    {
        $this->authService->logout();

        return redirect()->route('login');
    }
}
