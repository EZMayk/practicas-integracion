<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_returns_ok_json_without_database_access(): void
    {
        config()->set('database.default', 'missing');

        $this->getJson('/api/health')
            ->assertOk()
            ->assertExactJson(['status' => 'fallo-controlado']);
    }
}
