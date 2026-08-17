<?php

namespace App\Domain\Tenancy\Contracts;

interface TenantAwareJob
{
    public function tenantId(): string;
}
