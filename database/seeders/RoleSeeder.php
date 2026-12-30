<?php

namespace Database\Seeders;

use App\Auth\Constants\AuthConstants;
use App\Core\Models\Permission;
use App\Core\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminPermission = Permission::create([
            'name' => AuthConstants::CAN_SUPERADMIN,
            'title' => ['sk' => 'Vývojárske nástroje', 'en' => 'Developer tools'],
            'description' => [
                'sk' => 'Prostredie, konfigurácia, jazyky a preklady, oprávnenia, správa developerov',
                'en' => 'Environment, configuration, languages and translations, permissions, managing developers',
            ],
        ]);
        $adminPermission = Permission::create([
            'name' => AuthConstants::CAN_ADMIN,
            'title' => ['sk' => 'Správa používateľov', 'en' => 'User management'],
            'description' => ['sk' => 'Používatelia a roly', 'en' => 'Users and roles'],
        ]);
        $userPermission = Permission::create([
            'name' => AuthConstants::CAN_USER,
            'title' => ['sk' => 'Základný prístup', 'en' => 'Basic access'],
            'description' => ['sk' => 'Prihlásenie a vlastný profil', 'en' => 'Signing in and own profile'],
        ]);
        $logwatcherPermission = Permission::create([
            'name' => AuthConstants::CAN_LOGWATCH,
            'title' => ['sk' => 'Logy', 'en' => 'Logs'],
            'description' => [
                'sk' => 'Záznamy aktivity, chybové hlášky, systémové správy, prístupy a scheduler',
                'en' => 'Activity, errors, system messages, requests and scheduler',
            ],
        ]);

        $superAdminRole = Role::create([
            'name' => AuthConstants::CAN_SUPERADMIN,
            'title' => ['sk' => 'Developer', 'en' => 'Developer'],
            'description' => [
                'sk' => 'Úplný prístup vrátane vývojárskych nástrojov',
                'en' => 'Full access including the developer tools',
            ],
        ]);
        $adminRole = Role::create([
            'name' => AuthConstants::CAN_ADMIN,
            'title' => ['sk' => 'Administrátor', 'en' => 'Administrator'],
            'description' => ['sk' => 'Spravuje používateľov a roly', 'en' => 'Manages users and roles'],
        ]);
        $userRole = Role::create([
            'name' => AuthConstants::CAN_USER,
            'title' => ['sk' => 'Používateľ', 'en' => 'User'],
            'description' => [
                'sk' => 'Bežný používateľ, rolu dostane každý po registrácii',
                'en' => 'Regular user, everybody gets this role after the registration',
            ],
        ]);
        $logwatcherRole = Role::create([
            'name' => AuthConstants::CAN_LOGWATCH,
            'title' => ['sk' => 'Prezerač logov', 'en' => 'Log watcher'],
            'description' => ['sk' => 'Vidí logy a záznamy aktivity', 'en' => 'Sees the logs and the activity'],
        ]);

        $superAdminRole->syncPermissions(
            [$superAdminPermission, $adminPermission, $userPermission, $logwatcherPermission]
        );
        $adminRole->syncPermissions([$adminPermission, $userPermission, $logwatcherPermission]);
        $userRole->syncPermissions([$userPermission]);
        $logwatcherRole->syncPermissions([$logwatcherPermission]);
    }
}
