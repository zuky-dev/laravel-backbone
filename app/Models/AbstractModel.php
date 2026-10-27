<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;
use App\Interfaces\Model\ModelInterface;

abstract class AbstractModel extends Model implements ModelInterface
{
    use ModelTrait;

    protected $guarded = ['id'];

    protected $dateFormat = 'd.m.Y H:i';
}
