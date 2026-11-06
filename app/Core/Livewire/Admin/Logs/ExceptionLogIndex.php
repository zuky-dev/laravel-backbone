<?php

namespace App\Core\Livewire\Admin\Logs;

use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use App\Core\Traits\Livewire\WithDatatable;
use Illuminate\Contracts\View\Factory;
use App\Core\Http\Types\Datatable\Column\TextColumn;
use App\Core\Services\Logs\ExceptionService;
use App\Core\Http\Types\Datatable\Column\ButtonGroupColumn;
use App\Core\Http\Types\Datatable\Filter\DateBetweenFilter;
use App\Core\Http\Types\Datatable\Column\Partials\ActionButton;

class ExceptionLogIndex extends Component
{
    use WithDatatable;

    private ExceptionService $exceptionService;

    public function __construct()
    {
        $this->initDatatables();
    }

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(
        ExceptionService $exceptionService
    ): void {
        $this->exceptionService = $exceptionService;
    }

    /**
     * Pass variables from view
     */
    public function mount(): void {}

    public function render(): Factory | View
    {
        $models = $this->getDatatableData(
            $this->exceptionService,
        );

        return view('livewire.core.admin.logs.exception-log-index', [
            'models' => $models,
            'columns' => [
                TextColumn::make(
                    __('admin/logs.exceptions.index.columns.uuid'),
                    'reference'
                ),
                TextColumn::make(
                    __('admin/logs.exceptions.index.columns.message'),
                    'message',
                    150
                ),
                TextColumn::make(
                    __('admin/logs.exceptions.index.columns.commit'),
                    'projectGitString'
                ),
                TextColumn::make(
                    __('admin/logs.exceptions.index.columns.thrown-at'),
                    'createdAt'
                )->sortable('thrown-at'),
                ButtonGroupColumn::make(
                    __('datatable/columns.actions.title'),
                    [
                        ActionButton::make(
                            icon: 'eye',
                            methodName: 'openExceptionModal',
                            modelIdentifier: 'uuid'
                        )
                    ]
                )
            ],
            'filters' => [
                DateBetweenFilter::make(
                    __('admin/logs.exceptions.index.filter.thrown-between'),
                    'thrown-at',
                    $this->getFilterDto('thrown-at')
                )
            ]
        ]);
    }

    public function openExceptionModal(int|string $uuid): void
    {
        $this->openModal(ExceptionLogShow::class, [
            'uuid' => $uuid
        ]);
    }
}
