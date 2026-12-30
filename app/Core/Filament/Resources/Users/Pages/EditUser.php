<?php

namespace App\Core\Filament\Resources\Users\Pages;

use App\Core\Filament\Resources\Users\UserResource;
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
        return __('admin/user.edit.title');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, #[SensitiveParameter] array $data): Model
    {
        // `password` is not fillable on the User model, the cast hashes it
        if (filled($data['password'] ?? null)) {
            $record->setAttribute('password', $data['password']);
        }

        return parent::handleRecordUpdate($record, Arr::except($data, 'password'));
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
