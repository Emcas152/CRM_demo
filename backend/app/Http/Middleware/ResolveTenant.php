<?php

namespace App\Http\Middleware;

use App\Domain\Tenancy\Context\TenantContext;
use App\Domain\Tenancy\Services\TenantResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Symfony\Component\HttpFoundation\Response;

final readonly class ResolveTenant
{
    public function __construct(
        private TenantResolver $resolver,
        private TenantContext $context,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolver->resolve($request);
        $this->context->initialize($tenant);
        Context::add('tenant_id', $tenant->getKey());

        try {
            return $next($request);
        } finally {
            Context::forget('tenant_id');
            $this->context->clear();
        }
    }
}
