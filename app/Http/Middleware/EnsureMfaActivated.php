<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMfaActivated
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (! $user->requiresMfa()) {
            return $next($request);
        }

        if (! $user->mfa_enabled) {
            if (! $request->routeIs('mfa.setup', 'mfa.confirm', 'logout')) {
                return redirect()->route('mfa.setup');
            }
            return $next($request);
        }

        if (! session('mfa_verified', false)) {
            if (! $request->routeIs('mfa.verify', 'mfa.verify.submit', 'logout')) {
                return redirect()->route('mfa.verify');
            }
        }

        return $next($request);
    }
}
