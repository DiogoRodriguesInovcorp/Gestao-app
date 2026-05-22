<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrialIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = app()->bound('currentTenant')
            ? app('currentTenant')
            : null;

        if (! $tenant) {
            return $next($request);
        }

        if ($request->is('billing') || $request->is('billing/*')) {
            return $next($request);
        }

        if (! empty($tenant->settings['trial_expired'] ?? false)) {
            return redirect('/billing')
                ->withErrors([
                    'trial' => 'O trial terminou. Atualiza o plano para continuar.',
                ]);
        }

        return $next($request);
    }
}
