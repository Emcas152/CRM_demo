<?php

namespace App\Domain\Platform\DTOs;

use Illuminate\Http\JsonResponse;

final readonly class ApiResponse
{
    public static function success(mixed $data, int $status = 200, array $meta = []): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'meta' => (object) $meta,
        ], $status);
    }
}
