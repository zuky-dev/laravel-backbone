<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Constants\Model\FilterConstants;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\SubjectColumn;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\ActivityLogTranslateColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\AttributeChangesColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\CauserColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\PropertiesColumn;
use App\Core\Http\Types\Datatable\Filter\DateBetweenFilter;
use App\Core\Http\Types\Datatable\Filter\InputFilter;
use App\Core\Http\Types\Datatable\Filter\MultiSelectFilter;
use App\Core\Http\Types\Datatable\Filter\SelectFilter;
use App\Core\Models\User;
use App\Core\Services\Logs\ActivityLogService;
use App\Core\Services\UserService;

class ActivityLogIndex extends Component
{
    use WithDatatable;

    private ActivityLogService $activityLogService;
    private UserService $userService;

    public function __construct()
    {
        $this->initDatatables();
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        ActivityLogService $activityLogService,
        UserService $userService
    ): void {
        $this->activityLogService = $activityLogService;
        $this->userService = $userService;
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
                )->sortable('created-at'),
            ],
            'filters' => [
                SelectFilter::make(
                    __('admin/logs.activity-logs.index.filter.log-name'),
                    'log-name',
                    $this->getFilterDto('log-name'),
                    mapping: __('admin/activity-log.values.log_name')
                ),
                SelectFilter::make(
                    __('admin/logs.activity-logs.index.filter.event'),
                    'event',
                    $this->getFilterDto('event'),
                    mapping: __('admin/activity-log.values.event')
                ),
                SelectFilter::make(
                    __('admin/logs.activity-logs.index.filter.subject-type'),
                    'subject-type',
                    $this->getFilterDto('subject-type'),
                    mapping: $this->getSubjectTypeMap()
                ),
                InputFilter::make(
                    __('admin/logs.activity-logs.index.filter.subject-id'),
                    'subject-id',
                    $this->getFilterDto('subject-id'),
                    FilterConstants::TYPE_LIKE
                ),
                SelectFilter::make(
                    __('admin/logs.activity-logs.index.filter.causer-id'),
                    'causer-id',
                    $this->getFilterDto('causer-id'),
                    mapping: $this->getUserFilterMap()
                ),
                DateBetweenFilter::make(
                    __('admin/logs.activity-logs.index.filter.created-between'),
                    'thrown-at',
                    $this->getFilterDto('created-at')
                )
            ]
        ]);
    }

    private function getUserFilterMap(): array
    {
        return $this->userService->all(withTrashed: true)->mapWithKeys(function (User $user, int $key) {
            return [$user->id => ($user->trashed() ? '-' : '') . $user->displayName];
        })->toArray();
    }

    private function getSubjectTypeMap(): array
    {
        $translates = __('admin/activity-log.models');

        $map = [];

        foreach ($translates as $class => $translate) {
            $map[$class] = $translate['title'];
        }

        return $map;
    }
}
