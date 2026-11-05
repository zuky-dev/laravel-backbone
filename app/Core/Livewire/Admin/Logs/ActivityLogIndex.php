<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\SubjectColumn;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Http\Types\Datatable\Column\ButtonGroupColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\ActivityLogTranslateColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\AttributeChangesColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\CauserColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\PropertiesColumn;
use App\Core\Http\Types\Datatable\Filter\DateBetweenFilter;
use App\Core\Http\Types\Datatable\Column\Partials\ActionButton;
use App\Core\Services\Logs\ActivityLogService;

class ActivityLogIndex extends Component
{
    use WithDatatable;

    private ActivityLogService $activityLogService;

    public function __construct()
    {
        $this->initDatatables();
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        ActivityLogService $activityLogService
    ): void {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Pass variables from view
     */
    public function mount(): void {}

    public function render(): Factory | View
    {
        $models = $this->getDatatableData(
            $this->activityLogService,
        );

        return view('livewire.core.admin.logs.activity-log-index', [
            'models' => $models,
            'columns' => [
                TextColumn::make(
                    __('datatable/columns.id'),
                    'id'
                ),
                ActivityLogTranslateColumn::make(
                    __('admin/logs.activity-logs.index.columns.log-name'),
                    'log_name',
                ),
                ActivityLogTranslateColumn::make(
                    __('admin/logs.activity-logs.index.columns.event'),
                    'event',
                ),
                CauserColumn::make(
                    __('admin/logs.activity-logs.index.columns.causer'),
                    'causer_id',
                ),
                SubjectColumn::make(
                    __('admin/logs.activity-logs.index.columns.subject'),
                    'subject_id',
                ),
                AttributeChangesColumn::make(
                    __('admin/logs.activity-logs.index.columns.changes'),
                    'attribute_changes'
                ),
                PropertiesColumn::make(
                    __('admin/logs.activity-logs.index.columns.properties'),
                    'properties'
                ),
                TextColumn::make(
                    __('admin/logs.activity-logs.index.columns.created-at'),
                    'createdAt'
                ),
                //     ButtonGroupColumn::make(
                //         __('datatable/columns.actions.title'),
                //         [
                //             ActionButton::make(
                //                 icon: 'eye',
                //                 methodName: 'openExceptionModal',
                //                 modelIdentifier: 'uuid'
                //             )
                //         ]
                //     )
            ],
            'filters' => [
                //     DateBetweenFilter::make(
                //         __('admin/logs.exceptions.index.filter.thrown-between'),
                //         'thrown-at',
                //         $this->getFilterDto('thrown-at')
                //     )
            ]
        ]);
    }
}
