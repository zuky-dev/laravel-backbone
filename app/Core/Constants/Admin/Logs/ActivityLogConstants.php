<?php

namespace App\Core\Constants\Admin\Logs;

final class ActivityLogConstants
{
    public const DEFAULT_LOG_NAME = 'history';
    public const LOG_AUDIT_LOG_NAME = 'log-audit';

    public const DEFAULT_UNTRACKED_COLUMNS = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public const LOG_AUDIT_SHOW_ENV_EVENT = 'show-env';
    public const LOG_AUDIT_DOWNLOAD_LOG = 'download-log';
    public const LOG_AUDIT_USER_SWITCH_START = 'user-switch-start';
    public const LOG_AUDIT_USER_SWITCH_STOP = 'user-switch-stop';

    public const IGNORE_CHANGES_DISPLAY_ON_EVENTS = [
        'deleted',
        'force-deleted',
        'restored'
    ];
}
