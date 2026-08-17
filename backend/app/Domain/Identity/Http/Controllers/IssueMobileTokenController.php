<?php

namespace App\Domain\Identity\Http\Controllers;

use App\Domain\Identity\Http\Requests\IssueMobileTokenRequest;
use App\Domain\Identity\Services\MobileTokenIssuer;
use App\Domain\Platform\DTOs\ApiResponse;
use Illuminate\Http\JsonResponse;

final readonly class IssueMobileTokenController
{
    public function __construct(private MobileTokenIssuer $issuer) {}

    public function __invoke(IssueMobileTokenRequest $request): JsonResponse
    {
        $newToken = $this->issuer->issue($request->validated(), $request);

        return ApiResponse::success([
            'token' => $newToken->plainTextToken,
            'token_type' => 'Bearer',
            'device' => [
                'id' => $newToken->accessToken->public_id,
                'name' => $newToken->accessToken->name,
            ],
            'expires_at' => $newToken->accessToken->expires_at?->toIso8601String(),
        ], 201);
    }
}
