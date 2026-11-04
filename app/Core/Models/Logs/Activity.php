<?php

namespace App\Core\Models\Logs;

use App\Core\Constants\Database\DbConstants;
use Spatie\Activitylog\Models\Activity as BaseActivity;

class Activity extends BaseActivity
{
    protected $connection = DbConstants::CONNECTION_LOGS;
}
