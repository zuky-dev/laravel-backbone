<?php

namespace App\Core\Filament\Resources\Roles\Pages;

use App\Core\Filament\Resources\Roles\RoleResource;
use App\Core\Models\Role;
use App\Core\Services\RoleService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    public function getTitle(): string
    {
        return __('roles.create');
    }

    protected function handleRecordCreation(array $data): Model
    {
        return app(RoleService::class)->save(new Role(), $data, auth()->user());
    }

    protected function getRedirectUrl(): string
    {
        return RoleResource::getUrl('index');
    }
}
