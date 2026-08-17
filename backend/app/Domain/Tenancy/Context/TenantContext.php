<?php

namespace App\Domain\Tenancy\Context;

use App\Domain\Tenancy\Exceptions\MissingTenantContext;
use App\Domain\Tenancy\Exceptions\TenantContextConflict;
use App\Domain\Tenancy\Models\Tenant;
use Closure;

final class TenantContext
{
    private ?Tenant $tenant = null;

    public function initialize(Tenant $tenant): void
    {
        if ($this->tenant?->isNot($tenant) === true) {
            throw new TenantContextConflict;
        }

        $this->tenant = $tenant;
    }

    public function hasTenant(): bool
    {
        return $this->tenant !== null;
    }

    public function tenant(): Tenant
    {
        return $this->tenant ?? throw new MissingTenantContext;
    }

    public function id(): string
    {
        return (string) $this->tenant()->getKey();
    }

    public function clear(): void
    {
        $this->tenant = null;
    }

    public function run(Tenant $tenant, Closure $callback): mixed
    {
        $alreadyInitialized = $this->hasTenant();
        $this->initialize($tenant);

        try {
            return $callback();
        } finally {
            if (! $alreadyInitialized) {
                $this->clear();
            }
        }
    }
}
