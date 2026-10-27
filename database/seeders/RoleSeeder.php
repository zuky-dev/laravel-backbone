<?php

namespace Database\Seeders;

use App\Core\Constants\AuthConstants;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminPermission = Permission::create(['name' => AuthConstants::CAN_SUPERADMIN]);
        $adminPermission = Permission::create(['name' => AuthConstants::CAN_ADMIN]);
        $userPermission = Permission::create(['name' => AuthConstants::CAN_USER]);
        $logwatcherPermission = Permission::create(['name' => AuthConstants::CAN_LOGWATCH]);

        $superAdminRole = Role::create(['name' => AuthConstants::CAN_SUPERADMIN]);
        $adminRole = Role::create(['name' => AuthConstants::CAN_ADMIN]);
        $userRole = Role::create(['name' => AuthConstants::CAN_USER]);
        $logwatcherRole = Role::create(['name' => AuthConstants::CAN_LOGWATCH]);

        $superAdminRole->syncPermissions(
            [$superAdminPermission, $adminPermission, $userPermission, $logwatcherPermission]
        );
        $adminRole->syncPermissions([$adminPermission, $userPermission, $logwatcherPermission]);
        $userRole->syncPermissions([$userPermission]);
        $logwatcherRole->syncPermissions([$logwatcherPermission]);
    }
}
