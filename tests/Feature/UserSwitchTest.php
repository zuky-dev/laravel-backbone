<?php

namespace Tests\Feature;

use App\Auth\Constants\AuthConstants;
use App\Auth\Services\UserSwitchService;
use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Enums\UserSettingEnum;
use App\Core\Models\Logs\Activity;
use App\Core\Models\User;
use Filament\Facades\Filament;
use Filament\Livewire\Topbar;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class UserSwitchTest extends TestCase
{
    private User $developer;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Every test has its own empty database in the memory, for both connections
        $this->artisan('migrate');

        $this->developer = $this->createUser('developer', AuthConstants::ROLE_SUPERADMIN);
        $this->user = $this->createUser('regular', AuthConstants::ROLE_USER);
    }

    public function test_developer_switches_in_the_user_menu(): void
    {
        $this->actingAs($this->developer);
        Filament::setCurrentPanel('admin');

        Livewire::test(Topbar::class)
            ->assertActionVisible('switchUser')
            ->assertActionDoesNotExist('stopUserSwitch')
            ->callAction('switchUser', ['user_id' => $this->developer->id])
            ->assertHasActionErrors(['user_id']);

        Livewire::test(Topbar::class)
            ->callAction('switchUser', ['user_id' => $this->user->id])
            ->assertHasNoErrors()
            ->assertRedirect(Filament::getUrl());

        $developer = $this->developer->fresh();
        $this->assertSame($this->user->id, $developer->getSetting(UserSettingEnum::SWITCHED_TO_USER_ID));
        $this->assertNotNull($developer->getSetting(UserSettingEnum::SWITCHED_SINCE));
    }

    public function test_pages_are_opened_with_the_permissions_of_the_other_user(): void
    {
        $this->signInAndSwitch();

        $this->get('/admin')->assertOk()
            ->assertSee('fi-user-switch-timer', false)
            ->assertSee(route('user-switch.stop'));
        $this->get('/admin/users')->assertForbidden();
        $this->get('/')->assertSee('regular')->assertSee(route('user-switch.stop'));

        // The session is still the one of the developer and they are not signed out
        $this->assertTrue(auth()->user()->is($this->developer));
        $this->assertAuthenticated();

        $this->post(route('user-switch.stop'))->assertRedirect();
        $this->assertNull($this->developer->fresh()->user_settings);
        $this->get('/admin/users')->assertOk()->assertDontSee('fi-user-switch-timer', false);

        $this->assertSame(
            [ActivityLogConstants::LOG_AUDIT_USER_SWITCH_START, ActivityLogConstants::LOG_AUDIT_USER_SWITCH_STOP],
            Activity::query()->where('log_name', ActivityLogConstants::LOG_AUDIT_LOG_NAME)->orderBy('id')->pluck('event')->all()
        );
    }

    public function test_activity_belongs_to_the_developer(): void
    {
        $this->signInAndSwitch();
        $switch = app(UserSwitchService::class);

        $switch->apply();
        auth()->user()->update(['first_name' => 'Jana']);
        $switch->restore();

        $activity = Activity::query()->where('event', 'updated')->latest('id')->firstOrFail();
        $this->assertSame($this->developer->id, (int) $activity->causer_id);
        $this->assertSame($this->user->id, $activity->properties['switched_to_user_id']);
    }

    public function test_switch_ends_without_the_permission_or_the_user(): void
    {
        $this->signInAndSwitch();
        $this->user->delete();
        $this->get('/admin/users')->assertOk();
        $this->assertNull($this->developer->fresh()->user_settings);

        $this->user->restore();
        $this->signInAndSwitch();
        $this->developer->syncRoles([AuthConstants::ROLE_ADMIN]);
        auth()->setUser($this->developer->fresh());
        $this->get('/admin/users')->assertOk()->assertDontSee('fi-user-switch-timer', false);
        $this->assertNull($this->developer->fresh()->user_settings);
    }

    public function test_signing_out_ends_the_switch(): void
    {
        $this->signInAndSwitch();
        $token = $this->user->fresh()->remember_token;

        $this->post(Filament::getPanel('admin')->getLogoutUrl())->assertRedirect();

        $this->assertGuest();
        $this->assertNull($this->developer->fresh()->user_settings);
        $this->assertSame($token, $this->user->fresh()->remember_token);
    }

    public function test_only_a_developer_can_switch(): void
    {
        $admin = $this->createUser('administrator', AuthConstants::ROLE_ADMIN);
        $this->actingAs($admin);
        Filament::setCurrentPanel('admin');

        Livewire::test(Topbar::class)->assertActionDoesNotExist('switchUser');

        $this->expectException(HttpException::class);
        app(UserSwitchService::class)->start($this->user);
    }

    private function signInAndSwitch(): void
    {
        auth()->login($this->developer->refresh());
        app(UserSwitchService::class)->start($this->user);
    }

    private function createUser(string $account, string $role): User
    {
        $user = new User(['account' => $account, 'email' => "$account@example.test"]);
        $user->setAttribute('password', 'password');
        $user->save();

        return $user->assignRole($role);
    }
}
