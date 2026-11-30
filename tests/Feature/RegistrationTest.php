<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Country::query()->firstOrCreate(
            ['iso_code' => 'US'],
            ['title' => 'United States', 'status' => 'active']
        );

        Application::query()->firstOrCreate(
            ['slug' => 'test-app'],
            [
                'applicationname' => 'Test Application',
                'status' => true,
            ]
        );
    }

    public function test_registration_screen_can_be_rendered()
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'company' => 'Test Company Inc',
            'email' => 'test@example.com',
            'phoneno' => '1234567890',
            'posttitle' => 'Manager',
            'corporateaddress' => '1 Test Street',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('notification');
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'status' => 2,
        ]);

        $loginResponse = $this->postJson('/login', [
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ]);
        $loginResponse->assertStatus(422)->assertJsonValidationErrors('email');
        $this->assertStringContainsString(
            'Our team will review your registration',
            $loginResponse->json('errors.email.0')
        );
        $this->assertGuest();
    }
}
