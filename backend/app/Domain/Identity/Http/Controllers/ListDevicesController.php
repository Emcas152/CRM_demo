<?php

namespace App\Domain\Identity\Http\Controllers;

use App\Domain\Platform\DTOs\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ListDevicesController
{
    public function __invoke(Request $request): JsonResponse
    {
        $devices = $request->user()->tokens()
            ->latest()
            ->get()
            ->map(fn ($token): array => [
                'id' => $token->public_id,
                'name' => $token->name,
                'last_used_at' => $token->last_used_at?->toIso8601String(),
                'expires_at' => $token->expires_at?->toIso8601String(),
                'ip_address' => $token->ip_address,
                'current' => $request->user()->currentAccessToken()?->is($token) ?? false,
            ]);

        return ApiResponse::success($devices);
    }
}
