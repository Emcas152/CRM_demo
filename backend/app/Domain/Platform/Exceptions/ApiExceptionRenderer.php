<?php

namespace App\Domain\Platform\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class ApiExceptionRenderer
{
    public function render(Throwable $exception, Request $request): ?JsonResponse
    {
        if (! $request->is('api/*') && ! $request->expectsJson()) {
            return null;
        }

        [$status, $code, $message, $details] = match (true) {
            $exception instanceof ValidationException => [
                422, 'validation_failed', 'Los datos proporcionados no son válidos.', $exception->errors(),
            ],
            $exception instanceof AuthenticationException => [
                401, 'unauthenticated', 'Autenticación requerida.', null,
            ],
            $exception instanceof AuthorizationException => [
                403, 'forbidden', 'No tienes permiso para realizar esta acción.', null,
            ],
            $exception instanceof ModelNotFoundException => [
                404, 'resource_not_found', 'El recurso solicitado no existe.', null,
            ],
            $exception instanceof HttpExceptionInterface => [
                $exception->getStatusCode(),
                $this->httpCode($exception->getStatusCode()),
                $this->httpMessage($exception->getStatusCode()),
                null,
            ],
            default => [500, 'internal_error', 'Ocurrió un error inesperado.', null],
        };

        return response()->json([
            'error' => array_filter([
                'code' => $code,
                'message' => $message,
                'details' => $details,
            ], static fn (mixed $value): bool => $value !== null),
            'meta' => (object) [],
        ], $status);
    }

    private function httpCode(int $status): string
    {
        return match ($status) {
            404 => 'route_not_found',
            405 => 'method_not_allowed',
            429 => 'too_many_requests',
            default => 'http_error',
        };
    }

    private function httpMessage(int $status): string
    {
        return match ($status) {
            404 => 'La ruta solicitada no existe.',
            405 => 'El método HTTP no está permitido.',
            429 => 'Se realizaron demasiadas solicitudes.',
            default => 'La solicitud no pudo completarse.',
        };
    }
}
