<?php

namespace App\Core\Support\Filament;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Initials of a user without a picture, drawn here. The default provider of Filament sends them to ui-avatars.com.
 */
class InitialsAvatarProvider implements AvatarProvider
{
    public function get(Model|Authenticatable $record): string
    {
        $name = $record->getAttributeValue('first_name') || $record->getAttributeValue('last_name')
            // Without the titles, "Ing. Jana Nová" is JN
            ? $record->getAttributeValue('first_name') . ' ' . $record->getAttributeValue('last_name')
            : Filament::getNameForDefaultAvatar($record);

        $initials = Str::of($name)
            ->matchAll('/(?<![\p{L}\p{N}])[\p{L}\p{N}]/u')
            ->take(2)
            ->implode('');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">'
            . '<rect width="64" height="64" fill="#09090b"/>'
            . '<text x="32" y="33" fill="#fff" font-family="ui-sans-serif, system-ui, sans-serif" font-size="26" text-anchor="middle" dominant-baseline="central">'
            . e(mb_strtoupper($initials))
            . '</text></svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
