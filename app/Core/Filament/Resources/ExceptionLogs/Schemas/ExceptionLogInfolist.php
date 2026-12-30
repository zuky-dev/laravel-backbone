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
                        Tab::make(__('admin/logs.exceptions.show.location.title'))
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
                        Tab::make(__('admin/logs.exceptions.show.trace.title'))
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
                                            __('admin/logs.exceptions.show.trace.file')
                                        ),
                                        TableColumn::make(
                                            __('admin/logs.exceptions.show.trace.title')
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
                        Tab::make(__('admin/logs.exceptions.show.info.title'))
                            ->icon(Heroicon::InformationCircle)
                            ->inlineLabel()
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->divided()
                                    ->inlineLabel()
                                    ->schema([
                                        TextEntry::make('createdAt')
                                            ->label(__('admin/logs.exceptions.show.info.time'))
                                            ->dateTime(),
                                        TextEntry::make('projectGitString')
                                            ->label(__('admin/logs.exceptions.show.info.git'))
                                            ->fontFamily(FontFamily::Mono),
                                        TextEntry::make('projectEnviroment.env')
                                            ->label(__('admin/logs.exceptions.show.info.env'))
                                            ->badge(),
                                        IconEntry::make('projectEnviroment.debug')
                                            ->label(__('admin/logs.exceptions.show.info.debug'))
                                            ->boolean(),
                                    ]),
                            ]),
                        Tab::make(__('admin/logs.exceptions.show.request.title'))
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
                                            ->label(__('admin/logs.exceptions.show.request.method'))
                                            ->badge(),
                                        TextEntry::make('requestLog.uri')
                                            ->label(__('admin/logs.exceptions.show.request.uri')),
                                        Section::make()
                                            ->description(__('admin/logs.exceptions.show.request.user.title'))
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
                                                    ->label(__('admin/logs.exceptions.show.request.user.model'))
                                                    ->formatStateUsing(
                                                        fn(ExceptionLog $record): string =>
                                                        $record->auth->userClass . ':' . $record->auth->user->id
                                                    ),
                                                TextEntry::make('auth.user.name')
                                                    ->label(__('admin/logs.exceptions.show.request.user.name')),
                                                TextEntry::make('auth.user.email')
                                                    ->label(__('admin/logs.exceptions.show.request.user.email')),
                                            ]),
                                        Text::make(__('admin/logs.exceptions.show.request.user.not-logged'))
                                            ->visible(
                                                fn(ExceptionLog $record): bool =>
                                                isset($record->auth) &&
                                                    !$record->auth->isLogged
                                            ),
                                        CodeEntry::make('requestLog.payload')
                                            ->label(__('admin/logs.exceptions.show.request.payload'))
                                            ->jsonFlags(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                                            ->placeholder('—'),
                                    ]),
                            ]),
                    ])
            ]);
    }
}
