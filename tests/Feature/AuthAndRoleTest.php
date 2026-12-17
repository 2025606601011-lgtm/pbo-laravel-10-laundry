<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(ServiceSeeder::class);
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/customers')->assertRedirect('/login');
        $this->get('/services')->assertRedirect('/login');
    }

    public function test_login_page_is_rendered(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Masuk ke Akun Anda');
    }

    public function test_login_fails_with_invalid_password(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@laundrypro.test',
            'password' => 'salah123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_login_and_access_all_modules(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@laundrypro.test',
            'password' => 'admin12345',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $dashboard = $this->get('/dashboard');
        $dashboard->assertStatus(200)
            ->assertSee('Admin LaundryPro')
            ->assertSee('Layanan Laundry')
            ->assertSee('Laporan')
            ->assertSee('Manajemen Pengguna');

        $this->get('/customers')->assertStatus(200);
        $this->get('/services')->assertStatus(200);
        $this->get('/orders')->assertStatus(200);
        $this->get('/payments')->assertStatus(200);
        $this->get('/reports')->assertStatus(200);
        $this->get('/users')->assertStatus(200);
    }

    public function test_kasir_can_login_and_only_access_allowed_modules(): void
    {
        $response = $this->post('/login', [
            'email' => 'kasir@laundrypro.test',
            'password' => 'kasir12345',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $dashboard = $this->get('/dashboard');
        $dashboard->assertStatus(200)
            ->assertSee('Kasir LaundryPro')
            ->assertSee('Data Pelanggan')
            ->assertSee('Transaksi')
            ->assertSee('Pembayaran')
            ->assertDontSee(route('services.index'))
            ->assertDontSee(route('reports.index'))
            ->assertDontSee(route('users.index'));

        $this->get('/customers')->assertStatus(200);
        $this->get('/orders')->assertStatus(200);
        $this->get('/payments')->assertStatus(200);

        $this->get('/services')->assertStatus(403);
        $this->get('/reports')->assertStatus(403);
        $this->get('/users')->assertStatus(403);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $admin = User::where('email', 'admin@laundrypro.test')->firstOrFail();

        $response = $this->actingAs($admin)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
