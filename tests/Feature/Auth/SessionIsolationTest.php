<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionIsolationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function cliente(): User
    {
        return User::factory()->create(['role' => 'cliente']);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin/resumen')->assertRedirect('/admin/login');
    }

    public function test_client_login_closes_admin_session(): void
    {
        $admin = $this->admin();
        $cliente = $this->cliente();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/resumen');

        $this->assertAuthenticatedAs($admin, 'admin');

        $this->post('/login', [
            'email' => $cliente->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($cliente, 'web');
        $this->assertGuest('admin');
    }

    public function test_admin_login_closes_client_session(): void
    {
        $admin = $this->admin();
        $cliente = $this->cliente();

        $this->actingAs($cliente, 'web');
        $this->assertAuthenticatedAs($cliente, 'web');

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('web');
    }

    public function test_admin_logout_returns_to_admin_login(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin, 'admin')->post('/admin/logout');

        $response->assertRedirect('/admin/login');
        $this->assertGuest('admin');
    }
}
