<?php

namespace App\Core\Models;

use App\Auth\Constants\AuthConstants;
use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Constants\Database\DbConstants;
use App\Core\Traits\Model\HasTranslatedTextsTrait;
use Spatie\Permission\Models\Role as BaseRole;

/**
 * @property string $name code of the role used in the source code, for example `super-admin`
 * @property ?string $title name of the role in the current language
 * @property-read string $label
 */
class Role extends BaseRole
{
    use HasTranslatedTextsTrait;

    protected $connection = DbConstants::CONNECTION_MAIN;

    /**
     * The code of the application counts on the basic roles
     *
     * It has to be registered before the traits, `HasPermissions` takes the permissions away in the same event
     */
    protected static function booting(): void
    {
        static::deleting(fn(self $role): ?bool => $role->isBasic() ? false : null);
    }

    protected static function booted(): void
    {
        // Creating and editing is logged with the permissions in `RoleService`
        static::deleted(fn(self $role) => activity(ActivityLogConstants::DEFAULT_LOG_NAME)
            ->performedOn($role)
            ->event('force-deleted')
            ->withProperties(['name' => $role->name])
            ->log('force-deleted'));
    }

    public function isBasic(): bool
    {
        return in_array($this->name, AuthConstants::BASIC_ROLES, true);
    }
}
