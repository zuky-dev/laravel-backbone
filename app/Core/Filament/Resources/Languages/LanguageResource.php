<?php

namespace App\Core\Filament\Resources\Languages;

use App\Auth\Constants\AuthConstants;
use App\Core\Enums\Admin\NavigationGroupsEnum;
use App\Core\Filament\Resources\Languages\Pages\ListLanguages;
use App\Core\Filament\Resources\Languages\Pages\ManageTranslations;
use App\Core\Filament\Resources\Languages\Schemas\LanguageForm;
use App\Core\Filament\Resources\Languages\Tables\LanguagesTable;
use App\Core\Models\Language;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LanguageResource extends Resource
{
    protected static ?string $model = Language::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Language;

    protected static string | UnitEnum | null $navigationGroup = NavigationGroupsEnum::DEVELOPER;

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(AuthConstants::CAN_SUPERADMIN) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return LanguageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LanguagesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLanguages::route('/'),
            'translations' => ManageTranslations::route('/{record}/translations'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('resources.languages.plural');
    }

    public static function getModelLabel(): string
    {
        return __('resources.languages.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.languages.plural');
    }
}
