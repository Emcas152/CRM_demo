<?php

namespace Tests\Feature\Api\V1;

use Tests\TestCase;

class ErrorResponseTest extends TestCase
{
    public function test_unknown_api_route_uses_the_common_error_envelope(): void
    {
        $this->getJson('/api/v1/unknown')
            ->assertNotFound()
            ->assertJson([
                'error' => [
                    'code' => 'route_not_found',
                    'message' => 'La ruta solicitada no existe.',
                ],
                'meta' => [],
            ])
            ->assertJsonMissingPath('error.details');
    }

    public function test_unknown_web_route_keeps_the_html_error_renderer(): void
    {
        $this->get('/unknown-web-route')
            ->assertNotFound()
            ->assertHeader('content-type', 'text/html; charset=UTF-8');
    }
}
