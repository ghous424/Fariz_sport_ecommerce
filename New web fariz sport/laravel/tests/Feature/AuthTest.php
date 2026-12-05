<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions; // Hindari RefreshDatabase agar seed data tidak hilang

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        // Redirect ke home atau account/admin sesuai role. Berarti 302.
        $response->assertStatus(302);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_unregistered_email_shows_register_first_notification(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'belum.terdaftar.' . uniqid() . '@example.com',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'anda belum memiliki akun, silahkan daftar terlebih dahulu',
        ]);
    }

    public function test_customer_registration_redirects_to_login_first(): void
    {
        $email = 'pelanggan.baru.' . uniqid() . '@example.com';

        $response = $this->post('/register', [
            'name' => 'Pelanggan Baru',
            'email' => $email,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $this->assertDatabaseHas('pengguna', [
            'email' => $email,
            'role' => 'user',
            'is_active' => 1,
        ]);
    }

    public function test_login_redirects_admin_to_dashboard_and_customer_to_home(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin.db.' . uniqid() . '@example.com',
            'password' => \Hash::make('Password123!'),
        ]);
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();

        $responseAdmin = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'Password123!',
        ]);
        $responseAdmin->assertRedirect('/admin/dashboard');
        $this->post('/logout');

        $customer = User::factory()->create([
            'email' => 'customer.db.' . uniqid() . '@example.com',
            'password' => \Hash::make('Password123!'),
        ]);
        $customer->forceFill(['role' => 'user', 'is_active' => true])->save();

        $responseCustomer = $this->post('/login', [
            'email' => $customer->email,
            'password' => 'Password123!',
        ]);
        $responseCustomer->assertRedirect('/');
    }
}
