<?php

namespace App\Core\Http\Types\Datatable\Column\Partials;

use App\Core\Models\AbstractModel;
use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Constants\Dashboard\TableConstants;

abstract class AbstractButton
{
    abstract public function render(AbstractModel|AbstractAuthenticatable $model): string;
}
