<?php

namespace App\Auth\Livewire;

use App\Auth\Services\AuthService;
use Illuminate\View\View;
use App\Core\Livewire\Component;
use Illuminate\Routing\Redirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use App\Auth\Http\Requests\LoginRequest;

class Login extends Component
{
    private AuthService $authService;

    public bool $showRegister;

    public string $email;
    public string $password;
    public bool $remember = true;

    public string $nameNew;
    public string $emailNew;
    public string $passwordNew;
    public string $passwordNewConfirm;

    public function boot(): void
    {
        $this->authService = resolve(AuthService::class);
        $this->showRegister = config('auth.operation.register');
    }

    public function render(): Factory|View
    {
        return view('livewire.auth.login', [
            'showRegister' => $this->showRegister
        ]);
    }

    public function login(): Redirector|RedirectResponse|null
    {
        $this->validateViaRequest(LoginRequest::class);

        if ($this->authService->attemptToAuth($this->email, $this->password, $this->remember)) {
            return redirect()->route('admin.home');
        } else {
            $this->addError('login', __('auth.alerts.error.login'));
            return null;
        }
    }
}
