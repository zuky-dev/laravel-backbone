<?php

namespace App\Core\View\Components;

use App\Auth\Services\UserSwitchService;
use App\Core\Models\User;
use App\Core\Services\LanguageService;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Bar at the top of the website for a signed in user, it looks like the administration
 */
class UserBar extends Component
{
    public readonly Panel $panel;

    public readonly ?User $user;

    public function __construct(
        private readonly LanguageService $languages,
        private readonly UserSwitchService $switch,
    )
    {
        $this->panel = Filament::getDefaultPanel();
        $this->user = auth()->guard($this->panel->getAuthGuard())->user();
    }

    public function shouldRender(): bool
    {
        return $this->user !== null;
    }

    public function render(): View
    {
        // The panel registers its colors only for its own pages
        FilamentColor::register($this->panel->getColors());

        return view('core.frontend.user-bar', [
            'colors' => FilamentColor::getColors(),
            'avatarUrl' => Filament::getUserAvatarUrl($this->user),
            'isSwitched' => $this->switch->isSwitched(),
            'locale' => $this->languages->getUserLocale($this->user),
        ]);
    }
}
