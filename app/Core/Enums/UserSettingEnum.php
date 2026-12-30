<?php

namespace App\Core\Enums;

/**
 * Keys of the `users.user_settings` column
 */
enum UserSettingEnum: string
{
    case LANGUAGE = 'language';

    // A super admin sees the system as this user, see `UserSwitchService`
    case SWITCHED_TO_USER_ID = 'switched_to_user_id';
    case SWITCHED_SINCE = 'switched_since';
}
