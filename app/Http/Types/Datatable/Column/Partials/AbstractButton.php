<?php

namespace App\Http\Types\Datatable\Column\Partials;

use App\Models\AbstractModel;
use App\Models\AbstractAuthenticatable;
use App\Constants\Dashboard\TableConstants;

abstract class AbstractButton
{
    abstract public function render(AbstractModel|AbstractAuthenticatable $model): string;
}
