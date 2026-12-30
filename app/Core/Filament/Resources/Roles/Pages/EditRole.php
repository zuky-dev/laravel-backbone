<?php

namespace App\Core\Filament\Resources\Roles\Pages;

use App\Core\Filament\Resources\Roles\RoleResource;
use App\Core\Filament\Resources\Roles\Tables\RolesTable;
use App\Core\Models\Role;
use App\Core\Services\RoleService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    public function getTitle(): string
    {
        return __('roles.edit');
    }

    protected function getHeaderActions(): array
    {
        return [
            RolesTable::configureDelete(DeleteAction::make()),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Role $role */
        $role = $this->getRecord();

        return [
            ...$data,
            ...$role->getTranslations(),
            'permissions' => $role->permissions->pluck('name')->all(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Role $record */
        return app(RoleService::class)->save($record, $data, auth()->user());
    }
}
