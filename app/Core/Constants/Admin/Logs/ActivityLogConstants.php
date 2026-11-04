<?php

namespace App\Core\Constants\Admin\Logs;

final class ActivityLogConstants
{
    public const DEFAULT_LOG_NAME = 'history';

    public const DEFAULT_UNTRACKED_COLUMNS = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
