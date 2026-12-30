<?php

namespace App\Auth\Constants;

final class AuthConstants
{
    public const CAN_SUPERADMIN = 'super-admin';
    public const CAN_ADMIN = 'admin';
    public const CAN_USER = 'user';
    public const CAN_LOGWATCH = 'logwatcher';

    public const ROLE_SUPERADMIN = 'super-admin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_USER = 'user';
    public const ROLE_LOGWATCH = 'logwatcher';

    /**
     * Roles which cannot be deleted
     */
    public const BASIC_ROLES = [
        self::ROLE_SUPERADMIN,
        self::ROLE_ADMIN,
        self::ROLE_USER,
        self::ROLE_LOGWATCH,
    ];
}
