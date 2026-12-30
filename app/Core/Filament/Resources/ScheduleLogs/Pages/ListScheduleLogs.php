<?php

namespace App\Core\Filament\Resources\ScheduleLogs\Pages;

use App\Core\Filament\Resources\ScheduleLogs\ScheduleLogResource;
use Filament\Resources\Pages\ListRecords;

class ListScheduleLogs extends ListRecords
{
    protected static string $resource = ScheduleLogResource::class;
}
