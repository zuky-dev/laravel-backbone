<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Dto\FilterDto;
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
use App\Core\Services\Logs\ActivityLogService;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityLogGlance extends Component
{
    use WithDatatable;

    private ActivityLogService $activityLogService;

    public ?string $modelClass;
    public ?string $modelId;
    public ?string $logName;
    public ?string $logEvent;
    public bool $showModelId;
    public bool $showChanges;

    public function __construct()
    {
        $this->initDatatables(
            /**TODO: opravit withSearch aby slo zadat 'activity' */
        );
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        ActivityLogService $activityLogService,
    ): void {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Pass variables from view
     */
    public function mount(
        ?string $modelClass = null,
        ?string $modelId = null,
        ?string $logName = null,
        ?string $logEvent = null,
        bool $showModelId = true,
        bool $showChanges = true
    ): void {
        $this->modelClass = $modelClass;
        $this->modelId = $modelId;
        $this->logName = $logName;
        $this->logEvent = $logEvent;
        $this->showModelId = $showModelId;
        $this->showChanges = $showChanges;

        $this->setColumnDisplay();
    }

    public function render(): Factory | View
    {
        return view('livewire.core.admin.logs.activity-log-index', [
            'models' => $this->getModels(),
            'columns' => $this->buildColumns(),
            'filters' => []
        ]);
    }

    private function setColumnDisplay(): void
    {
        if (
            (
                !is_null($this->logName) &&
                $this->logName != ActivityLogConstants::DEFAULT_LOG_NAME
            ) ||
            (
                !is_null($this->modelClass) &&
                is_null($this->modelId)
            )
        ) {
            $this->showModelId = false;
        }

        if (!is_null($this->logName) && $this->logName != ActivityLogConstants::DEFAULT_LOG_NAME) {
            $this->showChanges = false;
        }
    }

    private function getModels(): LengthAwarePaginator
    {
        return $this->activityLogService->all(
            sort: [],
            search: null,
            filter: $this->buildFilter(),
            paginate: true,
            pageName: $this->getPageName('activity')
        );
    }

    private function buildFilter(): array
    {
        $filter = [];

        if (!is_null($this->modelClass)) {
            $filter[] = FilterDto::make(
                'subject-type',
                $this->modelClass
            );
        }

        if (!is_null($this->modelId)) {
            $filter[] = FilterDto::make(
                'subject-id',
                $this->modelId
            );
        }

        if (!is_null($this->logName)) {
            $filter[] = FilterDto::make(
                'log-name',
                $this->logName
            );
        }

        if (!is_null($this->logEvent)) {
            $filter[] = FilterDto::make(
                'event',
                $this->logEvent
            );
        }

        return $filter;
    }

    private function buildColumns(): array
    {
        return array_merge(
            $this->showModelId ?
                [
                    TextColumn::make(
                        __('admin/logs.activity-logs.index.columns.subject'),
                        'subject_id',
                    )
                ] : [],
            [
                // TODO: tieto spolocne ako DescriptionColumn
                ActivityLogTranslateColumn::make(
                    __('admin/logs.activity-logs.index.columns.event'),
                    'event',
                ),
                CauserColumn::make(
                    __('admin/logs.activity-logs.index.columns.causer'),
                    'causer_id',
                ),
            ],
            $this->showChanges ?
                [
                    AttributeChangesColumn::make(
                        __('admin/logs.activity-logs.index.columns.changes'),
                        'attribute_changes'
                    )
                ] : [],
            [
                TextColumn::make(
                    __('admin/logs.activity-logs.index.columns.created-at'),
                    'createdAt'
                )
            ]
        );
    }
}
