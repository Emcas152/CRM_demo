<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class AssignCorrelationId
{
    public function handle(Request $request, Closure $next): Response
    {
        $correlationId = $this->validHeader($request->header('X-Correlation-ID'))
            ?? (string) Str::uuid();

        Context::add('correlation_id', $correlationId);
        $request->attributes->set('correlation_id', $correlationId);

        $response = $next($request);
        $response->headers->set('X-Correlation-ID', $correlationId);

        return $response;
    }

    private function validHeader(?string $value): ?string
    {
        if ($value === null || preg_match('/^[A-Za-z0-9._:-]{1,128}$/', $value) !== 1) {
            return null;
        }

        return $value;
    }
}
