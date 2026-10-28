<?php

namespace App\Livewire\Developer\DynamicConfig;

use Illuminate\View\View;
use App\Livewire\Admin\Component;
use Illuminate\Contracts\View\Factory;
use App\Models\Developer\DynamicConfig;
use App\Traits\Livewire\LivewireModalTrait;
use App\Services\Developer\DynamicConfigService;
use App\Constants\Dashboard\NotificationConstants;
use App\Http\Requests\Admin\DynamicConfig\DynamicConfigRequest;

class Form extends Component
{
    use LivewireModalTrait;

    private DynamicConfigService $dynamicConfigService;

    public DynamicConfig $dynamicConfig;

    public ?string $label;
    public ?string $value;

    /**
     * Livewire abbreviation of DI __construct
     */
    public function boot(): void
    {
        $this->dynamicConfigService = resolve(DynamicConfigService::class);
    }

    /**
     * Pass variables from view
     */
    public function mount(string $configName): void
    {
        $this->dynamicConfig = $this->dynamicConfigService->findByName($configName);
        $this->label = $this->dynamicConfig?->label ?? '';
        $this->value = $this->dynamicConfig?->strigifiedValue ?? '';
    }

    public function render(): Factory | View
    {
        return view('livewire.developer.dynamic-config.form');
    }

    public function updateValue(): void
    {
        $data = $this->validateViaRequest(DynamicConfigRequest::class);

        $this->dynamicConfigService->update(
            $this->dynamicConfig,
            $data
        );

        $this->dispatch('refreshComponent')->to(Index::class);

        $this->addNotification(
            NotificationConstants::TYPE_SUCCESS,
            __('admin/developer.dynamic-config.edit.notification')
        );

        $this->close();
    }
}
