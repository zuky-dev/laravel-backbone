<?php

namespace App\Core\Http\Middleware\Support;

use App\Core\Support\ExecutionContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExecutionContextMiddleware
{
    public function __construct(
        private ExecutionContext $context
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $action = $request->route()?->getActionName();

        if ($action && $action !== 'Closure') {
            $this->context->set(
                'controller',
                $action
            );
        }

        return $next($request);
    }
}
