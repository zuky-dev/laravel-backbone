<?php

namespace App\Core\Livewire\Admin;

use Throwable;
use Livewire\Livewire;
use App\Core\Livewire\Component as BaseComponent;
use App\Core\Traits\Livewire\LivewireDashboardTrait;
use App\Core\Http\Middleware\Telescope\TelescopeUserTrack;

abstract class Component extends BaseComponent
{
    use LivewireDashboardTrait;
}
