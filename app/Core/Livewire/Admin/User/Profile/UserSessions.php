<?php

namespace App\Core\Livewire\Admin\User\Profile;

use App\Core\Constants\Dashboard\NotificationConstants;
use App\Core\Http\Requests\Admin\User\ProfileSessionsLogoutRequest;
use App\Core\Livewire\Admin\Component;
use App\Core\Models\User;
use App\Core\Services\UserService;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use Illuminate\Support\Collection;

class UserSessions extends Component
{
    private UserService $userService;

    public User $user;
    public Collection $sessions;

    public bool $showForm = false;

    public string $password = '';

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(): void
    {
        $this->userService = resolve(UserService::class);
    }

    /**
     * Pass variables from view
     */
    public function mount(): void
    {
        $this->user = $this->userService->getCurrent();
        $this->sessions = $this->userService->getCurrentSessions();
    }

    public function render(): Factory | View
    {
        return view('livewire.core.admin.user.profile.user-sessions');
    }

    public function showPassword(bool $value): void
    {
        $this->showForm = $value;

        if (!$this->showForm) {
            $this->password = '';
        }
    }

    public function logoutSessions(): void
    {
        $data = $this->validateViaRequest(ProfileSessionsLogoutRequest::class);

        $this->userService->deleteOtherSessions($data['password']);

        $this->addNotification(
            NotificationConstants::TYPE_SUCCESS,
            __('admin/user.profile.alerts.sessions')
        );
        $this->showPassword(false);
    }
}
