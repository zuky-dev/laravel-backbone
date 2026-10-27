<?php

namespace App\Core\Http\Middleware\Telescope;

use Str;
use Closure;
use Illuminate\Http\Request;
use Laravel\Telescope\Telescope;
use Symfony\Component\HttpFoundation\Response;

class TelescopeReferenceUuid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uuid = (string) Str::uuid();

        // Store in app container so it's accessible globally
        app()->instance('telescope.reference', $uuid);

        Telescope::tag(function () use ($uuid) {
            return [
                'reference:' . $uuid,
            ];
        });

        return $next($request);
    }
}
