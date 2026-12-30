<?php

namespace App\Core\Providers;

use App\Core\Services\LanguageService;
use App\Core\Support\Translation\DatabaseLoader;
use App\Core\Support\Translation\TranslationCatalog;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\FileLoader;
use ReflectionClass;
use Spatie\Translatable\Translatable;

class TranslationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $defaultLocale = config('app.locale');
        $fallbackLocale = config('app.fallback_locale');

        $this->app->singleton(LanguageService::class, fn() => new LanguageService($defaultLocale, $fallbackLocale));

        $this->app->bind(TranslationCatalog::class, fn($app) => new TranslationCatalog(
            $app['translation.loader'],
            $app[LanguageService::class],
        ));

        $this->app->extend('translation.loader', function (FileLoader $original, $app): DatabaseLoader {
            $loader = new DatabaseLoader(
                $app['files'],
                [dirname((new ReflectionClass(FileLoader::class))->getFileName()) . '/lang', $app['path.lang']],
                fn(string $locale): array => $app[LanguageService::class]->getTranslations($locale),
            );

            foreach ($original->namespaces() as $namespace => $hint) {
                $loader->addNamespace($namespace, $hint);
            }

            foreach ($original->jsonPaths() as $path) {
                $loader->addJsonPath($path);
            }

            return $loader;
        });
    }

    public function boot(): void
    {
        // Names in the database: the current language, the fallback one, then any that is filled in
        app(Translatable::class)->fallback(fallbackAny: true);

        // Workers live long, they would keep the texts from their start
        Event::listen(JobProcessing::class, fn() => app(LanguageService::class)->forgetLoaded());
    }
}
