<?php

namespace App\Core\Filament\Resources\Users\Pages;

use App\Core\Filament\Resources\Users\UserResource;
use App\Core\Models\User;
use App\Core\Services\RoleService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use SensitiveParameter;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string
    {
        return __('users.create');
    }

    protected function handleRecordCreation(#[SensitiveParameter] array $data): Model
    {
        // `password` is not fillable on the User model, the cast hashes it
        $user = new User(Arr::except($data, ['password', 'roles']));
        $user->setAttribute('password', $data['password']);
        $user->save();

        app(RoleService::class)->syncUserRoles($user, $data['roles'] ?? [], auth()->user());

        return $user;
    }
}
