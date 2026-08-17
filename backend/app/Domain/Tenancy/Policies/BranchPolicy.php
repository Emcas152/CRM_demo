<?php

namespace App\Domain\Tenancy\Policies;

use App\Domain\Branch\Models\Branch;
use App\Domain\Staff\Enums\MembershipStatus;
use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Context\TenantContext;
use App\Models\User;

final readonly class BranchPolicy
{
    public function __construct(private TenantContext $context) {}

    public function view(User $user, Branch $branch): bool
    {
        if (! $this->context->hasTenant() || $branch->tenant_id !== $this->context->id()) {
            return false;
        }

        return StaffMembership::withoutGlobalScopes()
            ->where('tenant_id', $this->context->id())
            ->where('user_id', $user->getKey())
            ->where('status', MembershipStatus::Active->value)
            ->exists();
    }
}
