<?php

namespace App\Domain\Identity\Http\Controllers;

use App\Domain\Platform\DTOs\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

final class RotateMobileTokenController
{
    public function __invoke(Request $request): JsonResponse
    {
        $current = $request->user()->currentAccessToken();

        if (! $current || ! $current->can('mobile')) {
            throw new AccessDeniedHttpException;
        }

        $newToken = DB::transaction(function () use ($request, $current) {
            $device = $current->only(['name', 'device_id', 'ip_address', 'user_agent']);
            $current->delete();

            return $request->user()->createMobileToken(
                $device,
                now()->addDays((int) config('sanctum.mobile_expiration_days', 30)),
            );
        });

        return ApiResponse::success([
            'token' => $newToken->plainTextToken,
            'token_type' => 'Bearer',
            'device_id' => $newToken->accessToken->public_id,
            'expires_at' => $newToken->accessToken->expires_at?->toIso8601String(),
        ]);
    }
}
