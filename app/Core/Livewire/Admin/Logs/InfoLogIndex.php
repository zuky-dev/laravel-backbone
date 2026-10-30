<?php

namespace App\Core\Livewire\Admin\Logs;

use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Constants\Admin\Logs\LogConstants;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Services\Logs\InfoLogService;
use App\Core\Http\Types\Datatable\Filter\SelectFilter;
use App\Core\Http\Types\Datatable\Column\ButtonGroupColumn;
use App\Core\Http\Types\Datatable\Filter\DateBetweenFilter;
use App\Core\Http\Types\Datatable\Column\Partials\ActionButton;
use App\Core\Http\Types\Datatable\Column\Logs\InfoLog\SeverityColumn;
use App\Core\Livewire\Admin\Logs\InfoLogShow;

class InfoLogIndex extends Component
{
    use WithDatatable;

    private InfoLogService $infoLogService;

    public function __construct()
    {
        $this->initDatatables();
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        InfoLogService $infoLogService
    ): void {
        $this->infoLogService = $infoLogService;
    }

    /**
     * Pass variables from view
     */
    public function mount(): void {}

    public function render(): Factory | View
    {
        $models = $this->getDatatableData(
            $this->infoLogService,
        );

        return view('livewire.core.admin.logs.info-log-index', [
            'models' => $models,
            'columns' => [
                TextColumn::make(
                    __('admin/logs.info-logs.index.columns.uuid'),
                    'reference'
                ),
                SeverityColumn::make(
                    __('admin/logs.info-logs.index.columns.severity'),
                    'severity'
                )->sortable('severity'),
                TextColumn::make(
                    __('admin/logs.info-logs.index.columns.message'),
                    'message',
                    150
                ),
                TextColumn::make(
                    __('admin/logs.info-logs.index.columns.created-at'),
                    'createdAt'
                )->sortable('created-at'),
                ButtonGroupColumn::make(
                    __('datatable/columns.actions.title'),
                    [
                        ActionButton::make(
                            icon: 'eye',
                            methodName: 'openLogModal',
                            modelIdentifier: 'uuid'
                        )
                    ]
                )
            ],
            'filters' => [
                DateBetweenFilter::make(
                    __('admin/logs.info-logs.index.filter.created-between'),
                    'created-at',
                    $this->getFilterDto('created-at')
                ),
                SelectFilter::make(
                    __('admin/logs.info-logs.index.filter.severity.title'),
                    'severity',
                    $this->getFilterDto('severity'),
                    mapping: $this->buildSeveritySelectOptions()
                )
            ]
        ]);
    }

    public function openLogModal(int|string $uuid): void
    {
        $this->openModal(InfoLogShow::class, [
            'uuid' => $uuid
        ]);
    }

    private function buildSeveritySelectOptions(): array
    {
        $options = [];
        foreach (LogConstants::MAPPING as $key => $severity) {
            $options[$key] = __('admin/logs.info-logs.index.filter.severity.' . $key);
        }

        return $options;
    }
}
