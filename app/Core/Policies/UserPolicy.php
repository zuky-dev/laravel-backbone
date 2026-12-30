<?php

namespace App\Core\Policies;

use App\Auth\Constants\AuthConstants;
use App\Core\Models\User;
use Spatie\Permission\Models\Permission;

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
     * A user can be managed only by somebody with at least the same permissions, otherwise an admin could take
     * the account of a super admin over
     */
    private function canManage(User $user, User $model): bool
    {
        if (!$user->can(AuthConstants::CAN_ADMIN)) {
            return false;
        }

        return $model->getAllPermissions()->every(fn(Permission $permission): bool => $user->can($permission->name));
    }
}
