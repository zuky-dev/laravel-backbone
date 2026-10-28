<?php

namespace App\Core\Livewire\Admin\User;

use App\Core\Models\User;
use Illuminate\View\View;
use App\Core\Services\UserService;
use App\Core\Livewire\Admin\Component;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Requests\Admin\User\ProfileRequest;
use App\Core\Constants\Dashboard\NotificationConstants;

class UserProfileCard extends Component
{
    private UserService $userService;

    public User $user;

    public ?string $firstName;
    public ?string $lastName;
    public ?string $titleBefore;
    public ?string $titleAfter;
    public string $email;

    public bool $showForm = false;
    public bool $showPassword = false;

    public string $password;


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
        $this->firstName = $this->user?->firstName;
        $this->lastName = $this->user?->lastName;
        $this->titleBefore = $this->user?->titleBefore;
        $this->titleAfter = $this->user?->titleAfter;
        $this->email = $this->user?->email;
        $this->showForm = false;
    }

    public function render(): Factory|View
    {
        return view('livewire.core.admin.user.user-profile-card');
    }

    public function updatedEmail(): void
    {
        if ($this->email !== $this->user->email) {
            $this->showPassword = true;
            return;
        }
        $this->showPassword = false;
    }

    public function updateProfile(): void
    {
        $data = $this->validateViaRequest(ProfileRequest::class);

        /**
         * @var User $user
         */
        $user = $this->userService->update($this->user, $data);
        $this->user = $user;

        $this->dispatch('profile-updated');
        $this->showEdit(false);
        $this->addNotification(
            NotificationConstants::TYPE_SUCCESS,
            __('admin/user.profile.alerts.update')
        );
    }

    public function showEdit(bool $value): void
    {
        $this->showForm = $value;
    }
}
