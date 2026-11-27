<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_page_renders_enterprise_portal(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Northwind Holdings Sdn Bhd', false);
        $response->assertSee('Internal HR &amp; Operations Portal', false);
        $response->assertSee('Authorised personnel only', false);
        $response->assertSee('IT Helpdesk');
        $response->assertSee('data-password-toggle');
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get('/forgot-password')->assertOk()->assertSee('Reset password');
    }

    public function test_protected_pages_redirect_guests_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/leave')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }
}
