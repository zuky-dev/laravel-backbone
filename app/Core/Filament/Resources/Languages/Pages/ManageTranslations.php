<?php

namespace App\Core\Filament\Resources\Languages\Pages;

use App\Core\Filament\Resources\Languages\LanguageResource;
use App\Core\Models\Language;
use App\Core\Services\LanguageService;
use App\Core\Support\Translation\TranslationCatalog;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageTranslations extends Page implements HasTable
{
    use InteractsWithRecord;
    use InteractsWithTable;

    protected static string $resource = LanguageResource::class;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return __('languages.translations.title', ['language' => $this->getLanguage()->name]);
    }

    public function getBreadcrumb(): string
    {
        return __('languages.translations.action');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([EmbeddedTable::make()]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn(?string $search, ?array $filters, int|string $page, int|string $recordsPerPage): LengthAwarePaginator
                => $this->getEntries($search, $filters ?? [], (int) $page, $recordsPerPage))
            ->searchable()
            ->searchPlaceholder(__('languages.translations.search'))
            ->columns([
                TextColumn::make('key')
                    ->label(__('languages.translations.key'))
                    ->fontFamily(FontFamily::Mono)
                    ->color('gray')
                    ->wrap(),
                TextColumn::make('reference')
                    ->label(__('languages.translations.original'))
                    ->state(fn(array $record): string => $record['default'] ?? $record['reference'])
                    ->limit(120)
                    ->wrap(),
                TextColumn::make('text')
                    ->label(__('languages.translations.text'))
                    ->state(fn(array $record): ?string => $record['custom'] ?? $record['default'])
                    ->placeholder(__('languages.translations.missing'))
                    ->weight(fn(array $record): ?string => $this->isChanged($record) ? 'bold' : null)
                    ->limit(120)
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('source')
                    ->label(__('languages.translations.source'))
                    ->options(__('languages.translations.sources'))
                    ->default(TranslationCatalog::SOURCE_PROJECT),
                SelectFilter::make('state')
                    ->label(__('languages.translations.state'))
                    ->options(__('languages.translations.states')),
            ])
            ->recordActions([$this->getEditAction()])
            ->recordAction('edit')
            ->paginated([25, 50, 100])
            ->defaultPaginationPageOption(25);
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->getImportAction(),
            $this->getExportAction(),
        ];
    }

    private function getEditAction(): Action
    {
        return Action::make('edit')
            ->label(__('languages.translations.edit'))
            ->hiddenLabel()
            ->icon(Heroicon::PencilSquare)
            ->modalDescription(fn(array $record): string => $record['key'])
            ->fillForm(fn(array $record): array => ['text' => $record['custom'] ?? $record['default']])
            ->schema([
                TextEntry::make('original')
                    ->label(__('languages.translations.original'))
                    ->state(fn(array $record): string => $record['default'] ?? $record['reference']),
                Textarea::make('text')
                    ->label(__('languages.translations.text'))
                    ->helperText(__('languages.translations.empty_hint'))
                    ->autosize()
                    ->autofocus()
                    ->rule(fn(array $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                        if ($error = $this->getPlaceholderError((string) $value, $record)) {
                            $fail($error);
                        }
                    }),
            ])
            ->action(fn(array $data, array $record) => $this->saveText($record, $data['text']));
    }

    private function getExportAction(): Action
    {
        return Action::make('export')
            ->label(__('languages.translations.export'))
            ->icon(Heroicon::ArrowDownTray)
            ->color('gray')
            ->action(function (): StreamedResponse {
                // Missing texts are exported empty, so that they can be filled in
                $texts = collect($this->getCatalogEntries())
                    ->filter(fn(array $entry): bool => $entry['source'] === TranslationCatalog::SOURCE_PROJECT || $entry['custom'] !== null)
                    ->map(fn(array $entry): string => $entry['custom'] ?? $entry['default'] ?? '');

                return response()->streamDownload(
                    fn() => print($texts->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
                    $this->getLanguage()->code . '.json',
                    ['Content-Type' => 'application/json']
                );
            });
    }

    private function getImportAction(): Action
    {
        return Action::make('import')
            ->label(__('languages.translations.import'))
            ->icon(Heroicon::ArrowUpTray)
            ->color('gray')
            ->schema([
                FileUpload::make('file')
                    ->label(__('languages.translations.import_file'))
                    ->helperText(__('languages.translations.import_hint'))
                    ->acceptedFileTypes(['application/json', 'text/plain'])
                    ->maxSize(2048)
                    ->storeFiles(false)
                    ->required(),
            ])
            ->action(function (array $data, Action $action): void {
                /** @var TemporaryUploadedFile $file */
                $file = $data['file'];
                $texts = json_decode($file->get(), true);

                if (!is_array($texts)) {
                    Notification::make()->title(__('languages.translations.invalid_file'))->danger()->send();
                    $action->halt();
                }

                $this->importTexts(Arr::dot($texts));
            });
    }

    /**
     * @param  array<string, mixed>  $texts
     */
    private function importTexts(array $texts): void
    {
        $entries = $this->getCatalogEntries();
        $valid = [];
        $skipped = [];

        foreach ($texts as $key => $text) {
            $key = (string) $key;

            if ($text === null || $text === '' || $text === []) {
                continue;
            }

            // New keys are created in the `lang` folder, where the code that uses them is
            $entry = $entries[$key] ?? null;

            if (!$entry || !is_string($text) || $this->getPlaceholderError($text, $entry) !== null) {
                $skipped[] = $key;
            } elseif ($text !== ($entry['custom'] ?? $entry['default'])) {
                $valid[$key] = $this->withoutDefault($text, $entry);
            }
        }

        app(LanguageService::class)->updateTranslations($this->getLanguage(), $valid);
        $this->flushCachedTableRecords();

        Notification::make()
            ->title(__('languages.translations.imported', ['count' => count($valid)]))
            ->body($skipped ? __('languages.translations.skipped', ['keys' => e(Str::limit(implode(', ', $skipped), 300))]) : null)
            ->status($skipped ? 'warning' : 'success')
            ->send();
    }

    private function saveText(array $entry, ?string $text): void
    {
        app(LanguageService::class)->updateTranslations(
            $this->getLanguage(),
            [$entry['key'] => $this->withoutDefault($text, $entry)]
        );
        $this->flushCachedTableRecords();

        Notification::make()->title(__('languages.translations.saved'))->success()->send();
    }

    private function getEntries(?string $search, array $filters, int $page, int|string $perPage): LengthAwarePaginator
    {
        $state = $filters['state']['value'] ?? null;

        $entries = collect($this->getCatalogEntries($filters['source']['value'] ?? null))
            ->when($state === 'missing', fn($entries) => $entries->filter(
                fn(array $entry): bool => $entry['custom'] === null && $entry['default'] === null
            ))
            ->when($state === 'changed', fn($entries) => $entries->filter($this->isChanged(...)))
            ->when(filled($search), fn($entries) => $entries->filter(
                fn(array $entry): bool => Str::contains(
                    Str::ascii(implode("\n", [$entry['key'], $entry['reference'], $entry['default'], $entry['custom']])),
                    Str::ascii($search),
                    ignoreCase: true
                )
            ));

        $perPage = max(1, (int) $perPage);

        return new LengthAwarePaginator(
            $entries->forPage($page, $perPage)->mapWithKeys(fn(array $entry): array => [md5($entry['key']) => $entry]),
            $entries->count(),
            $perPage,
            $page
        );
    }

    private function getCatalogEntries(?string $source = null): array
    {
        return app(TranslationCatalog::class)->entries($this->getLanguage()->code, $source ?: null);
    }

    private function isChanged(array $entry): bool
    {
        return $entry['custom'] !== null && $entry['custom'] !== $entry['default'];
    }

    /**
     * A text same as in the files is not stored, so that a later change of the file is not covered by it
     */
    private function withoutDefault(?string $text, array $entry): ?string
    {
        return $text === $entry['default'] ? null : $text;
    }

    /**
     * A missing `:attribute` would silently drop the value from the text
     */
    private function getPlaceholderError(string $text, array $entry): ?string
    {
        if ($text === '') {
            return null;
        }

        $expected = TranslationCatalog::placeholders($entry['default'] ?? $entry['reference']);

        if (TranslationCatalog::placeholders($text) === $expected) {
            return null;
        }

        // Without the colon, the validator would replace `:attribute` in the message with the name of the field
        $names = array_map(fn(string $placeholder): string => ltrim($placeholder, ':'), $expected);

        return $expected
            ? __('languages.translations.placeholders', ['values' => implode(', ', $names)])
            : __('languages.translations.no_placeholders');
    }

    private function getLanguage(): Language
    {
        /** @var Language */
        return $this->getRecord();
    }
}
