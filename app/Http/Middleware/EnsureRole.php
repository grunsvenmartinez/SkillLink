<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Only let the request through when the signed-in user holds one of the
     * allowed roles. Used as `role:tutor` or `role:student,tutor`.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->hasRole(...$roles)) {
            abort(Response::HTTP_FORBIDDEN, 'Your account role is not allowed to open this page.');
        }

        return $next($request);
    }
}
