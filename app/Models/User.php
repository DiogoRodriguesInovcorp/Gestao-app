<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Tenant;

#[Fillable(['name', 'email', 'password',])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ativo' => 'boolean',
        ];
    }

    public function ownedTenants()
    {
        return $this->hasMany(Tenant::class, 'owner_id');
    }

    public function tenants()
    {
        return $this->belongsToMany(Tenant::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function currentTenantRole()
    {
        $tenantId = session('tenant_id');

        if (! $tenantId) {
            return null;
        }

        return $this->tenants()
            ->where('tenants.id', $tenantId)
            ->first()
            ?->pivot
            ?->role;
    }

    public function currentTenantPermissions(): array
    {
        $tenantId = session('tenant_id');

        if (! $tenantId) {
            return [];
        }

        $tenant = $this->tenants()
            ->where('tenants.id', $tenantId)
            ->first();

        return json_decode($tenant?->pivot?->permissions ?? '[]', true);
    }
}
