<?php

namespace App\Core\Livewire;

use App\Core\Traits\General\ActivityLogTrait;
use Livewire\Component as BaseComponent;
use App\Core\Traits\Livewire\LivewireRequestTrait;
use App\Core\Traits\Livewire\LivewireRatelimitTrait;

abstract class Component extends BaseComponent
{
    use LivewireRequestTrait;
    use LivewireRatelimitTrait;
    use ActivityLogTrait;
}
