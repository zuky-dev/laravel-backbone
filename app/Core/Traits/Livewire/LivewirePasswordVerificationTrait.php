<?php

namespace App\Core\Traits\Livewire;

use App\Auth\Services\AuthService;
use App\Core\Http\Requests\Admin\User\PasswordVerificationRequest;

/**
 * dependent on LivevireRequestTrait
 */
trait LivewirePasswordVerificationTrait
{
    protected AuthService $authServiceForTrait;

    public function bootLivewirePasswordVerificationTrait(AuthService $authServiceForTrait): void
    {
        $this->authServiceForTrait = $authServiceForTrait;
    }

    public function verifyPassword(string $password): bool
    {
        $password = $this->validateDataViaRequest(
            ['password' => $password],
            PasswordVerificationRequest::class
        )['password'] ?? null;

        return $this->authServiceForTrait->checkPassword($password);
    }
}
