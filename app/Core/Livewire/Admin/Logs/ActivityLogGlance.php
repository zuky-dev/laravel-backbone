<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Dto\FilterDto;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\AttributeChangesColumn;
use App\Core\Http\Types\Datatable\Column\Logs\ActivityLog\DescriptionColumn;
use App\Core\Services\Logs\ActivityLogService;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\On;

class ActivityLogGlance extends Component
{
    use WithDatatable;

    private ActivityLogService $activityLogService;

    public ?string $modelClass = null;
    public ?string $modelId = null;
    public ?string $logName = null;
    public ?string $logEvent = null;
    public bool $showModelId = true;
    public bool $showChanges = true;

    public function __construct()
    {
        $this->initDatatables(
            'activity'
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
        return view('livewire.core.admin.logs.activity-log-glance', [
            'models' => $this->getModels(),
            'columns' => $this->buildColumns(),
            'filters' => []
        ]);
    }

    #[On('activity-log-updated')]
    public function refreshActivities(): void
    {
        // Trigger re-render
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
            pageName: $this->getPageName('activity'),
            pageSize: 5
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
                DescriptionColumn::make(
                    __('admin/logs.activity-logs.index.columns.description'),
                    'event',
                )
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
