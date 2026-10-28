<?php

namespace App\Auth\Livewire;

use Illuminate\View\View;
use App\Core\Livewire\Component;
use App\Auth\Constants\AuthConstants;
use App\Auth\Services\AuthService;
use Illuminate\Contracts\View\Factory;
use App\Auth\Http\Requests\RegisterRequest;
use App\Core\Traits\Livewire\LivewireDashboardTrait;

class Register extends Component
{
    use LivewireDashboardTrait;

    private AuthService $authService;

    public string $account;
    public string $email;
    public string $password;
    public string $passwordConfirm;

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(): void
    {
        $this->authService = resolve(AuthService::class);
    }

    public function updated($field): void
    {
        if (in_array($field, ['password', 'passwordConfirm'])) {
            $this->validateViaRequest(RegisterRequest::class, [
                'password',
                'passwordConfirm'
            ]);
        }
    }

    public function render(): Factory | View
    {
        return view('livewire.auth.register');
    }

    public function register(): void
    {
        $data = $this->validateViaRequest(RegisterRequest::class);

        $user = $this->authService->create($data);
        $user->assignRole(AuthConstants::ROLE_USER);

        $this->addFlash('register', __('auth.alerts.success.register', ['account' => $user->account]));
    }
}
