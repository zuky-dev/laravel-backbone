<?php

namespace App\Core\Services;

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Models\Language;
use App\Core\Support\Translation\DatabaseLoader;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Support\Facades\Cache;
use Locale;
use PDOException;
use ResourceBundle;

class LanguageService
{
    private const CACHE_KEY = 'languages';

    /**
     * @var array<string, array{name: string, active_be: bool, active_fe: bool, translations: array<string, string>}>|null
     */
    private ?array $languages = null;

    /**
     * The configured locale is passed in, because `app()->setLocale()` overwrites `config('app.locale')`
     */
    public function __construct(
        private readonly string $defaultLocale,
        private readonly string $fallbackLocale,
    ) {}

    public function getDefaultLocale(): string
    {
        return $this->defaultLocale;
    }

    /**
     * Language the user has chosen, the default one if there is none or it was disabled
     */
    public function getUserLocale(?HasLocalePreference $user): string
    {
        $locale = $user?->preferredLocale();

        return $locale && isset($this->getActiveForBackend()[$locale]) ? $locale : $this->defaultLocale;
    }

    /**
     * The language the texts are translated from
     */
    public function getReferenceLocale(): string
    {
        return $this->defaultLocale;
    }

    public function getFallbackLocale(): string
    {
        return $this->fallbackLocale;
    }

    /**
     * @return string[]
     */
    public function getCodes(): array
    {
        return array_keys($this->getLanguages());
    }

    /**
     * Every language, the default one is first and is there even without the database
     *
     * @return array<string, string> names by the code
     */
    public function getNames(): array
    {
        $names = array_column($this->getLanguages(), 'name');
        $names = array_combine($this->getCodes(), $names);

        return [$this->defaultLocale => $names[$this->defaultLocale] ?? $this->getNativeName($this->defaultLocale)] + $names;
    }

    /**
     * @return array<string, string>
     */
    public function getTranslations(string $code): array
    {
        return $this->getLanguages()[$code]['translations'] ?? [];
    }

    /**
     * @return array<string, string> names by the code
     */
    public function getActiveForBackend(): array
    {
        return $this->getActive('active_be');
    }

    /**
     * @return array<string, string> names by the code
     */
    public function getActiveForFrontend(): array
    {
        return $this->getActive('active_fe');
    }

    /**
     * Names of the languages in the language itself: Slovenčina, English, Deutsch
     *
     * @return array<string, string> names by the code
     */
    public function getAvailable(): array
    {
        $names = [];

        foreach (ResourceBundle::getLocales('') as $locale) {
            $code = Locale::getPrimaryLanguage($locale);

            if (strlen($code) === 2) {
                $names[$code] ??= $this->getNativeName($code);
            }
        }

        return $names;
    }

    public function getNativeName(string $code): string
    {
        return mb_ucfirst(Locale::getDisplayLanguage($code, $code));
    }

    /**
     * Stores the texts changed in the administration, an empty one is removed and the text from the files is used again
     *
     * @param  array<string, ?string>  $texts
     */
    public function updateTranslations(Language $language, array $texts): void
    {
        $changes = null;

        $language->getConnection()->transaction(function () use ($language, $texts, &$changes): void {
            // Somebody else can be saving another key of the same JSON
            $locked = Language::query()->lockForUpdate()->findOrFail($language->getKey());
            $old = $locked->translations ?? [];
            $new = $old;

            foreach ($texts as $key => $text) {
                if (blank($text)) {
                    unset($new[$key]);
                } else {
                    $new[$key] = $text;
                }
            }

            // MySQL returns the keys of a JSON in its own order
            ksort($old);
            ksort($new);

            if ($new === $old) {
                return;
            }

            $locked->translations = $new;
            $locked->save();
            $language->setRawAttributes($locked->getAttributes(), true);

            $changed = array_filter(
                array_keys($texts),
                fn(string $key): bool => ($old[$key] ?? null) !== ($new[$key] ?? null)
            );

            $changes = [
                'attributes' => array_intersect_key($new, array_flip($changed)),
                'old' => array_intersect_key($old, array_flip($changed)),
            ];
        });

        if ($changes !== null) {
            activity(ActivityLogConstants::DEFAULT_LOG_NAME)
                ->performedOn($language)
                ->event('updated')
                ->withChanges($changes)
                ->log('updated');
        }
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->forgetLoaded();
    }

    /**
     * Drops what this process keeps in memory, long running workers call it before every job
     */
    public function forgetLoaded(): void
    {
        $this->languages = null;

        $loader = app('translation.loader');

        if ($loader instanceof DatabaseLoader) {
            $loader->forgetCustom();
        }

        app('translator')->setLoaded([]);
    }

    private function getActive(string $column): array
    {
        return array_map(
            fn(array $language): string => $language['name'],
            array_filter($this->getLanguages(), fn(array $language): bool => $language[$column])
        );
    }

    private function getLanguages(): array
    {
        if ($this->languages !== null) {
            return $this->languages;
        }

        try {
            return $this->languages = Cache::rememberForever(
                self::CACHE_KEY,
                fn(): array => Language::query()->orderBy('name')->get()->mapWithKeys(fn(Language $language): array => [
                    $language->code => [
                        'name' => $language->name,
                        'active_be' => $language->active_be,
                        'active_fe' => $language->active_fe,
                        'translations' => $language->translations ?? [],
                    ],
                ])->all()
            );
        } catch (PDOException) {
            // Without the database or before the migrations the texts from the files are enough
            return $this->languages = [];
        }
    }
}
