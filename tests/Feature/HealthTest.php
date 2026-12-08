<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_returns_ok_json_without_database_access(): void
    {
        config()->set('database.default', 'missing');

        $this->getJson('/api/health', ['X-Correlation-ID' => 'health-local-1'])
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('instance_id', 'local')
            ->assertJsonPath('correlation_id', 'health-local-1')
            ->assertHeader('X-Correlation-ID', 'health-local-1');
    }
}
