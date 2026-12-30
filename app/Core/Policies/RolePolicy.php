<?php

namespace App\Core\Policies;

use App\Auth\Constants\AuthConstants;
use App\Core\Models\Role;
use App\Core\Models\User;
use App\Core\Services\RoleService;

class RolePolicy
{
    public function __construct(private readonly RoleService $roles) {}

    public function viewAny(User $user): bool
    {
        return $user->can(AuthConstants::CAN_ADMIN);
    }

    public function create(User $user): bool
    {
        return $user->can(AuthConstants::CAN_ADMIN);
    }

    public function update(User $user, Role $role): bool
    {
        return $user->can(AuthConstants::CAN_ADMIN) && $this->roles->canManage($user, $role);
    }

    /**
     * Deleting a role of your own could lock you out
     */
    public function delete(User $user, Role $role): bool
    {
        return !$role->isBasic() && !$user->hasRole($role) && $this->update($user, $role);
    }
}
