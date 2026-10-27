<?php

namespace App\Models\Logs;

use App\Constants\Database\DbConstants;
use App\Models\AbstractModel;

abstract class BaseModel extends AbstractModel
{
    protected $connection = DbConstants::CONNECTION_LOGS;
}
