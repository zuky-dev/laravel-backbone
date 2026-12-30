<?php

namespace Tests\Feature;

use App\Auth\Constants\AuthConstants;
use App\Core\Filament\Resources\Permissions\PermissionResource;
use App\Core\Filament\Resources\Permissions\Pages\ListPermissions;
use App\Core\Filament\Resources\Roles\Pages\CreateRole;
use App\Core\Filament\Resources\Roles\Pages\EditRole;
use App\Core\Filament\Resources\Roles\Pages\ListRoles;
use App\Core\Filament\Resources\Users\Pages\EditUser;
use App\Core\Models\Permission;
use App\Core\Models\Role;
use App\Core\Models\User;
use App\Core\Services\RoleService;
use Livewire\Livewire;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Every test has its own empty database in the memory, for both connections
        $this->artisan('migrate');
    }

    public function test_basic_roles_have_translated_names_and_cannot_be_deleted(): void
    {
        $this->actingAs($this->createUser(AuthConstants::ROLE_SUPERADMIN));

        foreach (AuthConstants::BASIC_ROLES as $name) {
            $role = $this->getRole($name);

            $this->assertSame(['en', 'sk'], collect($role->getTranslations('title'))->keys()->sort()->values()->all());
            $this->assertFalse($role->delete());
            $this->assertModelExists($role);
            $this->assertTrue($role->fresh()->hasPermissionTo($name));
            $this->assertSame($name === AuthConstants::ROLE_SUPERADMIN ? 2 : 0, $role->users()->count());

            Livewire::test(EditRole::class, ['record' => $role->id])->assertActionHidden('delete');
        }
    }

    public function test_name_follows_the_language_and_falls_back(): void
    {
        $role = $this->getRole(AuthConstants::ROLE_USER);

        app()->setLocale('sk');
        $this->assertSame('Používateľ', $role->label);

        app()->setLocale('de');
        $this->assertSame('User', $role->label);

        $role->replaceTranslations('title', ['sk' => 'Len slovensky']);
        $this->assertSame('Len slovensky', $role->label);

        $role->replaceTranslations('title', []);
        $this->assertSame('user', $role->label);
    }

    public function test_role_is_created_and_deleted(): void
    {
        $this->actingAs($this->createUser(AuthConstants::ROLE_SUPERADMIN));

        Livewire::test(CreateRole::class)
            ->set('data.title.sk', 'Editor článkov')
            ->assertSet('data.name', 'editor-clankov')
            ->set('data.title.en', 'Article editor')
            ->set('data.description.sk', 'Píše články')
            ->set('data.permissions', [AuthConstants::CAN_USER])
            ->call('create')
            ->assertHasNoErrors();

        $role = $this->getRole('editor-clankov');
        $this->assertSame('Article editor', $role->getTranslation('title', 'en'));
        $this->assertSame(['sk' => 'Píše články'], $role->getTranslations('description'));
        $this->assertSame([AuthConstants::CAN_USER], $role->permissions->pluck('name')->all());

        $user = $this->createUser('editor-clankov');

        Livewire::test(ListRoles::class)->callTableAction('delete', $role);

        $this->assertModelMissing($role);
        $this->assertEmpty($user->fresh()->getRoleNames());
    }

    public function test_basic_role_keeps_its_code_and_main_permission(): void
    {
        $this->actingAs($this->createUser(AuthConstants::ROLE_SUPERADMIN));
        $role = $this->getRole(AuthConstants::ROLE_ADMIN);

        Livewire::test(EditRole::class, ['record' => $role->id])
            ->set('data.name', 'hacked')
            ->set('data.title.en', 'Boss')
            ->set('data.description.en', '')
            ->set('data.permissions', [])
            ->call('save')
            ->assertHasNoErrors();

        $role = $role->fresh();
        $this->assertSame(AuthConstants::ROLE_ADMIN, $role->name);
        $this->assertSame('Boss', $role->getTranslation('title', 'en'));
        $this->assertSame(['sk'], array_keys($role->getTranslations('description')));
        $this->assertSame([AuthConstants::CAN_ADMIN], $role->permissions->pluck('name')->all());
    }

    public function test_admin_cannot_give_more_than_they_have(): void
    {
        $superAdmin = $this->createUser(AuthConstants::ROLE_SUPERADMIN);
        $user = $this->createUser(AuthConstants::ROLE_USER);
        $admin = $this->createUser(AuthConstants::ROLE_ADMIN);
        $this->actingAs($admin);

        Livewire::test(EditRole::class, ['record' => $this->getRole(AuthConstants::ROLE_SUPERADMIN)->id])->assertForbidden();
        Livewire::test(EditUser::class, ['record' => $superAdmin->id])->assertForbidden();

        Livewire::test(CreateRole::class)
            ->set('data.title.sk', 'Podvod')
            ->set('data.permissions', [AuthConstants::CAN_SUPERADMIN, AuthConstants::CAN_USER])
            ->call('create');
        $this->assertFalse($this->getRole('podvod')->hasPermissionTo(AuthConstants::CAN_SUPERADMIN));

        Livewire::test(EditUser::class, ['record' => $user->id])
            ->set('data.roles', [AuthConstants::ROLE_SUPERADMIN])
            ->call('save');
        app(RoleService::class)->syncUserRoles($user, [AuthConstants::ROLE_SUPERADMIN, AuthConstants::ROLE_USER], $admin);
        $this->assertSame([AuthConstants::ROLE_USER], $user->fresh()->getRoleNames()->all());
    }

    public function test_user_without_permission_cannot_open_the_roles(): void
    {
        $this->actingAs($this->createUser(AuthConstants::ROLE_USER));

        Livewire::test(ListRoles::class)->assertForbidden();
    }

    public function test_developer_lists_the_permissions_and_changes_the_title(): void
    {
        $this->actingAs($this->createUser(AuthConstants::ROLE_SUPERADMIN));
        app()->setLocale('sk');
        $permission = Permission::query()->where('name', AuthConstants::CAN_LOGWATCH)->firstOrFail();

        Livewire::test(ListPermissions::class)
            ->assertCanSeeTableRecords(Permission::all())
            ->mountTableAction('edit', $permission)
            ->assertSet('mountedActions.0.data.title', ['sk' => 'Logy', 'en' => 'Logs'])
            ->set('mountedActions.0.data.title.sk', '')
            ->callMountedTableAction()
            ->assertHasErrors()
            ->set('mountedActions.0.data.title.sk', 'Prezeranie logov')
            ->set('mountedActions.0.data.description.sk', 'Všetky záznamy')
            ->callMountedTableAction()
            ->assertHasNoErrors();

        $permission = $permission->fresh();
        $this->assertSame('Prezeranie logov', $permission->label);
        $this->assertSame('Logs', $permission->getTranslation('title', 'en'));
        $this->assertSame(AuthConstants::CAN_LOGWATCH, $permission->name);
        $this->assertFalse(PermissionResource::canCreate());

        Livewire::test(EditRole::class, ['record' => $this->getRole(AuthConstants::ROLE_USER)->id])->assertSee('Prezeranie logov')->assertSee('Všetky záznamy');
    }

    public function test_only_a_developer_can_open_the_permissions(): void
    {
        $this->actingAs($this->createUser(AuthConstants::ROLE_ADMIN));

        Livewire::test(ListPermissions::class)->assertForbidden();
    }

    private function getRole(string $name): Role
    {
        return Role::query()->where('name', $name)->firstOrFail();
    }

    private function createUser(string $role): User
    {
        $user = new User(['account' => "test-$role", 'email' => "$role@example.test"]);
        $user->setAttribute('password', 'password');
        $user->save();

        return $user->assignRole($role);
    }
}
