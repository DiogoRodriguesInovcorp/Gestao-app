<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\Plan;

class TenantController extends Controller
{
    public function index()
    {
        return Inertia::render('Tenants/Index', [
            'tenants' => Auth::user()->tenants()->get(),
            'activeTenantId' => session('tenant_id'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Tenants/Create');
    }

    public function store(Request $request)
    {
        $freePlan = Plan::where('slug', 'free')->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $slug = Str::slug($validated['name']);

        $originalSlug = $slug;
        $counter = 1;

        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $tenant = Tenant::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'owner_id' => auth()->id(),
            'plan_id' => $freePlan->id,
            'trial_ends_at' => now()->addDays($freePlan->trial_days),
        ]);

        $tenant->users()->attach(Auth::id(), [
            'role' => 'owner',
            'permissions' => json_encode([
                'manage_users',
                'manage_billing',
                'manage_settings',
                'view_dashboard',
            ]),
        ]);

        session(['tenant_id' => $tenant->id]);

        return redirect()->route('tenants.index')
            ->with('success', 'Tenant criado com sucesso.');
    }

    public function switch(Tenant $tenant)
    {
        $userHasAccess = Auth::user()
            ->tenants()
            ->where('tenants.id', $tenant->id)
            ->exists();

        abort_unless($userHasAccess, 403);

        session(['tenant_id' => $tenant->id]);

        return redirect()->back();
    }

    public function settings()
    {
        $tenant = app()->bound('currentTenant')
            ? app('currentTenant')
            : null;

        abort_if(! $tenant, 404);

        return Inertia::render('Tenants/Settings', [
            'tenant' => $tenant,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $tenant = app()->bound('currentTenant')
            ? app('currentTenant')
            : null;

        abort_if(! $tenant, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'primary_color' => 'nullable|string|max:20',
            'logo' => 'nullable|image|max:2048',
        ]);

        $settings = $tenant->settings ?? [];

        if ($request->hasFile('logo')) {
            $settings['logo'] = $request->file('logo')->store('tenants/logos', 'public');
        }

        $settings['primary_color'] = $validated['primary_color'] ?? null;

        $tenant->update([
            'name' => $validated['name'],
            'settings' => $settings,
        ]);

        return redirect()->back()->with('success', 'Definições guardadas.');
    }

    public function onboarding()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        abort_if(! $tenant, 404);

        return Inertia::render('Tenants/Onboarding', [
            'tenant' => $tenant,
            'checklist' => [
                'branding' => !empty($tenant->settings['logo'] ?? null) || !empty($tenant->settings['primary_color'] ?? null),
                'utilizadores' => $tenant->users()->count() > 1,
                'permissoes' => true,
            ],
        ]);
    }

    public function completeOnboarding()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        abort_if(! $tenant, 404);

        $settings = $tenant->settings ?? [];
        $settings['onboarding_completed'] = true;

        $tenant->update([
            'settings' => $settings,
        ]);

        return redirect('/')->with('success', 'Onboarding concluído.');
    }
}
