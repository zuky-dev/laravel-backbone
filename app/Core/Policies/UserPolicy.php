<?php

namespace App\Core\Policies;

use App\Auth\Constants\AuthConstants;
use App\Core\Models\User;

/**
 * Who may open the users at all is decided by `UserResource::canAccess()`
 */
class UserPolicy
{
    public function update(User $user, User $model): bool
    {
        return $this->canManage($user, $model);
    }

    public function delete(User $user, User $model): bool
    {
        return $this->canManage($user, $model);
    }

    public function forceDelete(User $user, User $model): bool
    {
        return $this->canManage($user, $model);
    }

    public function restore(User $user, User $model): bool
    {
        return $this->canManage($user, $model);
    }

    /**
     * A super admin can be managed only by another super admin, otherwise an admin could take the account over
     */
    private function canManage(User $user, User $model): bool
    {
        if (!$user->can(AuthConstants::CAN_ADMIN)) {
            return false;
        }

        return !$model->can(AuthConstants::CAN_SUPERADMIN) || $user->can(AuthConstants::CAN_SUPERADMIN);
    }
}
