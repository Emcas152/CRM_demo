<?php

namespace App\Domain\Tenancy\Models;

use App\Domain\Tenancy\Context\TenantContext;
use App\Domain\Tenancy\Exceptions\MissingTenantContext;
use App\Domain\Tenancy\Exceptions\TenantContextConflict;
use App\Domain\Tenancy\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class TenantOwnedModel extends Model
{
    use HasUlids;

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function (TenantOwnedModel $model): void {
            $context = app(TenantContext::class);

            if (! $context->hasTenant()) {
                throw new MissingTenantContext;
            }

            if ($model->tenant_id !== null && $model->tenant_id !== $context->id()) {
                throw new TenantContextConflict;
            }

            $model->tenant_id = $context->id();
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
