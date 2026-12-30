<?php

namespace App\Core\Filament\Tables\Columns\DynamicConfig;

use App\Core\Models\DynamicConfig;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\HtmlString;
use Phiki\Grammar\Grammar;
use Phiki\Phiki;
use Phiki\Theme\Theme;

class ValueColumn extends TextColumn
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->state(fn(DynamicConfig $record): ?string => $this->getValueAsString($record))
            ->formatStateUsing(fn(string $state, DynamicConfig $record): string|HtmlString => $record->type === DynamicConfig::TYPE_JSON
                ? $this->highlightJson($state)
                : $state)
            ->icon(fn(DynamicConfig $record): ?Heroicon => match (true) {
                $record->type !== DynamicConfig::TYPE_BOOLEAN, is_null($record->value) => null,
                $record->value => Heroicon::CheckCircle,
                default => Heroicon::XCircle,
            })
            ->iconColor(fn(DynamicConfig $record): string => $record->value ? 'success' : 'danger')
            ->disabledClick(fn(DynamicConfig $record): bool => $record->type === DynamicConfig::TYPE_JSON)
            ->wrap()
            ->placeholder('—');
    }

    private function getValueAsString(DynamicConfig $record): ?string
    {
        $value = $record->value;

        if (is_null($value)) {
            return null;
        }

        return match ($record->type) {
            DynamicConfig::TYPE_JSON => json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            DynamicConfig::TYPE_DATETIME => $value->format('d.m.Y H:i:s'),
            DynamicConfig::TYPE_BOOLEAN => __('filament-forms::components.select.boolean.' . ($value ? 'true' : 'false')),
            default => (string) $value,
        };
    }

    private function highlightJson(string $json): HtmlString
    {
        $code = (new Phiki)->codeToHtml($json, Grammar::Json, [
            'light' => Theme::GithubLight,
            'dark' => Theme::GithubDarkHighContrast,
        ]);

        return new HtmlString('<div class="fi-in-code max-w-xl [&_.phiki]:max-h-60 [&_.phiki]:overflow-auto">' . $code . '</div>');
    }
}
