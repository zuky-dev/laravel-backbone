<?php

namespace App\Core\Services;

use App\Auth\Constants\AuthConstants;
use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Models\Permission;
use App\Core\Models\Role;
use App\Core\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Nobody can give more than they have: a user works only with the permissions they hold
 * and with the roles made of these permissions. The rest stays as it was.
 */
class RoleService
{
    /**
     * @return Collection<int, Permission>
     */
    public function getPermissions(): Collection
    {
        return Permission::query()->orderBy('id')->get();
    }

    /**
     * @param  array{title: array<string, ?string>, description?: array<string, ?string>}  $data
     */
    public function savePermission(Permission $permission, array $data): Permission
    {
        $old = $this->getTexts($permission);

        $this->fillTexts($permission, $data);
        $permission->save();

        $this->logChanges($permission, 'updated', $old, $this->getTexts($permission));

        return $permission;
    }

    /**
     * Permissions a basic role cannot lose, otherwise it would stop working or lock everybody out
     *
     * @return string[]
     */
    public function getRequiredPermissions(?Role $role): array
    {
        return match (true) {
            !$role?->isBasic() => [],
            $role->name === AuthConstants::ROLE_SUPERADMIN => $this->getPermissions()->pluck('name')->all(),
            default => [$role->name],
        };
    }

    public function canGrant(User $actor, string $permission): bool
    {
        return $actor->can($permission);
    }

    public function canManage(User $actor, Role $role): bool
    {
        return $role->permissions->every(fn(Permission $permission): bool => $this->canGrant($actor, $permission->name));
    }

    /**
     * @return Collection<int, Role>
     */
    public function getAssignableRoles(User $actor): Collection
    {
        return Role::query()
            ->with('permissions')
            ->orderBy('id')
            ->get()
            ->filter(fn(Role $role): bool => $this->canManage($actor, $role))
            ->values();
    }

    /**
     * @param  array{name?: string, title: array<string, ?string>, description?: array<string, ?string>, permissions?: string[]}  $data
     */
    public function save(Role $role, array $data, User $actor): Role
    {
        $isNew = !$role->exists;
        $old = $isNew ? [] : $this->getLoggedValues($role);

        $role->getConnection()->transaction(function () use ($role, $data, $actor, $isNew): void {
            if ($isNew) {
                $role->name = $data['name'];
            }

            $this->fillTexts($role, $data);
            $role->save();

            $role->syncPermissions(array_unique([
                ...$this->merge(
                    $role->permissions->pluck('name')->all(),
                    $data['permissions'] ?? [],
                    fn(string $permission): bool => $this->canGrant($actor, $permission)
                ),
                ...$this->getRequiredPermissions($role),
            ]));
        });

        $this->logChanges($role, $isNew ? 'created' : 'updated', $old, $this->getLoggedValues($role));

        return $role;
    }

    /**
     * @param  string[]  $names
     */
    public function syncUserRoles(User $user, array $names, User $actor): void
    {
        $getNames = fn(): array => $user->roles()->orderBy('id')->pluck('name')->all();
        $assignable = $this->getAssignableRoles($actor)->pluck('name')->all();
        $old = $getNames();

        $user->syncRoles($this->merge($old, $names, fn(string $name): bool => in_array($name, $assignable, true)));

        $this->logChanges($user, 'updated', ['roles' => implode(', ', $old)], ['roles' => implode(', ', $getNames())]);
    }

    /**
     * Applies the requested values only where it is allowed, the others keep the current state
     *
     * @param  string[]  $current
     * @param  string[]  $requested
     * @param  callable(string): bool  $isAllowed
     * @return string[]
     */
    private function merge(array $current, array $requested, callable $isAllowed): array
    {
        return array_values(array_unique([
            ...array_filter($current, fn(string $name): bool => !$isAllowed($name)),
            ...array_filter($requested, $isAllowed),
        ]));
    }

    /**
     * A language missing in the form keeps its text
     *
     * @param  array<string, mixed>  $data
     */
    private function fillTexts(Role|Permission $model, array $data): void
    {
        foreach ($model->getTranslatableAttributes() as $attribute) {
            $model->replaceTranslations($attribute, array_filter(
                [...$model->getTranslations($attribute), ...$data[$attribute] ?? []],
                filled(...)
            ));
        }
    }

    /**
     * @return array<string, array<string, string>|null>
     */
    private function getTexts(Role|Permission $model): array
    {
        return array_map(function (array $texts): ?array {
            // MySQL returns the keys of a JSON in its own order
            ksort($texts);

            return $texts ?: null;
        }, $model->getTranslations());
    }

    private function getLoggedValues(Role $role): array
    {
        return [
            'code' => $role->name,
            ...$this->getTexts($role),
            'permissions' => $role->permissions()->orderBy('id')->pluck('name')->implode(', '),
        ];
    }

    private function logChanges(Model $model, string $event, array $old, array $new): void
    {
        $changed = array_filter($new, fn(mixed $value, string $key): bool => $value !== ($old[$key] ?? null), ARRAY_FILTER_USE_BOTH);

        if ($changed === []) {
            return;
        }

        activity(ActivityLogConstants::DEFAULT_LOG_NAME)
            ->performedOn($model)
            ->event($event)
            ->withChanges(['attributes' => $changed, 'old' => array_intersect_key($old, $changed)])
            ->log($event);
    }
}
