<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class ProbeTest extends TestCase
{
    public function test_invalid_correlation_id_is_replaced(): void
    {
        $response = $this->getJson('/api/health', ['X-Correlation-ID' => 'invalid id'])
            ->assertOk();

        $generatedId = $response->json('correlation_id');

        $this->assertMatchesRegularExpression('/\A[0-9a-f-]{36}\z/', $generatedId);
        $response->assertHeader('X-Correlation-ID', $generatedId);
    }

    public function test_ready_returns_200_when_database_responds(): void
    {
        DB::shouldReceive('select')->once()->with('SELECT 1')->andReturn([(object) ['one' => 1]]);

        $this->getJson('/api/ready', ['X-Correlation-ID' => 'ready-ok-1'])
            ->assertOk()
            ->assertJsonPath('ready', true)
            ->assertJsonPath('correlation_id', 'ready-ok-1')
            ->assertHeader('X-Correlation-ID', 'ready-ok-1');
    }

    public function test_ready_returns_503_without_exposing_database_error(): void
    {
        DB::shouldReceive('select')->once()->with('SELECT 1')->andThrow(new RuntimeException('private database detail'));

        $response = $this->getJson('/api/ready', ['X-Correlation-ID' => 'ready-down-1'])
            ->assertStatus(503)
            ->assertJsonPath('ready', false)
            ->assertJsonPath('correlation_id', 'ready-down-1')
            ->assertHeader('X-Correlation-ID', 'ready-down-1');

        $this->assertStringNotContainsString('private database detail', $response->getContent());
    }
}
