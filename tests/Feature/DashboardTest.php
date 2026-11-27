<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_accounts_can_log_in_and_reach_dashboard(): void
    {
        $this->seed();

        foreach ([
            'olivia.chen@northwind.test',
            'siti.rahman@northwind.test',
            'mark.tan@northwind.test',
            'alexandra.soo@northwind.test',
        ] as $email) {
            $response = $this->post('/login', [
                'email' => $email,
                'password' => 'Spring2024!',
            ]);

            $response->assertRedirect('/dashboard');
            $this->get('/dashboard')->assertOk()->assertSee('Dashboard');
            $this->post('/logout');
        }
    }

    public function test_authenticated_shell_renders_navigation_and_top_bar(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'siti.rahman@northwind.test')->first());

        $response = $this->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Employee directory');
        $response->assertSee('Reports');
        $response->assertSee('HR Admin');
        $response->assertSee('Global search');
        $response->assertSee('bg-navy');
    }
}
