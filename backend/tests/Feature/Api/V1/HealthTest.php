<?php

namespace Tests\Feature\Api\V1;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_versioned_health_endpoint_returns_common_response_envelope(): void
    {
        $response = $this->getJson('/api/v1/health', [
            'X-Correlation-ID' => 'test-request-123',
        ]);

        $response
            ->assertOk()
            ->assertHeader('X-Correlation-ID', 'test-request-123')
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonStructure(['data' => ['service', 'environment', 'timestamp'], 'meta']);
    }

    public function test_unsafe_correlation_id_is_replaced(): void
    {
        $response = $this->getJson('/api/v1/health', [
            'X-Correlation-ID' => "bad\nvalue",
        ]);

        $response->assertOk();
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            (string) $response->headers->get('X-Correlation-ID'),
        );
    }
}
