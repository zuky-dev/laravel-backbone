<?php

namespace App\Core\Filament\Resources\ActivityLogs\Pages;

use App\Core\Filament\Resources\ActivityLogs\ActivityLogResource;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;
}
