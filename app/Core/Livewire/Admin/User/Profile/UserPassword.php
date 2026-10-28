<?php

namespace App\Core\Livewire\Admin\User\Profile;

use App\Core\Constants\Dashboard\NotificationConstants;
use App\Core\Http\Requests\Admin\User\PasswordChangeRequest;
use App\Core\Livewire\Admin\Component;
use App\Core\Services\UserService;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

class UserPassword extends Component
{
    private UserService $userService;

    public string $passwordOld = '';
    public string $password = '';
    public string $passwordConfirm = '';

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(): void
    {
        $this->userService = resolve(UserService::class);
    }

    public function render(): Factory | View
    {
        return view('livewire.core.admin.user.profile.user-password');
    }

    public function updated($field): void
    {
        if (in_array($field, ['password', 'passwordConfirm'])) {
            $this->validateViaRequest(PasswordChangeRequest::class, [
                'password',
                'passwordConfirm'
            ]);
        }
    }

    public function changePassword(): void
    {
        $data = $this->validateViaRequest(PasswordChangeRequest::class);

        $this->userService->update(
            $this->userService->getCurrent(),
            ['password' => $data['password']]
        );

        $this->addNotification(
            NotificationConstants::TYPE_SUCCESS,
            __('admin/user.profile.alerts.passwords')
        );

        $this->reset();
    }
}
