<?php

namespace Tests\Feature\Tenancy;

use App\Domain\Staff\Enums\MembershipStatus;
use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Context\TenantContext;
use App\Domain\Tenancy\Enums\TenantStatus;
use App\Domain\Tenancy\Models\Tenant;
use App\Domain\Tenancy\Models\TenantBranding;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class TenancySchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_core_uses_ulids_and_typed_relationships(): void
    {
        $tenant = Tenant::query()->create([
            'legal_name' => 'Empresa Demo, S.A.',
            'trade_name' => 'Empresa Demo',
            'slug' => 'empresa-demo',
        ]);
        $user = User::factory()->create();

        app(TenantContext::class)->run($tenant, function () use ($tenant, $user): void {
            $tenant->domains()->create([
                'host' => 'demo.crm.test',
                'is_primary' => true,
            ]);
            $tenant->branding()->create([]);
            $branch = $tenant->branches()->create([
                'name' => 'Central',
                'code' => 'CENTRAL',
                'timezone' => 'America/Guatemala',
            ]);
            $membership = new StaffMembership([
                'status' => MembershipStatus::Active,
                'joined_at' => now(),
            ]);
            $membership->user()->associate($user);
            $membership->homeBranch()->associate($branch);
            $tenant->staffMemberships()->save($membership);

            $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/i', $tenant->id);
            $this->assertSame(TenantStatus::Trial, $tenant->status);
            $this->assertSame('demo.crm.test', $tenant->domains->sole()->host);
            $this->assertInstanceOf(TenantBranding::class, $tenant->branding);
            $this->assertTrue($branch->is_active);
            $this->assertSame($tenant->id, $membership->tenant_id);
            $this->assertSame($branch->id, $membership->homeBranch->id);
        });
    }

    public function test_branch_codes_are_unique_inside_a_tenant_only(): void
    {
        [$firstTenant, $secondTenant] = $this->twoTenants();
        $attributes = ['name' => 'Central', 'code' => 'HQ', 'timezone' => 'UTC'];

        app(TenantContext::class)->run($firstTenant, fn () => $firstTenant->branches()->create($attributes));
        app(TenantContext::class)->run($secondTenant, fn () => $secondTenant->branches()->create($attributes));

        $this->expectException(QueryException::class);
        app(TenantContext::class)->run($firstTenant, fn () => $firstTenant->branches()->create($attributes));
    }

    public function test_membership_cannot_reference_a_branch_from_another_tenant(): void
    {
        [$firstTenant, $secondTenant] = $this->twoTenants();
        $foreignBranch = app(TenantContext::class)->run(
            $secondTenant,
            fn () => $secondTenant->branches()->create([
                'name' => 'Foreign', 'code' => 'FOREIGN', 'timezone' => 'UTC',
            ]),
        );
        $user = User::factory()->create();

        $this->expectException(QueryException::class);
        DB::table('staff_memberships')->insert([
            'id' => (string) Str::ulid(),
            'tenant_id' => $firstTenant->id,
            'user_id' => $user->id,
            'home_branch_id' => $foreignBranch->id,
            'status' => MembershipStatus::Active->value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /** @return array{Tenant, Tenant} */
    private function twoTenants(): array
    {
        return [
            Tenant::query()->create([
                'legal_name' => 'First LLC', 'trade_name' => 'First', 'slug' => 'first',
            ]),
            Tenant::query()->create([
                'legal_name' => 'Second LLC', 'trade_name' => 'Second', 'slug' => 'second',
            ]),
        ];
    }
}
