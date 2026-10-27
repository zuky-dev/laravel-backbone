<?php

namespace App\Facades\Git;

use App\Services\Git\GitInfoService;
use Illuminate\Support\Facades\Facade;

class GitInfo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GitInfoService::class;
    }
}
