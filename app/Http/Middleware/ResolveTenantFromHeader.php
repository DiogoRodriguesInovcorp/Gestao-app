<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantFromHeader
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = $request->header('X-Tenant-ID');

        abort_if(! $tenantId, 400, 'Tenant não informado.');

        $tenant = Tenant::findOrFail($tenantId);

        $hasAccess = Auth::user()
            ->tenants()
            ->where('tenants.id', $tenant->id)
            ->exists();

        abort_unless($hasAccess, 403);

        session(['tenant_id' => $tenant->id]);

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
