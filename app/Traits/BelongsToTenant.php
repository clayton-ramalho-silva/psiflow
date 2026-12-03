<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToTenant
{
    /**
     * Boot the trait: apply a global tenant scope and auto-assign tenant_id on create.
     */
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $tenantId = null;

            if (session()->has('tenant_id')) {
                $tenantId = session('tenant_id');
            } elseif (auth()->check() && auth()->user() !== null) {
                $tenantId = auth()->user()->tenant_id ?? null;
            }

            if ($tenantId !== null) {
                $builder->where(
                    $builder->getModel()->getTable() . '.tenant_id',
                    $tenantId
                );
            }
        });

        static::creating(function (Model $model) {
            if (empty($model->tenant_id)) {
                if (auth()->check() && auth()->user() !== null) {
                    $model->tenant_id = auth()->user()->tenant_id;
                } elseif (session()->has('tenant_id')) {
                    $model->tenant_id = session('tenant_id');
                }
            }
        });
    }
}
