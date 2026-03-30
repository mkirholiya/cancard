<?php

namespace Tests\Feature\Admin;

class AdminAuthorizationTest extends AdminFeatureTestCase
{
    public function test_limited_admin_can_access_dashboard(): void
    {
        $admin = $this->makeLimitedAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_limited_admin_is_forbidden_on_roles_index(): void
    {
        $admin = $this->makeLimitedAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.roles.index'))
            ->assertForbidden();
    }

    public function test_limited_admin_is_forbidden_on_permissions_index(): void
    {
        $admin = $this->makeLimitedAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.permissions.index'))
            ->assertForbidden();
    }

    public function test_limited_admin_is_forbidden_on_admins_index(): void
    {
        $admin = $this->makeLimitedAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.admins.index'))
            ->assertForbidden();
    }

    public function test_limited_admin_is_forbidden_on_settings_index(): void
    {
        $admin = $this->makeLimitedAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.settings.index'))
            ->assertForbidden();
    }

    public function test_super_admin_can_access_roles_index(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.roles.index'))
            ->assertOk();
    }

    public function test_super_admin_can_access_permissions_index(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.permissions.index'))
            ->assertOk();
    }
}
