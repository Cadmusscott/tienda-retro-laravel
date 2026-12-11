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

    public function test_admin_login_keeps_client_session_open(): void
    {
        $admin = $this->admin();
        $cliente = $this->cliente();

        $this->post('/login', [
            'email' => $cliente->email,
            'password' => 'password',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($cliente, 'web');

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/resumen');

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertAuthenticatedAs($cliente, 'web');
    }

    public function test_client_login_keeps_admin_session_open(): void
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
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($cliente, 'web');
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_admin_logout_keeps_client_session_open(): void
    {
        $admin = $this->admin();
        $cliente = $this->cliente();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => $cliente->email,
            'password' => 'password',
        ]);

        $this->post('/admin/logout')->assertRedirect('/admin/login');

        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($cliente, 'web');
    }

    public function test_client_logout_keeps_admin_session_open(): void
    {
        $admin = $this->admin();
        $cliente = $this->cliente();

        $this->post('/login', [
            'email' => $cliente->email,
            'password' => 'password',
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->post('/logout')->assertRedirect('/');

        $this->assertGuest('web');
        $this->assertAuthenticatedAs($admin, 'admin');
    }
}
