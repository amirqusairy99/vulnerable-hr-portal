<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_issuance_and_protected_endpoints(): void
    {
        $this->seed();

        $this->postJson('/api/tokens', [
            'email' => 'alexandra.soo@northwind.test',
            'password' => 'Spring2024!',
            'device_name' => 'ci',
        ])->assertOk()->assertJsonStructure(['token']);

        $this->getJson('/api/profile')->assertUnauthorized();
    }

    public function test_authenticated_api_returns_own_data(): void
    {
        $this->seed();
        $user = User::where('email', 'alexandra.soo@northwind.test')->firstOrFail();

        $this->actingAs($user, 'sanctum')->getJson('/api/profile')->assertOk()->assertJsonPath('data.email', $user->email);
        $this->actingAs($user, 'sanctum')->getJson('/api/leave')->assertOk()->assertJsonStructure(['data']);
        $this->actingAs($user, 'sanctum')->getJson('/api/claims')->assertOk()->assertJsonStructure(['data']);
        $this->actingAs($user, 'sanctum')->getJson('/api/payroll/summary')->assertOk();
    }
}
