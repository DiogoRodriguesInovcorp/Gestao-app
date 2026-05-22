<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        if ($request->is('tenants') || $request->is('tenants/*')) {
            return $next($request);
        }

        $userTenants = Auth::user()->tenants();

        if (! $userTenants->exists()) {
            return redirect()->route('tenants.create');
        }

        $tenantId = session('tenant_id');

        if (! $tenantId) {
            $firstTenant = $userTenants->first();
            session(['tenant_id' => $firstTenant->id]);
        }

        $tenant = Tenant::find(session('tenant_id'));

        if (! $tenant) {
            session()->forget('tenant_id');
            return redirect()->route('tenants.index');
        }

        $hasAccess = Auth::user()
            ->tenants()
            ->where('tenants.id', $tenant->id)
            ->exists();

        if (! $hasAccess) {
            session()->forget('tenant_id');
            return redirect()->route('tenants.index');
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
