<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantContext
{
    /**
     * Ensure the authenticated user has an active tenant context.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        $tenantId = session('tenant_id') ?? ($user->tenant_id ?? null);

        if (empty($tenantId)) {
            abort(403, 'Tenant context is not configured.');
        }

        // Keep the session in sync with the authenticated user's tenant.
        if (! session()->has('tenant_id') && ! empty($user->tenant_id)) {
            session(['tenant_id' => $user->tenant_id]);
        }

        return $next($request);
    }
}
