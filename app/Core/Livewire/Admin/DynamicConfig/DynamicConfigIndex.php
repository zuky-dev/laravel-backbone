<?php

namespace App\Core\Livewire\Admin\DynamicConfig;

use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Services\DynamicConfigService;
use App\Core\Http\Types\Datatable\Column\ButtonGroupColumn;
use App\Core\Http\Types\Datatable\Column\Partials\ActionButton;
use App\Core\Http\Types\Datatable\Column\DynamicConfig\ValueColumn;

class DynamicConfigIndex extends Component
{
    use WithDatatable;

    private DynamicConfigService $dynamicConfigService;

    protected $listeners = [
        'refreshCodeMirror' => '$refresh',
        'refreshComponent' => '$refresh'
    ];

    public function updated()
    {
        // $this->dispatch('codemirror:reinit');
    }

    public function __construct()
    {
        $this->initDatatables();
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        DynamicConfigService $dynamicConfigService
    ): void {
        $this->dynamicConfigService = $dynamicConfigService;
    }

    /**
     * Pass variables from view
     */
    public function mount(): void {}

    public function render(): Factory | View
    {
        $models = $this->getDatatableData(
            $this->dynamicConfigService,
        );

        return view('livewire.core.admin.dynamic-config.dynamic-config-index', [
            'models' => $models,
            'columns' => [
                TextColumn::make(
                    __('admin/developer.dynamic-config.index.columns.code'),
                    'name'
                ),
                TextColumn::make(
                    __('admin/developer.dynamic-config.index.columns.name'),
                    'label'
                ),
                ValueColumn::make(
                    __('admin/developer.dynamic-config.index.columns.value'),
                    'value'
                ),
                ButtonGroupColumn::make(
                    __('datatable/columns.actions.title'),
                    [
                        ActionButton::make(
                            icon: 'pen',
                            methodName: 'openEditModal',
                            modelIdentifier: 'name'
                        )
                    ]
                )
            ],
        ]);
    }

    public function openEditModal(int|string $configName): void
    {
        $this->openModal('core.admin.dynamic-config.form', [
            'configName' => $configName
        ]);
    }
}
