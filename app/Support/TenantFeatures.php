<?php

namespace App\Support;

class TenantFeatures
{
    public static function tenant()
    {
        return app()->bound('currentTenant')
            ? app('currentTenant')
            : null;
    }

    public static function hasFeature(string $feature): bool
    {
        $tenant = self::tenant();

        if (! $tenant || ! $tenant->plan) {
            return false;
        }

        return (bool) $tenant->plan->{$feature};
    }

    public static function canAddUsers(): bool
    {
        $tenant = self::tenant();

        if (! $tenant || ! $tenant->plan) {
            return false;
        }

        if ($tenant->plan->max_users === null) {
            return true;
        }

        return $tenant->users()->count() < $tenant->plan->max_users;
    }
}
