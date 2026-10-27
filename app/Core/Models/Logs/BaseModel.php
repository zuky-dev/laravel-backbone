<?php

namespace App\Core\Models\Logs;

use App\Core\Constants\Database\DbConstants;
use App\Core\Models\AbstractModel;

abstract class BaseModel extends AbstractModel
{
    protected $connection = DbConstants::CONNECTION_LOGS;
}
