<?php

namespace Tests\Feature\Tenancy;

use App\Domain\Tenancy\Context\TenantContext;
use App\Domain\Tenancy\Contracts\TenantAwareJob;
use App\Domain\Tenancy\Models\Tenant;
use App\Domain\Tenancy\Queue\SetTenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Context;
use Tests\TestCase;

class TenantQueueContextTest extends TestCase
{
    use RefreshDatabase;

    public function test_queue_middleware_restores_and_clears_explicit_tenant_context(): void
    {
        $tenant = Tenant::query()->create([
            'legal_name' => 'Queue Tenant', 'trade_name' => 'Queue', 'slug' => 'queue',
        ]);
        $job = new class($tenant->id) implements TenantAwareJob
        {
            public function __construct(private readonly string $id) {}

            public function tenantId(): string
            {
                return $this->id;
            }
        };
        $context = app(TenantContext::class);

        app(SetTenantContext::class)->handle($job, function () use ($context, $tenant): void {
            $this->assertSame($tenant->id, $context->id());
            $this->assertSame($tenant->id, Context::get('tenant_id'));
        });

        $this->assertFalse($context->hasTenant());
        $this->assertNull(Context::get('tenant_id'));
    }
}
