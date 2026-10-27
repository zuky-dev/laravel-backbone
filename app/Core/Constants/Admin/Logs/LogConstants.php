<?php

namespace App\Core\Constants\Admin\Logs;

final class LogConstants
{
    public const MAX_SEVERITY = 8;

    public const TYPE_EMERGENCY = 'emergency';
    public const TYPE_ALERT = 'alert';
    public const TYPE_CRITICAL = 'critical';
    public const TYPE_ERROR = 'error';
    public const TYPE_WARNING = 'warning';
    public const TYPE_NOTICE = 'notice';
    public const TYPE_INFO = 'info';
    public const TYPE_DEBUG = 'debug';

    public const MAPPING = [
        self::TYPE_EMERGENCY => [
            'severity' => 8,
            'colorClass' => 'danger'
        ],
        self::TYPE_ALERT => [
            'severity' => 7,
            'colorClass' => 'danger'
        ],
        self::TYPE_CRITICAL => [
            'severity' => 6,
            'colorClass' => 'danger'
        ],
        self::TYPE_ERROR => [
            'severity' => 5,
            'colorClass' => 'danger'
        ],
        self::TYPE_WARNING => [
            'severity' => 4,
            'colorClass' => 'warning'
        ],
        self::TYPE_NOTICE => [
            'severity' => 3,
            'colorClass' => 'info'
        ],
        self::TYPE_INFO => [
            'severity' => 2,
            'colorClass' => 'info'
        ],
        self::TYPE_DEBUG => [
            'severity' => 1,
            'colorClass' => 'info'
        ]
    ];
}
