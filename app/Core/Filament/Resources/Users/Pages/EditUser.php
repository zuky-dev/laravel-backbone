<?php

namespace App\Core\Filament\Resources\Users\Pages;

use App\Core\Filament\Resources\Users\UserResource;
use App\Core\Services\RoleService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Facades\Filament;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use SensitiveParameter;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string
    {
        return __('users.edit');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Roles that cannot be given by the signed in user are not offered, `RoleService` keeps them
        $data['roles'] = app(RoleService::class)->getAssignableRoles(auth()->user())
            ->pluck('name')
            ->intersect($this->getRecord()->getRoleNames())
            ->values()
            ->all();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, #[SensitiveParameter] array $data): Model
    {
        // `password` is not fillable on the User model, the cast hashes it
        if (filled($data['password'] ?? null)) {
            $record->setAttribute('password', $data['password']);
        }

        // Not sent for your own account
        if (isset($data['roles'])) {
            app(RoleService::class)->syncUserRoles($record, $data['roles'], auth()->user());
        }

        return parent::handleRecordUpdate($record, Arr::except($data, ['password', 'roles']));
    }

    protected function afterSave(): void
    {
        $this->data['password'] = null;

        // Changing your own password must not sign you out
        if ($this->getRecord()->is(Filament::auth()->user())) {
            session()->put('password_hash_' . Filament::getAuthGuard(), $this->getRecord()->getAuthPassword());
        }
    }
}
