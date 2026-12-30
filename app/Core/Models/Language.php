<?php

namespace App\Core\Models;

use App\Core\Constants\Database\DbConstants;
use App\Core\Services\LanguageService;

/**
 * @property string $code
 * @property string $name
 * @property bool $active_be
 * @property bool $active_fe
 * @property array<string, string>|null $translations only the texts changed in the administration, by the whole key, for example `fields.email`
 */
class Language extends AbstractModel
{
    protected $connection = DbConstants::CONNECTION_MAIN;

    protected $fillable = [
        'code',
        'name',
        'active_be',
        'active_fe',
    ];

    protected static function booted(): void
    {
        $flush = fn(self $language) => $language->getConnection()
            ->afterCommit(fn() => app(LanguageService::class)->flush());

        static::saved($flush);
        static::deleted($flush);
    }

    protected function casts(): array
    {
        return [
            'active_be' => 'boolean',
            'active_fe' => 'boolean',
            'translations' => 'array',
        ];
    }

    /**
     * Only the changed texts are logged, see `LanguageService::updateTranslations()`
     */
    protected function activityLogExcept(): array
    {
        return ['translations'];
    }

    public function isDefault(): bool
    {
        return $this->code === app(LanguageService::class)->getDefaultLocale();
    }
}
