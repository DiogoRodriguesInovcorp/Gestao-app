<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;

class CheckTenantTrials extends Command
{
    protected $signature = 'tenants:check-trials';

    protected $description = 'Verifica trials de tenants e marca avisos/expirações';

    public function handle(): int
    {
        $tenants = Tenant::with('plan')
            ->whereNotNull('trial_ends_at')
            ->get();

        foreach ($tenants as $tenant) {
            $settings = $tenant->settings ?? [];

            if (now()->greaterThan($tenant->trial_ends_at)) {
                $settings['trial_expired'] = true;
            }

            if (
                now()->diffInDays($tenant->trial_ends_at, false) <= 3
                && now()->lessThan($tenant->trial_ends_at)
            ) {
                $settings['trial_ending_soon'] = true;
            }

            $tenant->update([
                'settings' => $settings,
            ]);
        }

        $this->info('Trials verificados com sucesso.');

        return self::SUCCESS;
    }
}
