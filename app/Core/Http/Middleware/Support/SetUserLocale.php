<?php

namespace App\Core\Http\Middleware\Support;

use App\Core\Services\LanguageService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetUserLocale
{
    public function __construct(private readonly LanguageService $languages) {}

    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($this->languages->getUserLocale($request->user()));

        return $next($request);
    }
}
