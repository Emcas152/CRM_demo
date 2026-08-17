<?php

namespace App\Domain\Identity\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RevokeDeviceController
{
    public function __invoke(Request $request, string $publicId): Response
    {
        $token = $request->user()->tokens()->where('public_id', $publicId)->firstOrFail();
        $token->delete();

        return response()->noContent();
    }
}
