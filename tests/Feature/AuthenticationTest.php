<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_inactive_users_cannot_authenticate()
    {
        $user = User::factory()->create(['status' => 0]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    public function test_pending_users_cannot_authenticate()
    {
        $user = User::factory()->create(['status' => 2]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    public function test_active_users_can_authenticate()
    {
        $user = User::factory()->create(['status' => 1]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
    }

    public function test_logged_in_user_can_access_dashboard_while_active()
    {
        $user = User::factory()->create(['status' => 1]);

        // Login the user via POST to create a proper session
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        // Try to access dashboard - should succeed
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_last_login_is_updated_on_user_login()
    {
        $user = User::factory()->create(['status' => 1, 'last_login' => null]);

        // Ensure last_login is null before login
        $this->assertNull($user->fresh()->last_login);

        // Login the user
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // Refresh and check that last_login is now set
        $user->refresh();
        $this->assertNotNull($user->last_login);
        $this->assertTrue($user->last_login->diffInSeconds(now()) < 5);
    }

    public function test_last_login_is_updated_on_customlogin()
    {
        $user = User::factory()->create(['status' => 1, 'last_login' => null]);

        // Ensure last_login is null before login
        $this->assertNull($user->fresh()->last_login);

        // Login the user via customlogin endpoint
        $this->post('/customlogin', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // Refresh and check that last_login is now set
        $user->refresh();
        $this->assertNotNull($user->last_login);
        $this->assertTrue($user->last_login->diffInSeconds(now()) < 5);
    }
}
