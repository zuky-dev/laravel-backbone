<?php

namespace App\Core\Filament\Resources\RequestLogs\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Schemas\Components\Flex;
use Filament\Support\Enums\FontFamily;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use App\Core\Models\Logs\RequestLog;
use Filament\Schemas\Components\Text;

class RequestLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Flex::make([
                            TextEntry::make('method')
                                ->hiddenLabel()
                                ->badge()
                                ->size('px-3 py-1.5 text-base')
                                ->grow(false),
                            TextEntry::make('responseStatus')
                                ->hiddenLabel()
                                ->badge()
                                ->size('px-3 py-1.5 text-base')
                                ->grow(false),
                            TextEntry::make('uri')
                                ->hiddenLabel()
                                ->size(TextSize::Large)
                                ->fontFamily(FontFamily::Mono),
                        ]),
                    ]),
                Tabs::make('Tabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(__('admin/logs.access-logs.show.info.title'))
                            ->icon(Heroicon::InformationCircle)
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->divided()
                                    ->inlineLabel()
                                    ->schema([
                                        TextEntry::make('createdAt')
                                            ->label(__('admin/logs.access-logs.show.info.time'))
                                            ->dateTime(),
                                        TextEntry::make('projectGitString')
                                            ->label(__('admin/logs.access-logs.show.info.git'))
                                            ->fontFamily(FontFamily::Mono),
                                        TextEntry::make('projectEnviroment.env')
                                            ->label(__('admin/logs.access-logs.show.info.env'))
                                            ->badge(),
                                        IconEntry::make('projectEnviroment.debug')
                                            ->label(__('admin/logs.access-logs.show.info.debug'))
                                            ->boolean(),
                                    ]),
                            ]),
                        Tab::make(__('admin/logs.access-logs.show.request.title'))
                            ->icon(Heroicon::TableCells)
                            ->schema([
                                Section::make()
                                    ->contained(false)
                                    ->divided()
                                    ->inlineLabel()
                                    ->schema([
                                        TextEntry::make('ipAddress')
                                            ->label(__('admin/logs.access-logs.show.request.ip-address')),
                                        Section::make()
                                            ->description(__('admin/logs.access-logs.show.request.user.title'))
                                            ->contained(false)
                                            ->divided()
                                            ->aside()
                                            ->inlineLabel()
                                            ->visible(
                                                fn(RequestLog $record): bool =>
                                                isset($record->auth) &&
                                                    $record->auth->isLogged
                                            )
                                            ->schema([
                                                TextEntry::make('auth')
                                                    ->label(__('admin/logs.access-logs.show.request.user.model'))
                                                    ->formatStateUsing(
                                                        fn(RequestLog $record): string =>
                                                        $record->auth->userClass . ':' . $record->auth->user->id
                                                    ),
                                                TextEntry::make('auth.user.name')
                                                    ->label(__('admin/logs.access-logs.show.request.user.name')),
                                                TextEntry::make('auth.user.email')
                                                    ->label(__('admin/logs.access-logs.show.request.user.email')),
                                            ]),
                                        Text::make(__('admin/logs.access-logs.show.request.user.not-logged'))
                                            ->visible(
                                                fn(RequestLog $record): bool =>
                                                isset($record->auth) &&
                                                    !$record->auth->isLogged
                                            ),
                                        CodeEntry::make('payload')
                                            ->label(__('admin/logs.access-logs.show.request.payload'))
                                            ->jsonFlags(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                                            ->placeholder('—'),
                                    ]),
                            ]),
                    ])
            ]);
    }
}
