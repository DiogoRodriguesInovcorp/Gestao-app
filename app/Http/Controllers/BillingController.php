<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\PlanChangeLog;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
        $tenant->load('plan', 'users', 'pendingPlan');

        abort_if(! $tenant, 404);

        return Inertia::render('Billing/Index', [
            'tenant' => $tenant->load('plan', 'users'),
            'plans' => Plan::orderBy('price')->get(),
            'usage' => [
                'users' => $tenant->users()->count(),
                'max_users' => $tenant->plan?->max_users,

                'premium_reports' => (bool) $tenant->plan?->premium_reports,
                'api_access' => (bool) $tenant->plan?->api_access,

                'trial_ends_at' => $tenant->trial_ends_at,
                'trial_expired' => $tenant->settings['trial_expired'] ?? false,
                'trial_ending_soon' => $tenant->settings['trial_ending_soon'] ?? false,
            ],
            'logs' => PlanChangeLog::with(['oldPlan', 'newPlan', 'user'])
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->get(),

        ]);
    }

    public function changePlan(Request $request)
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        abort_if(! $tenant, 404);

        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $oldPlan = $tenant->plan;
        $newPlan = Plan::findOrFail($validated['plan_id']);

        $changeType = 'change';

        if (! $oldPlan) {
            $changeType = 'activation';
        } elseif ($newPlan->price > $oldPlan->price) {
            $changeType = 'upgrade';
        } elseif ($newPlan->price < $oldPlan->price) {
            $changeType = 'downgrade';
        }

        if ($changeType === 'downgrade') {
            $tenant->update([
                'pending_plan_id' => $newPlan->id,
                'billing_cycle_ends_at' => $tenant->billing_cycle_ends_at ?? now()->addMonth(),
            ]);
        } else {
            $settings = $tenant->settings ?? [];

            unset($settings['trial_expired']);
            unset($settings['trial_ending_soon']);

            $tenant->update([
                'plan_id' => $newPlan->id,
                'pending_plan_id' => null,
                'cancel_at' => null,
                'settings' => $settings,
            ]);
        }

        PlanChangeLog::create([
            'tenant_id' => $tenant->id,
            'user_id' => Auth::id(),
            'old_plan_id' => $oldPlan?->id,
            'new_plan_id' => $newPlan->id,
            'change_type' => $changeType,
            'notes' => $changeType === 'downgrade'
                ? 'Downgrade agendado para o fim do ciclo.'
                : 'Plano alterado imediatamente.',
        ]);

        return redirect()->route('billing.index')
            ->with('success', 'Plano atualizado com sucesso.');
    }

    public function cancel()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        abort_if(! $tenant, 404);

        $tenant->update([
            'cancel_at' => $tenant->billing_cycle_ends_at ?? now()->addMonth(),
        ]);

        return redirect()->back()
            ->with('success', 'Subscrição cancelada no fim do ciclo.');
    }

    public function resume()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        abort_if(! $tenant, 404);

        $tenant->update([
            'cancel_at' => null,
        ]);

        return redirect()->back()
            ->with('success', 'Cancelamento removido.');
    }
}
