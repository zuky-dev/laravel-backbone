<?php

namespace App\Core\Livewire\Auth;

use Illuminate\View\View;
use App\Core\Livewire\Component;
use App\Core\Services\UserService;
use App\Core\Constants\AuthConstants;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Requests\Auth\RegisterRequest;
use App\Core\Traits\Livewire\LivewireDashboardTrait;

class Register extends Component
{
    use LivewireDashboardTrait;

    private UserService $userService;

    public string $account;
    public string $email;
    public string $password;
    public string $passwordConfirm;

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(): void
    {
        $this->userService = resolve(UserService::class);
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

        $user = $this->userService->create($data);
        $user->assignRole(AuthConstants::ROLE_USER);

        $this->addFlash('register', __('auth.alerts.success.register', ['account' => $user->account]));
    }
}
