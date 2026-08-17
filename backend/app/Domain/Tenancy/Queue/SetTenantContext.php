<?php

namespace App\Domain\Tenancy\Queue;

use App\Domain\Tenancy\Context\TenantContext;
use App\Domain\Tenancy\Contracts\TenantAwareJob;
use App\Domain\Tenancy\Models\Tenant;
use Closure;
use Illuminate\Support\Facades\Context;

final readonly class SetTenantContext
{
    public function __construct(private TenantContext $context) {}

    public function handle(TenantAwareJob $job, Closure $next): mixed
    {
        $tenant = Tenant::query()->findOrFail($job->tenantId());

        return $this->context->run($tenant, function () use ($job, $next, $tenant): mixed {
            Context::add('tenant_id', $tenant->getKey());

            try {
                return $next($job);
            } finally {
                Context::forget('tenant_id');
            }
        });
    }
}
