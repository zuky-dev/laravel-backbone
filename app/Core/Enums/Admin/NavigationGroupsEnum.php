<?php

namespace App\Core\Enums\Admin;

use Filament\Support\Contracts\HasLabel;

enum NavigationGroupsEnum implements HasLabel
{
    case ADMIN;
    case DEVELOPER;
    case LOG_WATCH;

    public function getLabel(): string
    {
        return match ($this) {
            self::ADMIN => __('navigation.admin.group.admin'),
            self::DEVELOPER => __('navigation.admin.group.developer'),
            self::LOG_WATCH => __('navigation.admin.group.log-watch'),
        };
    }
}
