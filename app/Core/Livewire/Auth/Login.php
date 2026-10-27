<?php

namespace App\Core\Livewire\Auth;

use Illuminate\View\View;
use App\Core\Livewire\Component;
use App\Core\Services\UserService;
use Illuminate\Routing\Redirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Requests\Auth\LoginRequest;

class Login extends Component
{
    private UserService $userService;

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
        $this->userService = resolve(UserService::class);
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

        if ($this->userService->attemptToAuth($this->email, $this->password, $this->remember)) {
            return redirect()->route('admin.home');
        } else {
            $this->addError('login', __('auth.alerts.error.login'));
            return null;
        }
    }
}
