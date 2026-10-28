<?php

namespace App\Navigation\Constants\Admin;

use App\Core\Http\Types\Nav\NavItem;
use App\Core\Http\Types\Nav\NavLink;
use App\Auth\Constants\AuthConstants;
use App\Core\Http\Types\Nav\NavGroup;
use App\Core\Http\Types\Nav\NavDropdown;

final class NavigationConstants
{
    /**
     * @return NavItem[]
     */
    final public static function navigation(): array
    {
        return [
            // NavGroup::make(
            //     __('navigation.admin.group.' . AuthConstants::CAN_ADMIN),
            //     [
            //         NavDropdown::make(__('navigation.admin.dropdown.users'), [
            //             NavLink::make(__('navigation.admin.crud.index'), 'admin.users.index', [], 'list'),
            //             NavLink::make(__('navigation.admin.crud.create'), 'admin.users.create', [], 'plus')
            //         ], 'people-fill', 'dashboard/users*')
            //     ],
            //     AuthConstants::CAN_ADMIN
            // ),
            // NavGroup::make(
            //     __('navigation.admin.group.' . AuthConstants::CAN_LOGWATCH),
            //     [
            //         NavLink::make(__('navigation.admin.dropdown.exceptions'), 'admin.logs.exception.index', [], 'bug'),
            //         NavLink::make(__('navigation.admin.dropdown.info-logs'), 'admin.logs.info-log.index', [], 'info'),
            //         NavLink::make(__('navigation.admin.dropdown.access-logs'), 'admin.logs.access.index', [], 'universal-access'),
            //         NavLink::make('SCHEDULE', 'admin.logs.schedule.index', [], 'clock'),
            //         NavLink::make('CACHE', 'admin.logs.cache.index', [], 'database-gear'),
            //     ],
            //     AuthConstants::CAN_LOGWATCH
            // ),
            // NavGroup::make(
            //     __('navigation.admin.group.' . AuthConstants::CAN_SUPERADMIN),
            //     [
            //         NavLink::make(__('navigation.admin.dropdown.dynamic-config'), 'admin.dynamic-config.index', [], 'gear'),
            //         NavLink::make(__('navigation.admin.dropdown.env'), 'admin.env.show', [], 'file-earmark-lock'),
            //     ],
            //     AuthConstants::CAN_SUPERADMIN
            // )
        ];
    }
}
