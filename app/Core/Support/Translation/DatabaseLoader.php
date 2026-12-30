<?php

namespace App\Core\Support\Translation;

use Closure;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Arr;
use Illuminate\Translation\FileLoader;

/**
 * Loads the translations from the files and puts the texts stored in the database over them
 */
class DatabaseLoader extends FileLoader
{
    /**
     * @var array<string, array<string, string>>
     */
    private array $custom = [];

    /**
     * @param  Closure(string): array<string, string>  $resolveCustom
     */
    public function __construct(Filesystem $files, array|string $path, private readonly Closure $resolveCustom)
    {
        parent::__construct($files, $path);
    }

    public function load($locale, $group, $namespace = null)
    {
        $lines = $this->loadFromFiles($locale, $group, $namespace);
        $custom = $this->custom[$locale] ??= ($this->resolveCustom)($locale);

        // Whole keys, `__()` looks here first
        if ($group === '*' && $namespace === '*') {
            return array_replace($lines, $custom);
        }

        // Groups are loaded as arrays too, for example `__('logs.severities')`
        $prefix = ($namespace && $namespace !== '*' ? $namespace . '::' : '') . $group . '.';
        $groupLines = [];

        foreach ($custom as $key => $text) {
            if (str_starts_with($key, $prefix)) {
                Arr::set($groupLines, substr($key, strlen($prefix)), $text);
            }
        }

        return array_replace_recursive($lines, $groupLines);
    }

    public function loadFromFiles(string $locale, string $group, ?string $namespace = null): array
    {
        return parent::load($locale, $group, $namespace);
    }

    public function forgetCustom(): void
    {
        $this->custom = [];
    }
}
