<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulePagesTest extends TestCase
{
    use RefreshDatabase;

    private function login(string $email): void
    {
        $this->seed();
        $this->actingAs(User::where('email', $email)->firstOrFail());
    }

    public function test_employee_workspace_pages_render(): void
    {
        $this->login('alexandra.soo@northwind.test');

        foreach (['/leave', '/leave/balance', '/leave/create', '/claims', '/claims/create', '/payslips', '/profile'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_manager_pages_render(): void
    {
        $this->login('mark.tan@northwind.test');

        foreach (['/approvals', '/claims', '/leave'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_hr_pages_render(): void
    {
        $this->login('siti.rahman@northwind.test');

        $employeeId = User::where('role', 'employee')->value('id');

        foreach (['/directory', "/directory/{$employeeId}", '/reports', '/approvals', '/payslips'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_pages_render(): void
    {
        $this->login('olivia.chen@northwind.test');

        foreach (['/admin/users', '/admin/users/create', '/admin/settings', '/reports'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_employee_cannot_reach_hr_or_admin_pages(): void
    {
        $this->login('alexandra.soo@northwind.test');

        $this->get('/directory')->assertForbidden();
        $this->get('/reports')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
    }
}
