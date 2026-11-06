<?php

namespace App\Auth\Services;

use Auth;
use Hash;
use App\Core\Models\User;

class AuthService
{
    public function __construct(
        private User $model
    ) {}

    public function attemptToAuth(string $email, string $password, bool $remember = false): bool
    {
        return Auth::attempt(['email' => $email, 'password' => $password], $remember);
    }

    public function logout(): bool
    {
        Auth::logout();

        return true;
    }


    public function create(array $data): User
    {
        $model = $this->model->create($data);
        $this->setPassword($model, $data);

        return $model;
    }

    public function checkPassword(?string $password): bool
    {
        /**
         * @var User $user
         */
        $user = request()->user();

        return Hash::check($password, $user->password);
    }

    protected function setPassword(User $model, array $data): void
    {
        if ($data['password']) {
            $model->password = Hash::make($data['password']);
            $model->save();
        }
    }
}
