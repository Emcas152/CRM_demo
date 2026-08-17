<?php

namespace Tests\Feature\Tenancy;

use App\Domain\Branch\Models\Branch;
use App\Domain\Staff\Enums\MembershipStatus;
use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Context\TenantContext;
use App\Domain\Tenancy\Exceptions\TenantContextConflict;
use App\Domain\Tenancy\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;
use Throwable;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_models_deny_reads_when_context_is_missing(): void
    {
        [$first, $second] = $this->twoTenantsWithBranches();

        $this->assertSame(2, DB::table('branches')->count());
        $this->assertSame(0, Branch::query()->count());

        app(TenantContext::class)->run($first, function () use ($first, $second): void {
            $this->assertSame(['FIRST'], Branch::query()->pluck('code')->all());
            $this->assertNotNull(Branch::query()->where('tenant_id', $first->id)->first());
            $this->assertNull(Branch::query()->where('tenant_id', $second->id)->first());
        });
    }

    public function test_tenant_id_is_assigned_from_context_and_cannot_be_overridden(): void
    {
        [$first, $second] = $this->twoTenants();

        $branch = app(TenantContext::class)->run($first, fn () => Branch::query()->create([
            'name' => 'Auto', 'code' => 'AUTO', 'timezone' => 'UTC',
        ]));
        $this->assertSame($first->id, $branch->tenant_id);

        $this->expectException(TenantContextConflict::class);
        app(TenantContext::class)->run($first, fn () => Branch::query()->forceCreate([
            'tenant_id' => $second->id,
            'name' => 'Invalid', 'code' => 'INVALID', 'timezone' => 'UTC',
        ]));
    }

    public function test_context_is_immutable_and_is_cleared_after_work(): void
    {
        [$first, $second] = $this->twoTenants();
        $context = app(TenantContext::class);

        try {
            $context->run($first, function () use ($context, $first, $second): void {
                $this->assertSame($first->id, $context->id());
                $context->initialize($second);
            });
            $this->fail('Changing an initialized tenant context must fail.');
        } catch (Throwable $exception) {
            $this->assertInstanceOf(TenantContextConflict::class, $exception);
        }

        $this->assertFalse($context->hasTenant());
    }

    public function test_policy_requires_active_membership_in_current_tenant(): void
    {
        [$first, $second] = $this->twoTenantsWithBranches();
        $user = User::factory()->create();
        app(TenantContext::class)->run($first, function () use ($first, $user): void {
            $membership = new StaffMembership(['status' => MembershipStatus::Active]);
            $membership->user()->associate($user);
            $first->staffMemberships()->save($membership);
        });
        $firstBranch = Branch::withoutGlobalScopes()->where('tenant_id', $first->id)->firstOrFail();
        $secondBranch = Branch::withoutGlobalScopes()->where('tenant_id', $second->id)->firstOrFail();

        app(TenantContext::class)->run($first, function () use ($user, $firstBranch, $secondBranch): void {
            $this->assertTrue(Gate::forUser($user)->allows('view', $firstBranch));
            $this->assertFalse(Gate::forUser($user)->allows('view', $secondBranch));
        });
    }

    /** @return array{Tenant, Tenant} */
    private function twoTenantsWithBranches(): array
    {
        [$first, $second] = $this->twoTenants();
        app(TenantContext::class)->run($first, fn () => Branch::query()->create([
            'name' => 'First', 'code' => 'FIRST', 'timezone' => 'UTC',
        ]));
        app(TenantContext::class)->run($second, fn () => Branch::query()->create([
            'name' => 'Second', 'code' => 'SECOND', 'timezone' => 'UTC',
        ]));

        return [$first, $second];
    }

    /** @return array{Tenant, Tenant} */
    private function twoTenants(): array
    {
        return [
            Tenant::query()->create(['legal_name' => 'First', 'trade_name' => 'First', 'slug' => 'first']),
            Tenant::query()->create(['legal_name' => 'Second', 'trade_name' => 'Second', 'slug' => 'second']),
        ];
    }
}
