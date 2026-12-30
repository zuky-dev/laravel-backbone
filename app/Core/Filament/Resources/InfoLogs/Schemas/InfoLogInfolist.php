<?php

namespace App\Core\Filament\Resources\InfoLogs\Schemas;

use App\Core\Models\Logs\InfoLog;
use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Flex;

class InfoLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Flex::make([
                            TextEntry::make('message')
                                ->hiddenLabel()
                                ->size(TextSize::Large)
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('level')
                                ->hiddenLabel()
                                ->badge()
                                ->size('px-3 py-1.5 text-base')
                                ->grow(false)
                                ->color(
                                    fn(InfoLog $record): string => $record->colorClass
                                )
                                ->formatStateUsing(
                                    fn(string $state): string => __('admin/logs.info-logs.index.filter.severity.values.' . $state)
                                ),
                        ]),
                    ]),
                Tabs::make('Tabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(__('admin/logs.info-logs.show.info.title'))
                            ->icon(Heroicon::InformationCircle)
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->divided()
                                    ->inlineLabel()
                                    ->schema([
                                        TextEntry::make('createdAt')
                                            ->label(__('admin/logs.info-logs.show.info.time'))
                                            ->dateTime(),
                                        TextEntry::make('projectGitString')
                                            ->label(__('admin/logs.info-logs.show.info.git'))
                                            ->fontFamily(FontFamily::Mono),
                                        TextEntry::make('projectEnviroment.env')
                                            ->label(__('admin/logs.info-logs.show.info.env'))
                                            ->badge(),
                                        IconEntry::make('projectEnviroment.debug')
                                            ->label(__('admin/logs.info-logs.show.info.debug'))
                                            ->boolean(),
                                    ]),
                            ]),
                        Tab::make(__('admin/logs.info-logs.show.request.title'))
                            ->icon(Heroicon::TableCells)
                            ->visible(
                                fn(InfoLog $record): bool =>
                                isset($record->requestLog)
                            )
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->divided()
                                    ->inlineLabel()
                                    ->schema([
                                        TextEntry::make('requestLog.method')
                                            ->label(__('admin/logs.info-logs.show.request.method'))
                                            ->badge(),
                                        TextEntry::make('requestLog.uri')
                                            ->label(__('admin/logs.info-logs.show.request.uri')),
                                        Section::make()
                                            ->description(__('admin/logs.info-logs.show.request.user.title'))
                                            ->contained(false)
                                            ->divided()
                                            ->aside()
                                            ->inlineLabel()
                                            ->visible(
                                                fn(InfoLog $record): bool =>
                                                isset($record->auth) &&
                                                    $record->auth->isLogged
                                            )
                                            ->schema([
                                                TextEntry::make('auth')
                                                    ->label(__('admin/logs.info-logs.show.request.user.model'))
                                                    ->formatStateUsing(
                                                        fn(InfoLog $record): string =>
                                                        $record->auth->userClass . ':' . $record->auth->user->id
                                                    ),
                                                TextEntry::make('auth.user.name')
                                                    ->label(__('admin/logs.info-logs.show.request.user.name')),
                                                TextEntry::make('auth.user.email')
                                                    ->label(__('admin/logs.info-logs.show.request.user.email')),
                                            ]),
                                        Text::make(__('admin/logs.info-logs.show.request.user.not-logged'))
                                            ->visible(
                                                fn(InfoLog $record): bool =>
                                                isset($record->auth) &&
                                                    !$record->auth->isLogged
                                            ),
                                        CodeEntry::make('requestLog.payload')
                                            ->label(__('admin/logs.info-logs.show.request.payload'))
                                            ->jsonFlags(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                                            ->placeholder('—'),
                                    ]),
                            ]),
                    ])
            ]);
    }
}
