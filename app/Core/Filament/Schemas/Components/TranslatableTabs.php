<?php

namespace App\Core\Filament\Schemas\Components;

use App\Core\Services\LanguageService;
use Closure;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Support\Str;

/**
 * One tab for every language, the default one first, for the attributes from `HasTranslations`
 *
 * The fields are named `<attribute>.<code>`, so the state is `['sk' => '…', 'en' => '…']`, exactly what the model gives and takes.
 */
class TranslatableTabs
{
    /**
     * @param  Closure(string $code): array<Component>  $fields
     * @param  string[]  $required  attributes which have to be filled in the default language
     */
    public static function make(Closure $fields, array $required = []): Tabs
    {
        $languages = app(LanguageService::class);
        $tabs = [];

        foreach ($languages->getNames() as $code => $language) {
            $components = $fields($code);

            foreach ($components as $component) {
                if (!$component instanceof Field) {
                    continue;
                }

                $component->validationAttribute(sprintf('%s (%s)', $component->getLabel(), strtoupper($code)));

                if ($code === $languages->getDefaultLocale() && in_array(Str::beforeLast($component->getName(), '.'), $required, true)) {
                    $component->required();
                }
            }

            $tabs[] = Tab::make($language)
                ->key("language-$code")
                ->schema($components);
        }

        return Tabs::make(__('resources.languages.plural'))
            ->tabs($tabs)
            ->columnSpanFull();
    }
}
