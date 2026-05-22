<?php

namespace App\Http\Middleware;

use App\Support\TenantFeatures;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFeatureAccess
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        if (! TenantFeatures::hasFeature($feature)) {

            return redirect('/billing')
                ->withErrors([
                    'feature' => 'Esta funcionalidade requer upgrade de plano.',
                ]);
        }

        return $next($request);
    }
}
