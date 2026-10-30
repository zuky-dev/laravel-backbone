<?php

namespace App\Core\Livewire\Admin\Logs;

use App\Core\Http\Types\Datatable\Column\ButtonGroupColumn;
use App\Core\Http\Types\Datatable\Column\Partials\ActionButton;
use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Http\Types\Datatable\Filter\DateBetweenFilter;
use App\Core\Services\Logs\RequestLogService;

class RequestLogIndex extends Component
{
    use WithDatatable;

    private RequestLogService $requestLogService;

    public function __construct()
    {
        $this->initDatatables();
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        RequestLogService $requestLogService
    ): void {
        $this->requestLogService = $requestLogService;
    }

    /**
     * Pass variables from view
     */
    public function mount(): void {}

    public function render(): Factory | View
    {
        $models = $this->getDatatableData(
            $this->requestLogService,
        );

        return view('livewire.core.admin.logs.request-log-index', [
            'models' => $models,
            'columns' => [
                TextColumn::make(
                    __('admin/logs.access-logs.index.columns.uuid'),
                    'reference'
                ),
                TextColumn::make(
                    __('admin/logs.access-logs.index.columns.ip-address'),
                    'ipAddress'
                ),
                TextColumn::make(
                    __('admin/logs.access-logs.index.columns.response-status'),
                    'responseStatus'
                ),
                TextColumn::make(
                    __('admin/logs.access-logs.index.columns.method'),
                    'method'
                ),
                TextColumn::make(
                    __('admin/logs.access-logs.index.columns.uri'),
                    'uri'
                ),
                TextColumn::make(
                    __('admin/logs.access-logs.index.columns.user'),
                    'authString'
                ),
                TextColumn::make(
                    __('admin/logs.access-logs.index.columns.created-at'),
                    'createdAt'
                )->sortable('created-at'),
                ButtonGroupColumn::make(
                    __('datatable/columns.actions.title'),
                    [
                        ActionButton::make(
                            icon: 'eye',
                            methodName: 'openRequestLogModal',
                            modelIdentifier: 'uuid'
                        )
                    ]
                )
            ],
            'filters' => [
                DateBetweenFilter::make(
                    __('admin/logs.access-logs.index.filter.created-between'),
                    'thrown-at',
                    $this->getFilterDto('created-at')
                )
            ]
        ]);
    }

    public function openRequestLogModal(int|string $uuid): void
    {
        $this->openModal(RequestLogShow::class, [
            'uuid' => $uuid
        ]);
    }
}
