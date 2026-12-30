<?php

namespace App\Auth\Http\Middleware;

use App\Auth\Services\UserSwitchService;
use Closure;
use Filament\Http\Middleware\AuthenticateSession as BaseAuthenticateSession;
use Illuminate\Contracts\Auth\Factory;

/**
 * Livewire runs this again inside of its request, when the user is already switched. The password hash in the session
 * is the one of the super admin, so it is compared with them, otherwise the switch would sign them out.
 */
class AuthenticateSession extends BaseAuthenticateSession
{
    public function __construct(Factory $auth, private readonly UserSwitchService $switch)
    {
        parent::__construct($auth);
    }

    public function handle($request, Closure $next)
    {
        if (!$this->switch->isSwitched()) {
            return parent::handle($request, $next);
        }

        $this->switch->restore();

        $response = parent::handle($request, function ($request) use ($next) {
            $this->switch->apply();

            try {
                return $next($request);
            } finally {
                $this->switch->restore();
            }
        });

        $this->switch->apply();

        return $response;
    }
}
