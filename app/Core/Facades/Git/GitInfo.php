<?php

namespace App\Core\Facades\Git;

use App\Core\Services\Git\GitInfoService;
use Illuminate\Support\Facades\Facade;

class GitInfo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GitInfoService::class;
    }
}
