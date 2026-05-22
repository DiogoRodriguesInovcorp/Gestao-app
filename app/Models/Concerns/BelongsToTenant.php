<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::creating(function ($model) {

            if (
                auth()->check()
                && session('tenant_id')
                && !$model->tenant_id
            ) {
                $model->tenant_id = session('tenant_id');
            }
        });

        static::addGlobalScope('tenant', function (Builder $builder) {

            if (session('tenant_id')) {
                $builder->where(
                    $builder->getModel()->getTable() . '.tenant_id',
                    session('tenant_id')
                );
            }
        });
    }
}
