<?php

namespace App\Core\Constants\Dashboard;

use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Models\AbstractModel;

final class TableConstants
{
    public const TYPE_USE_MODEL = 'use-model';

    public static function switchUseModel(
        string|array &$variable,
        AbstractModel|AbstractAuthenticatable $model
    ): void {
        if (is_string($variable)) {
            if ($variable === self::TYPE_USE_MODEL) {
                $variable = $model;
            }
            return;
        }

        foreach ($variable as $key => $value) {
            if ($value === self::TYPE_USE_MODEL) {
                $variable[$key] = $model;
            }
        }
    }
}
