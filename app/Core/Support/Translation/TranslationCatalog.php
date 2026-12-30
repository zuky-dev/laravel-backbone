<?php

namespace App\Core\Support\Translation;

use App\Core\Services\LanguageService;
use Illuminate\Contracts\Translation\Loader;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

/**
 * Every text that can be translated, from the files of the project, Laravel and Filament
 */
class TranslationCatalog
{
    public const SOURCE_PROJECT = 'project';
    public const SOURCE_FILAMENT = 'filament';

    /**
     * @var array<string, array<string, string>>
     */
    private array $fileLines = [];

    public function __construct(
        private readonly Loader $loader,
        private readonly LanguageService $languages,
    ) {}

    /**
     * `default` is the text from the files, `custom` the one changed in the administration and `reference` the text to translate from
     *
     * @return array<string, array{key: string, source: string, reference: string, default: ?string, custom: ?string}>
     */
    public function entries(string $locale, ?string $source = null): array
    {
        $sources = $source === null ? [self::SOURCE_PROJECT, self::SOURCE_FILAMENT] : [$source];
        $custom = $this->languages->getTranslations($locale);
        $referenceLocale = $this->languages->getReferenceLocale();
        $referenceCustom = $this->languages->getTranslations($referenceLocale);
        $entries = [];

        foreach ($sources as $currentSource) {
            $defaults = $this->fileLines($locale, $currentSource);
            $references = $this->fileLines($referenceLocale, $currentSource);
            $keys = $defaults + $references;

            foreach ($this->languages->getCodes() as $code) {
                $keys += $this->fileLines($code, $currentSource);
            }

            foreach ($keys as $key => $anyText) {
                $entries[$key] = [
                    'key' => $key,
                    'source' => $currentSource,
                    'reference' => $referenceCustom[$key] ?? $references[$key] ?? $defaults[$key] ?? $anyText,
                    'default' => $defaults[$key] ?? null,
                    'custom' => $custom[$key] ?? null,
                ];
            }
        }

        ksort($entries);

        return $entries;
    }

    public function countMissing(string $locale): int
    {
        return count(array_filter(
            $this->entries($locale, self::SOURCE_PROJECT),
            fn(array $entry): bool => $entry['custom'] === null && $entry['default'] === null
        ));
    }

    /**
     * @return string[] for example [':attribute', ':max']
     */
    public static function placeholders(string $text): array
    {
        preg_match_all('/:[a-z_]+/i', $text, $matches);
        $placeholders = array_unique(array_map('strtolower', $matches[0]));
        sort($placeholders);

        return $placeholders;
    }

    /**
     * @return array<string, string>
     */
    private function fileLines(string $locale, string $source): array
    {
        return $this->fileLines["$source:$locale"] ??= $source === self::SOURCE_FILAMENT
            ? $this->filamentFileLines($locale)
            : $this->projectFileLines($locale);
    }

    private function projectFileLines(string $locale): array
    {
        $laravelPath = dirname((new \ReflectionClass(\Illuminate\Translation\FileLoader::class))->getFileName()) . '/lang/en';
        $groups = $this->groupsIn($laravelPath);

        foreach (glob(lang_path('*'), GLOB_ONLYDIR) as $directory) {
            if (basename($directory) !== 'vendor') {
                $groups = [...$groups, ...$this->groupsIn($directory)];
            }
        }

        $lines = $this->flatten($this->loader->loadFromFiles($locale, '*', '*'));

        foreach (array_unique($groups) as $group) {
            $lines += $this->flatten($this->loader->loadFromFiles($locale, $group), $group . '.');
        }

        // The example shipped with Laravel
        unset($lines['validation.custom.attribute-name.rule-name']);

        return $lines;
    }

    private function filamentFileLines(string $locale): array
    {
        $lines = [];

        foreach ($this->loader->namespaces() as $namespace => $path) {
            if ($namespace !== 'filament' && !str_starts_with($namespace, 'filament-')) {
                continue;
            }

            foreach ($this->groupsIn("$path/en") as $group) {
                $lines += $this->flatten($this->loader->loadFromFiles($locale, $group, $namespace), "$namespace::$group.");
            }
        }

        return $lines;
    }

    /**
     * @return string[]
     */
    private function groupsIn(string $directory): array
    {
        if (!File::isDirectory($directory)) {
            return [];
        }

        return collect(File::allFiles($directory))
            ->filter(fn(\SplFileInfo $file): bool => $file->getExtension() === 'php')
            ->map(fn($file): string => str_replace(['\\', '.php'], ['/', ''], $file->getRelativePathname()))
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    private function flatten(array $lines, string $prefix = ''): array
    {
        $flat = [];

        foreach (Arr::dot($lines) as $key => $text) {
            if (is_string($text)) {
                $flat[$prefix . $key] = $text;
            }
        }

        return $flat;
    }
}
