<?php

namespace App\Core\Services;

use Auth;
use Hash;
use App\Core\Models\User;
use Illuminate\Support\Collection;
use Cjmellor\BrowserSessions\Facades\BrowserSessions;

class UserService extends BaseService
{
    public function __construct(
        User $model
    ) {
        parent::__construct($model);

        self::addToMethods(static::CREATE_METHODS, 'setPassword');
        self::addToMethods(static::UPDATE_METHODS, 'setPassword');
    }

    public function attemptToAuth(string $email, string $password, bool $remember = false): bool
    {
        return Auth::attempt(['email' => $email, 'password' => $password], $remember);
    }

    public function getByMail(string $email): ?User
    {
        /**
         * @var ?User $user
         */
        $user = $this->model->getByColumn('email', $email);

        return $user;
    }

    public function getCurrent(): ?User
    {
        /**
         * @var ?User $user
         */
        $user = request()->user();

        return $user;
    }

    public function getCurrentSessions(): Collection
    {
        return BrowserSessions::sessions();
    }

    public function deleteOtherSessions(string $password): void
    {
        BrowserSessions::logoutOtherSessions($password);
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
