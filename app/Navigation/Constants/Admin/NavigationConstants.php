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
            NavGroup::make(
                __('navigation.admin.group.' . AuthConstants::CAN_ADMIN),
                [
                    NavLink::make(__('navigation.admin.dropdown.users'), 'admin.users.index', [], 'people-fill'),
                ],
                AuthConstants::CAN_ADMIN
            ),
            NavGroup::make(
                __('navigation.admin.group.' . AuthConstants::CAN_LOGWATCH),
                [
                    NavLink::make(__('navigation.admin.dropdown.exceptions'), 'admin.logs.exception-log.index', [], 'bug'),
                    NavLink::make(__('navigation.admin.dropdown.info-logs'), 'admin.logs.info-log.index', [], 'info'),
                    NavLink::make(__('navigation.admin.dropdown.request-logs'), 'admin.logs.request-log.index', [], 'universal-access'),
                    NavLink::make(__('navigation.admin.dropdown.schedule-logs'), 'admin.logs.schedule-log.index', [], 'clock'),
                    NavLink::make(__('navigation.admin.dropdown.activity-logs'), 'admin.logs.activity-log.index', [], 'file-earmark-diff-fill'),
                ],
                AuthConstants::CAN_LOGWATCH
            ),
            NavGroup::make(
                __('navigation.admin.group.' . AuthConstants::CAN_SUPERADMIN),
                [
                    NavLink::make(__('navigation.admin.dropdown.dynamic-config'), 'admin.dynamic-config.index', [], 'gear'),
                    NavLink::make(__('navigation.admin.dropdown.env'), 'admin.env.show', [], 'file-earmark-lock'),
                ],
                AuthConstants::CAN_SUPERADMIN
            )
        ];
    }
}
