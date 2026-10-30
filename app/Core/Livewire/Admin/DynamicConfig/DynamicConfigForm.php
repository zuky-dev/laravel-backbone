<?php

namespace App\Core\Livewire\Admin\DynamicConfig;

use Illuminate\View\View;
use App\Core\Livewire\Admin\Component;
use Illuminate\Contracts\View\Factory;
use App\Core\Models\DynamicConfig;
use App\Core\Traits\Livewire\LivewireModalTrait;
use App\Core\Services\DynamicConfigService;
use App\Core\Constants\Dashboard\NotificationConstants;
use App\Core\Http\Requests\Admin\DynamicConfig\DynamicConfigRequest;

class DynamicConfigForm extends Component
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
        return view('livewire.core.admin.dynamic-config.dynamic-config-form');
    }

    public function updateValue(): void
    {
        $data = $this->validateViaRequest(DynamicConfigRequest::class);

        $this->dynamicConfigService->update(
            $this->dynamicConfig,
            $data
        );

        $this->dispatch('refreshComponent')->to(DynamicConfigIndex::class);

        $this->addNotification(
            NotificationConstants::TYPE_SUCCESS,
            __('admin/developer.dynamic-config.edit.notification')
        );

        $this->close();
    }
}
