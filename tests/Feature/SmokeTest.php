<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_database_and_login(): void
    {
        $this->seed();

        $this->assertTrue(User::where('email', 'alexandra.soo@northwind.test')->exists());

        $response = $this->post('/login', [
            'email' => 'alexandra.soo@northwind.test',
            'password' => 'Spring2024!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
    }
}
