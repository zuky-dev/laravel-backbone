<?php

namespace App\Auth\Models;

use App\Core\Traits\Model\LogsActivityTrait;
use App\Core\Traits\ModelTrait;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Core\Interfaces\Model\ModelInterface;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

abstract class AbstractAuthenticatable extends Authenticatable implements ModelInterface
{
    use ModelTrait;
    use Notifiable;
    use HasRoles;
    use HasApiTokens;
    use LogsActivityTrait;

    protected $guarded = ['id'];
}
