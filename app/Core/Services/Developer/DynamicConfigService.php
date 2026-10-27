<?php

namespace App\Core\Services\Developer;

use Exception;
use App\Core\Services\BaseService;
use App\Core\Models\Developer\DynamicConfig;

class DynamicConfigService extends BaseService
{
    private bool $isInitialized = false;

    public function __construct(
        DynamicConfig $model
    ) {
        parent::__construct($model);

        try {
            $this->init();
        } catch (Exception $e) {
        }
    }

    private function init(): void
    {
        if (!$this->isInitialized) {
            $dynamicConfigs = $this->all()
                ->keyBy('name')
                ->transform(function (DynamicConfig $config) {
                    return $config->value;
                })
                ->toArray();

            if (!empty($dynamicConfigs)) {
                config($dynamicConfigs);
            }

            $this->isInitialized = true;
        }
    }

    public function findByName(string $name): ?DynamicConfig
    {
        return $this->model
            ->where('name', $name)
            ->first();
    }
}
