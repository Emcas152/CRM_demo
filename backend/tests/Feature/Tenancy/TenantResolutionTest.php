<?php

namespace Tests\Feature\Tenancy;

use App\Domain\Staff\Enums\MembershipStatus;
use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Context\TenantContext;
use App\Domain\Tenancy\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantResolutionTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_member_can_select_tenant_by_public_header(): void
    {
        [$tenant, $user] = $this->tenantWithMember();

        $this->actingAs($user)->withHeader('X-Tenant', $tenant->id)
            ->getJson('/api/v1/tenant/context')
            ->assertOk()
            ->assertJsonPath('data.id', $tenant->id)
            ->assertJsonPath('data.slug', $tenant->slug);

        $this->assertFalse(app(TenantContext::class)->hasTenant());
    }

    public function test_verified_custom_domain_and_subdomain_resolve_tenant(): void
    {
        [$tenant, $user] = $this->tenantWithMember('acme');
        app(TenantContext::class)->run($tenant, fn () => $tenant->domains()->create([
            'host' => 'portal.acme.example',
            'verified_at' => now(),
            'is_primary' => true,
        ]));

        $this->actingAs($user)
            ->getJson('http://portal.acme.example/api/v1/tenant/context')
            ->assertOk()
            ->assertJsonPath('data.id', $tenant->id);

        $this->actingAs($user)
            ->getJson('http://acme.crm.test/api/v1/tenant/context')
            ->assertOk()
            ->assertJsonPath('data.id', $tenant->id);
    }

    public function test_non_member_cannot_enter_tenant_even_with_valid_identifier(): void
    {
        $tenant = $this->tenant('private');
        $outsider = User::factory()->create();

        $this->actingAs($outsider)->withHeader('X-Tenant', $tenant->id)
            ->getJson('/api/v1/tenant/context')
            ->assertForbidden();
    }

    public function test_payload_tenant_id_is_never_used_to_resolve_context(): void
    {
        [$tenant, $user] = $this->tenantWithMember();

        $this->actingAs($user)->getJson('/api/v1/tenant/context?tenant_id='.$tenant->id)
            ->assertNotFound();
    }

    public function test_domain_and_authorized_selection_must_match(): void
    {
        [$first, $user] = $this->tenantWithMember('first');
        $second = $this->tenant('second');
        $this->addMember($second, $user);

        $this->actingAs($user)
            ->withHeader('X-Tenant', $second->id)
            ->getJson('http://first.crm.test/api/v1/tenant/context')
            ->assertConflict();
    }

    /** @return array{Tenant, User} */
    private function tenantWithMember(string $slug = 'demo'): array
    {
        $tenant = $this->tenant($slug);
        $user = User::factory()->create();
        $this->addMember($tenant, $user);

        return [$tenant, $user];
    }

    private function addMember(Tenant $tenant, User $user): void
    {
        app(TenantContext::class)->run($tenant, function () use ($tenant, $user): void {
            $membership = new StaffMembership(['status' => MembershipStatus::Active]);
            $membership->user()->associate($user);
            $tenant->staffMemberships()->save($membership);
        });
    }

    private function tenant(string $slug): Tenant
    {
        return Tenant::query()->create([
            'legal_name' => ucfirst($slug),
            'trade_name' => ucfirst($slug),
            'slug' => $slug,
        ]);
    }
}
