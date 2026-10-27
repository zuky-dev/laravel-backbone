<?php

namespace App\Core\Traits;

use Illuminate\Support\Facades\File;

trait FilesTrait
{
    private function isFile(string $path): bool
    {
        return File::exists($path) && !File::isDirectory($path);
    }

    private function isDirectory(string $path): bool
    {
        return File::exists($path) && File::isDirectory($path);
    }
}
