<?php

namespace App\Domain\Tenancy\Http\Controllers;

use App\Domain\Platform\DTOs\ApiResponse;
use App\Domain\Tenancy\Context\TenantContext;
use Illuminate\Http\JsonResponse;

final readonly class ShowTenantContextController
{
    public function __construct(private TenantContext $context) {}

    public function __invoke(): JsonResponse
    {
        $tenant = $this->context->tenant();

        return ApiResponse::success([
            'id' => $tenant->getKey(),
            'slug' => $tenant->slug,
            'trade_name' => $tenant->trade_name,
            'timezone' => $tenant->timezone,
            'currency' => $tenant->currency,
            'locale' => $tenant->locale,
        ]);
    }
}
