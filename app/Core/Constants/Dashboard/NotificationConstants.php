<?php

namespace App\Core\Constants\Dashboard;

final class NotificationConstants
{
    public const TYPE_SUCCESS = 'success';
    public const TYPE_WARNING = 'warning';
    public const TYPE_DANGER = 'error';
    public const TYPE_INFO = 'info';

    public const TYPES = [
        self::TYPE_SUCCESS,
        self::TYPE_WARNING,
        self::TYPE_DANGER,
        self::TYPE_INFO
    ];
}
