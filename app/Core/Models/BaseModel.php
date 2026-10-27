<?php

namespace App\Core\Models;

use App\Core\Constants\Database\DbConstants;
use Illuminate\Database\Eloquent\SoftDeletes;

abstract class BaseModel extends AbstractModel
{
    use SoftDeletes;

    protected $connection = DbConstants::CONNECTION_MAIN;
}
