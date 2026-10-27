<?php

namespace App\Traits\Livewire;

use App\Services\UserService;
use App\Http\Requests\Admin\User\PasswordVerificationRequest;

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
