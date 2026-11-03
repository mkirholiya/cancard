<?php

namespace Tests\Feature\Admin;

class AdminAuthenticationTest extends AdminFeatureTestCase
{
    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_page_renders_for_guest(): void
    {
        $this->assertHtmlPage(
            $this->get('/admin/login'),
            ['Admin sign in | Cancard', 'admin-login-page']
        );
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = $this->makeSuperAdmin([
            'email' => 'login@cancard.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_admin_cannot_login_with_invalid_password(): void
    {
        $admin = $this->makeSuperAdmin([
            'email' => 'badpass@cancard.com',
            'password' => bcrypt('password'),
        ]);

        $this->post(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_admin_cannot_login_with_unknown_email(): void
    {
        $this->post(route('admin.login'), [
            'email' => 'nobody-'.uniqid().'@cancard.com',
            'password' => 'any-password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_admin_login_validates_required_fields(): void
    {
        $this->post(route('admin.login'), [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest('admin');
    }

    public function test_inactive_admin_cannot_login(): void
    {
        $admin = $this->makeSuperAdmin([
            'email' => 'inactive@cancard.com',
            'password' => bcrypt('password'),
            'status' => 'Inactive',
        ]);

        $this->post(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_authenticated_admin_can_log_out(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }
}
