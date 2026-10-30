<?php

namespace App\Core\Livewire\Admin\Dashboard;

use App\Core\Livewire\Component;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

class UserDisplay extends Component
{
    protected $listeners = [
        'profile-updated' => '$refresh'
    ];

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(): void {}

    /**
     * Pass variables from view
     */
    public function mount(): void {}

    public function render(): Factory | View
    {
        return view('livewire.core.admin.dashboard.user-display');
    }
}
