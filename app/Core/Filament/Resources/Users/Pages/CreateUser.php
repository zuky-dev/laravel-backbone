<?php

namespace App\Core\Filament\Resources\Users\Pages;

use App\Core\Filament\Resources\Users\UserResource;
use App\Core\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use SensitiveParameter;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string
    {
        return __('admin/user.create.title');
    }

    protected function handleRecordCreation(#[SensitiveParameter] array $data): Model
    {
        // `password` is not fillable on the User model, the cast hashes it
        $user = new User(Arr::except($data, 'password'));
        $user->setAttribute('password', $data['password']);
        $user->save();

        return $user;
    }
}
