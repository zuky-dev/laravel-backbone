<?php

namespace App\Core\Traits\Model;

use Carbon\Carbon;
use App\Core\Models\Developer\DynamicConfig;

trait DynamicConfigTrait
{
    protected function resolveValue(string $type, ?string $value): bool | int | float | string | object | array | null
    {
        if (is_null($value)) {
            return $value;
        }

        return match ($type) {
            DynamicConfig::TYPE_BOOLEAN => boolval($value),
            DynamicConfig::TYPE_INTEGER => intval($value),
            DynamicConfig::TYPE_FLOAT => floatval($value),
            DynamicConfig::TYPE_DATETIME => Carbon::parse($value),
            DynamicConfig::TYPE_JSON => json_decode($value),
            DynamicConfig::TYPE_ENUM,
            DynamicConfig::TYPE_STRING => $value,
            default => $value
        };
    }
}
