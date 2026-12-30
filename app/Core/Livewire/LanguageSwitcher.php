<?php

namespace App\Core\Livewire;

use App\Core\Enums\UserSettingEnum;
use App\Core\Services\LanguageService;
use Illuminate\Contracts\View\View;
use Livewire\Component as BaseComponent;

class LanguageSwitcher extends BaseComponent
{
    /**
     * More languages than this are shown as a list, the pills would not fit in the menu
     */
    private const MAX_PILLS = 4;

    public function change(string $code, LanguageService $languages): void
    {
        abort_unless(isset($languages->getActiveForBackend()[$code]), 422);

        $user = auth()->user();
        abort_unless($user !== null, 403);

        $user->saveSetting(UserSettingEnum::LANGUAGE, $code);

        $this->js('window.location.reload()');
    }

    public function render(LanguageService $languages): View
    {
        return view('core.livewire.language-switcher', [
            'languages' => $languages->getActiveForBackend(),
            'current' => app()->getLocale(),
            'maxPills' => self::MAX_PILLS,
        ]);
    }
}
