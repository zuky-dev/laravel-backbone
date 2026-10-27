<?php

namespace App\Core\Http\Middleware\Telescope;

use Str;
use Closure;
use Illuminate\Http\Request;
use Laravel\Telescope\Telescope;
use Symfony\Component\HttpFoundation\Response;

class TelescopeUserTrack
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Telescope::tag(function () use ($request) {
            $user = $request->user();

            if (!is_null($user)) {

                return [
                    'auth.isLogged:true',
                    'auth.userClass:' . $user::class,
                    'auth.user.id:' . $user->id,
                    'auth.user.name:' . $user->displayName,
                    'auth.user.email:' . $user->email,
                ];
            }

            return [
                'auth.isLogged:false'
            ];
        });

        return $next($request);
    }
}
