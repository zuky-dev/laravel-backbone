<?php

namespace App\Core\Models;

use App\Core\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use App\Core\Interfaces\Model\ModelInterface;

abstract class AbstractModel extends Model implements ModelInterface
{
    use ModelTrait;

    protected $guarded = ['id'];

    protected $dateFormat = 'd.m.Y H:i';
}
