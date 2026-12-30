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
            self::ADMIN => __('navigation.groups.admin'),
            self::DEVELOPER => __('navigation.groups.developer'),
            self::LOG_WATCH => __('navigation.groups.log_watch'),
        };
    }
}
