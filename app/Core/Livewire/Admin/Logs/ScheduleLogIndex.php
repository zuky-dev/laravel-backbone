<?php

namespace App\Core\Livewire\Admin\Logs;

use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Http\Types\Datatable\Column\ButtonGroupColumn;
use App\Core\Http\Types\Datatable\Filter\DateBetweenFilter;
use App\Core\Http\Types\Datatable\Column\Partials\ActionButton;
use App\Core\Services\Logs\ScheduleLogService;

class ScheduleLogIndex extends Component
{
    use WithDatatable;

    private ScheduleLogService $scheduleLogService;

    public function __construct()
    {
        $this->initDatatables();
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        ScheduleLogService $scheduleLogService
    ): void {
        $this->scheduleLogService = $scheduleLogService;
    }

    /**
     * Pass variables from view
     */
    public function mount(): void {}

    public function render(): Factory | View
    {
        $models = $this->getDatatableData(
            $this->scheduleLogService,
        );

        return view('livewire.core.admin.logs.schedule-log-index', [
            'models' => $models,
            'columns' => [
                TextColumn::make(
                    __('admin/logs.schedule-logs.index.columns.command'),
                    'command'
                ),
                TextColumn::make(
                    __('admin/logs.schedule-logs.index.columns.expression'),
                    'expression',
                    150
                ),
                TextColumn::make(
                    __('admin/logs.schedule-logs.index.columns.commit'),
                    'projectGitString'
                ),
                TextColumn::make(
                    __('admin/logs.schedule-logs.index.columns.created-at'),
                    'createdAt'
                )->sortable('created-at'),
            ],
            'filters' => [
                DateBetweenFilter::make(
                    __('admin/logs.schedule-logs.index.filter.created-between'),
                    'created-at',
                    $this->getFilterDto('created-at')
                )
            ]
        ]);
    }
}
