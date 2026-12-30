<?php

namespace App\Core\Filament\Resources\ExceptionLogs\Schemas;

use App\Core\Models\Logs\ExceptionLog;
use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Icons\Heroicon;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Str;
use Illuminate\Support\HtmlString;
use Phiki\Grammar\Grammar;
use Phiki\Phiki;
use Phiki\Theme\Theme;
use Phiki\Transformers\Decorations\LineDecoration;

class ExceptionLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('message')
                            ->hiddenLabel()
                            ->size(TextSize::Large)
                            ->weight(FontWeight::SemiBold),

                        TextEntry::make('file')
                            ->hiddenLabel()
                            ->formatStateUsing(
                                fn(string $state, ExceptionLog $record): string =>
                                str_replace(base_path(), '', $state) . ': ' . $record->line
                            )
                            ->fontFamily(FontFamily::Mono)
                            ->color('danger'),
                    ]),
                Tabs::make('Tabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(__('logs.sections.location'))
                            ->icon(Heroicon::BarsArrowDown)
                            ->schema([
                                TextEntry::make('linePreview')
                                    ->hiddenLabel()
                                    ->state(function (ExceptionLog $record): ?HtmlString {
                                        $preview = $record->linePreview;

                                        if (blank($preview)) {
                                            return null;
                                        }

                                        $firstLine = array_key_first($preview);

                                        return new HtmlString((string) (new Phiki)
                                            ->codeToHtml(implode("\n", $preview), Grammar::Php, [
                                                'light' => Theme::GithubLight,
                                                'dark' => Theme::GithubDarkHighContrast,
                                            ])
                                            ->withGutter()
                                            ->startingLine($firstLine)
                                            ->decoration(
                                                LineDecoration::forLine($record->line - $firstLine)->class('fi-exception-line'),
                                            ));
                                    })
                                    ->extraAttributes(['class' => 'fi-in-code']),
                            ]),
                        Tab::make(__('logs.sections.trace'))
                            ->icon(Heroicon::Square3Stack3d)
                            ->schema([
                                RepeatableEntry::make('trace')
                                    ->hiddenLabel()
                                    ->state(fn(ExceptionLog $record): array => collect($record->trace)
                                        ->map(fn(array $frame, int $i): array => [
                                            'index' => "#{$i}",
                                            'file' => isset($frame['file']) ? str_replace(base_path(), '', $frame['file']) : '[internal]',
                                            'line' => $frame['line'] ?? null,
                                        ])
                                        ->all())
                                    ->table([
                                        TableColumn::make('#'),
                                        TableColumn::make(
                                            __('fields.file')
                                        ),
                                        TableColumn::make(
                                            __('fields.line')
                                        ),
                                    ])
                                    ->schema([
                                        TextEntry::make('index')
                                            ->fontFamily(FontFamily::Mono),
                                        TextEntry::make('file')
                                            ->fontFamily(FontFamily::Mono),
                                        TextEntry::make('line')
                                            ->fontFamily(FontFamily::Mono),
                                    ]),
                            ]),
                        Tab::make(__('logs.sections.info'))
                            ->icon(Heroicon::InformationCircle)
                            ->inlineLabel()
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->divided()
                                    ->inlineLabel()
                                    ->schema([
                                        TextEntry::make('createdAt')
                                            ->label(__('fields.time'))
                                            ->dateTime(),
                                        TextEntry::make('projectGitString')
                                            ->label(__('fields.git'))
                                            ->fontFamily(FontFamily::Mono),
                                        TextEntry::make('projectEnviroment.env')
                                            ->label(__('fields.environment'))
                                            ->badge(),
                                        IconEntry::make('projectEnviroment.debug')
                                            ->label(__('fields.debug'))
                                            ->boolean(),
                                    ]),
                            ]),
                        Tab::make(__('logs.sections.request'))
                            ->icon(Heroicon::TableCells)
                            ->visible(
                                fn(ExceptionLog $record): bool =>
                                isset($record->requestLog)
                            )
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->divided()
                                    ->inlineLabel()
                                    ->schema([
                                        TextEntry::make('requestLog.method')
                                            ->label(__('fields.method'))
                                            ->badge(),
                                        TextEntry::make('requestLog.uri')
                                            ->label(__('fields.uri')),
                                        Section::make()
                                            ->description(__('fields.user'))
                                            ->contained(false)
                                            ->divided()
                                            ->aside()
                                            ->inlineLabel()
                                            ->visible(
                                                fn(ExceptionLog $record): bool =>
                                                isset($record->auth) &&
                                                    $record->auth->isLogged
                                            )
                                            ->schema([
                                                TextEntry::make('auth')
                                                    ->label(__('fields.model'))
                                                    ->formatStateUsing(
                                                        fn(ExceptionLog $record): string =>
                                                        $record->auth->userClass . ':' . $record->auth->user->id
                                                    ),
                                                TextEntry::make('auth.user.name')
                                                    ->label(__('fields.full_name')),
                                                TextEntry::make('auth.user.email')
                                                    ->label(__('fields.email')),
                                            ]),
                                        Text::make(__('logs.not_logged_in'))
                                            ->visible(
                                                fn(ExceptionLog $record): bool =>
                                                isset($record->auth) &&
                                                    !$record->auth->isLogged
                                            ),
                                        CodeEntry::make('requestLog.payload')
                                            ->label(__('fields.payload'))
                                            ->jsonFlags(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                                            ->placeholder('—'),
                                    ]),
                            ]),
                    ])
            ]);
    }
}
