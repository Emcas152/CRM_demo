<?php

namespace App\Domain\Tenancy\Services;

use App\Domain\Staff\Enums\MembershipStatus;
use App\Domain\Staff\Models\StaffMembership;
use App\Domain\Tenancy\Models\Tenant;
use App\Domain\Tenancy\Models\TenantDomain;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\LockedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class TenantResolver
{
    public function resolve(Request $request): Tenant
    {
        $domainTenant = $this->fromHost($request->getHost());
        $selectedTenant = $this->fromAuthorizedSelection($request);

        if ($domainTenant && $selectedTenant && $domainTenant->isNot($selectedTenant)) {
            throw new ConflictHttpException('Tenant selection does not match the request domain.');
        }

        $tenant = $selectedTenant ?? $domainTenant
            ?? throw new NotFoundHttpException('No tenant could be resolved for this request.');

        if (! in_array($tenant->status->value, config('tenancy.allowed_statuses'), true)) {
            throw new LockedHttpException('The selected tenant is not active.');
        }

        $user = $request->user();
        if ($user instanceof User && ! $this->isActiveMember($user, $tenant)) {
            throw new AccessDeniedHttpException('You do not belong to the selected tenant.');
        }

        return $tenant;
    }

    private function fromHost(string $host): ?Tenant
    {
        $host = Str::lower(rtrim($host, '.'));
        $domain = TenantDomain::withoutGlobalScopes()
            ->where('host', $host)
            ->whereNotNull('verified_at')
            ->first();

        if ($domain) {
            return Tenant::query()->find($domain->tenant_id);
        }

        $baseDomain = Str::lower((string) config('tenancy.base_domain'));
        if ($baseDomain !== '' && Str::endsWith($host, '.'.$baseDomain)) {
            $slug = Str::before($host, '.'.$baseDomain);

            if ($slug !== '' && ! str_contains($slug, '.')) {
                return Tenant::query()->where('slug', $slug)->first();
            }
        }

        return null;
    }

    private function fromAuthorizedSelection(Request $request): ?Tenant
    {
        $selection = $request->header((string) config('tenancy.header'));
        if (! is_string($selection) || $selection === '') {
            return null;
        }

        if (! $request->user() instanceof User) {
            throw new AccessDeniedHttpException('Authentication is required to select a tenant.');
        }

        return Tenant::query()
            ->where(fn ($query) => $query->whereKey($selection)->orWhere('slug', $selection))
            ->firstOrFail();
    }

    private function isActiveMember(User $user, Tenant $tenant): bool
    {
        return StaffMembership::withoutGlobalScopes()
            ->where('tenant_id', $tenant->getKey())
            ->where('user_id', $user->getKey())
            ->where('status', MembershipStatus::Active->value)
            ->exists();
    }
}
