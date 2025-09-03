<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class APIOnlyTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_is_ok(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_returns_json_404_on_unknown_routes(): void
    {
        $this->getJson('/api/__missing__')
            ->assertStatus(404)
            ->assertJson(['message' => 'Not Found']);
    }
}
