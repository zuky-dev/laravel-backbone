<?php

namespace App\Core\Models;

use App\Core\Constants\Database\DbConstants;
use App\Core\Traits\Model\HasTranslatedTextsTrait;
use Spatie\Permission\Models\Permission as BasePermission;

/**
 * Permissions are checked in the source code, so they are created there too. Only the texts are changed in the administration.
 */
class Permission extends BasePermission
{
    use HasTranslatedTextsTrait;

    protected $connection = DbConstants::CONNECTION_MAIN;
}
