<?php

namespace App\Core\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Auth\Models\AbstractAuthenticatable;
use App\Core\Constants\Database\DbConstants;
use App\Core\Enums\UserSettingEnum;
use Attribute;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class User extends AbstractAuthenticatable implements FilamentUser, HasAvatar, HasLocalePreference, HasMedia
{
    use InteractsWithMedia;
    use SoftDeletes;

    public const MEDIA_AVATAR = 'avatar';
    public const MEDIA_AVATAR_THUMB = 'thumb';

    protected $connection = DbConstants::CONNECTION_MAIN;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'account',
        'first_name',
        'last_name',
        'title_before',
        'title_after',
        'email',
        // 'password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'user_settings' => 'array',
        ];
    }

    protected function activityLogExcept(): array
    {
        return [
            'password',
            'remember_token',
            'user_settings',
        ];
    }

    /**
     * Settings are stored with the account, so they are the same on every device
     */
    public function getSetting(UserSettingEnum $setting, mixed $default = null): mixed
    {
        return $this->user_settings[$setting->value] ?? $default;
    }

    /**
     * Null removes the setting, the default is used again
     */
    public function saveSetting(UserSettingEnum $setting, mixed $value): void
    {
        $this->saveSettings([$setting->value => $value]);
    }

    /**
     * @param  array<string, mixed>  $values  by the value of `UserSettingEnum`
     */
    public function saveSettings(array $values): void
    {
        $settings = array_filter(
            [...$this->user_settings ?? [], ...$values],
            fn(mixed $value): bool => $value !== null
        );

        $this->user_settings = $settings ?: null;
        $this->save();
    }

    /**
     * Language of the notifications and e-mails
     */
    public function preferredLocale(): ?string
    {
        return $this->getSetting(UserSettingEnum::LANGUAGE);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::MEDIA_AVATAR)
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // Not queued, the user sees the new picture right after saving
        $this->addMediaConversion(self::MEDIA_AVATAR_THUMB)
            ->performOnCollections(self::MEDIA_AVATAR)
            ->fit(Fit::Crop, 256, 256)
            // Keeps the transparency
            ->format('webp')
            ->nonQueued();
    }

    /**
     * Null means the initials
     */
    public function getFilamentAvatarUrl(): ?string
    {
        return $this->getFirstMediaUrl(self::MEDIA_AVATAR, self::MEDIA_AVATAR_THUMB) ?: null;
    }

    /**
     * Every user may enter the panel (home and profile), the rest is guarded by `canAccess()` of each resource and page
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getDisplayNameAttribute(): string
    {
        if (isset($this->firstName) || isset($this->lastName)) {
            return trim(
                sprintf(
                    '%s %s %s %s',
                    $this->getAttribute('titleBefore'),
                    $this->getAttribute('firstName'),
                    $this->getAttribute('lastName'),
                    $this->getAttribute('titleAfter')
                )
            );
        }

        return $this->account;
    }

    public function getNameAttribute(): string
    {
        return $this->getDisplayNameAttribute();
    }
}
