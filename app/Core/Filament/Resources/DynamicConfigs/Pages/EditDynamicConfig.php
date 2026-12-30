<?php

namespace App\Core\Filament\Resources\DynamicConfigs\Pages;

use App\Core\Filament\Resources\DynamicConfigs\DynamicConfigResource;
use Filament\Resources\Pages\EditRecord;

class EditDynamicConfig extends EditRecord
{
    protected static string $resource = DynamicConfigResource::class;
}
