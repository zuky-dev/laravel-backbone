<?php

namespace App\Core\Providers\Filament;

use App\Auth\Filament\Actions\SwitchUserAction;
use App\Auth\Http\Middleware\AuthenticateSession;
use App\Auth\Http\Middleware\SwitchUser;
use App\Auth\Services\UserSwitchService;
use App\Core\Http\Middleware\Support\SetUserLocale;
use App\Core\Http\Middleware\Telescope\TelescopeUserTrack;
use App\Core\Initializers\ModuleInitializer;
use App\Auth\Filament\Pages\Register;
use App\Core\Filament\Pages\EditProfile;
use App\Core\Livewire\LanguageSwitcher;
use App\Core\Support\Filament\InitialsAvatarProvider;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Vite;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $panel = $panel
            ->default()
            ->favicon(fn(): string => Vite::asset('resources/images/favicon.png'))
            ->brandLogo(fn(): string => Vite::asset('resources/images/logo.png'))
            ->darkModeBrandLogo(fn(): string => Vite::asset('resources/images/logo.png'))
            ->globalSearch(false)
            ->id('admin')
            ->path('admin')
            ->login()
            ->registration(config('auth.operation.register') ? Register::class : null)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->profile(EditProfile::class, isSimple: false)
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_START,
                fn(): View => view('core.filament.frontend-link')
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_PROFILE_AFTER,
                fn(): string => Blade::render('@livewire($component)', ['component' => LanguageSwitcher::class])
            )
            ->userMenuItems([
                SwitchUserAction::make(),
                Action::make('stopUserSwitch')
                    ->label(fn(): string => __('user_switch.stop'))
                    ->icon(Heroicon::ArrowUturnLeft)
                    ->color('warning')
                    ->visible(fn(UserSwitchService $switch): bool => $switch->isSwitched())
                    ->url(fn(): string => route('user-switch.stop'))
                    ->postToUrl(),
            ])
            ->renderHook(PanelsRenderHook::USER_MENU_BEFORE, fn(): ?View => $this->getUserSwitchTimer())
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                // After the check of the session, which belongs to the really signed in user
                SwitchUser::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
                TelescopeUserTrack::class,
            ])
            ->middleware([
                SetUserLocale::class,
            ], isPersistent: true)
            ->authMiddleware([
                Authenticate::class,
            ]);

        $moduleNames = ModuleInitializer::getModuleNames();

        foreach ($moduleNames as $module) {
            $filamentBase = $module . '/' . 'Filament' . '/';
            $namespaceBase = 'App\\' . $module . '\\Filament\\';

            $panel = $panel
                ->discoverResources(
                    in: app_path($filamentBase . 'Resources'),
                    for: $namespaceBase . 'Resources'
                )
                ->discoverPages(
                    in: app_path($filamentBase . 'Pages'),
                    for: $namespaceBase . 'Pages'
                )
                ->discoverWidgets(
                    in: app_path($filamentBase . 'Widgets'),
                    for: $namespaceBase . 'Widgets'
                )
                ->discoverClusters(
                    in: app_path($filamentBase . 'Clusters'),
                    for: $namespaceBase . 'Clusters'
                );
        }

        return $panel;
    }

    private function getUserSwitchTimer(): ?View
    {
        $since = app(UserSwitchService::class)->getSwitchedSince();

        if ($since === null) {
            return null;
        }

        return view('core.filament.user-switch-timer', [
            'since' => $since,
            'title' => __('user_switch.since', [
                'name' => auth()->user()->name,
                'since' => $since->timezone(config('app.timezone'))->format('d.m.Y H:i'),
            ]),
        ]);
    }
}
