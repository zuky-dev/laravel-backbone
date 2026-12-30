<?php

namespace App\Auth\Http\Middleware;

use App\Auth\Services\UserSwitchService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles the request as the user the super admin is switched to
 *
 * The super admin is back before the session is saved, so the session and the password hash in it stay theirs.
 */
class SwitchUser
{
    public function __construct(private readonly UserSwitchService $switch) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Signing out belongs to the super admin and ends the switch too
        if ($request->routeIs('filament.*.auth.logout')) {
            $this->switch->apply();
            $this->switch->stop();

            return $next($request);
        }

        $this->switch->apply();

        try {
            return $next($request);
        } finally {
            $this->switch->restore();
        }
    }
}
