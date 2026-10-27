<?php

namespace App\Core\Traits\Livewire;

use App\Core\Services\UserService;
use App\Core\Http\Requests\Admin\User\PasswordVerificationRequest;

/**
 * dependent on LivevireRequestTrait
 */
trait LivewirePasswordVerificationTrait
{
    protected UserService $userServiceForTrait;

    public function bootLivewirePasswordVerificationTrait(UserService $userServiceForTrait): void
    {
        $this->userServiceForTrait = $userServiceForTrait;
    }

    public function verifyPassword(string $password): bool
    {
        $password = $this->validateDataViaRequest(
            ['password' => $password],
            PasswordVerificationRequest::class
        )['password'] ?? null;

        return $this->userServiceForTrait->checkPassword($password);
    }
}
