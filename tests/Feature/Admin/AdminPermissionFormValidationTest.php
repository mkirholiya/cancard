<?php

namespace Tests\Feature\Admin;

use Spatie\Permission\Models\Permission;

/**
 * PermissionRequest validation for admin.permissions store/update.
 */
class AdminPermissionFormValidationTest extends AdminFeatureTestCase
{
    public function test_store_rejects_invalid_payloads(): void
    {
        $admin = $this->makeSuperAdmin();

        $cases = [
            'missing_name' => [
                'payload' => ['guard_name' => 'admin'],
                'errors' => ['name'],
            ],
            'missing_guard' => [
                'payload' => ['name' => 'admin.valid.newkey'],
                'errors' => ['guard_name'],
            ],
            'name_too_short' => [
                'payload' => ['name' => 'ad', 'guard_name' => 'admin'],
                'errors' => ['name'],
            ],
            'name_wrong_format' => [
                'payload' => ['name' => 'not-a-permission-key', 'guard_name' => 'admin'],
                'errors' => ['name'],
            ],
            'name_missing_admin_namespace' => [
                'payload' => ['name' => 'orders.only', 'guard_name' => 'admin'],
                'errors' => ['name'],
            ],
            'guard_not_admin' => [
                'payload' => ['name' => 'admin.valid.key', 'guard_name' => 'web'],
                'errors' => ['guard_name'],
            ],
        ];

        foreach ($cases as $label => $case) {
            $response = $this->actingAs($admin, 'admin')
                ->from(route('admin.permissions.index'))
                ->post(route('admin.permissions.store'), $case['payload']);

            $response->assertSessionHasErrors($case['errors'], "Case [{$label}]");
        }
    }

    public function test_store_rejects_duplicate_permission_name(): void
    {
        $admin = $this->makeSuperAdmin();
        $name = 'admin.duplicate.check'.uniqid();

        Permission::create(['name' => $name, 'guard_name' => 'admin']);

        $response = $this->actingAs($admin, 'admin')
            ->from(route('admin.permissions.index'))
            ->post(route('admin.permissions.store'), [
                'name' => $name,
                'guard_name' => 'admin',
            ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_store_accepts_valid_permission(): void
    {
        $admin = $this->makeSuperAdmin();
        $name = 'admin.test.created.'.uniqid();

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.permissions.store'), [
                'name' => $name,
                'guard_name' => 'admin',
            ]);

        $response->assertRedirect(route('admin.permissions.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('permissions', [
            'name' => strtolower($name),
            'guard_name' => 'admin',
        ]);
    }

    public function test_update_rejects_invalid_payloads(): void
    {
        $admin = $this->makeSuperAdmin();
        $permission = Permission::create([
            'name' => 'admin.update.target.'.uniqid(),
            'guard_name' => 'admin',
        ]);

        $cases = [
            'name_wrong_format' => [
                'payload' => ['name' => 'invalid', 'guard_name' => 'admin'],
                'errors' => ['name'],
            ],
            'guard_not_admin' => [
                'payload' => ['name' => 'admin.valid.replace', 'guard_name' => 'web'],
                'errors' => ['guard_name'],
            ],
        ];

        foreach ($cases as $label => $case) {
            $response = $this->actingAs($admin, 'admin')
                ->from(route('admin.permissions.index'))
                ->patch(route('admin.permissions.update', $permission), $case['payload']);

            $response->assertSessionHasErrors($case['errors'], "Case [{$label}]");
        }
    }

    public function test_update_accepts_valid_rename(): void
    {
        $admin = $this->makeSuperAdmin();
        $old = 'admin.rename.old.'.uniqid();
        $new = 'admin.rename.new.'.uniqid();
        $permission = Permission::create(['name' => $old, 'guard_name' => 'admin']);

        $response = $this->actingAs($admin, 'admin')
            ->patch(route('admin.permissions.update', $permission), [
                'name' => $new,
                'guard_name' => 'admin',
            ]);

        $response->assertRedirect(route('admin.permissions.index'));
        $this->assertDatabaseMissing('permissions', ['name' => $old, 'guard_name' => 'admin']);
        $this->assertDatabaseHas('permissions', ['name' => strtolower($new), 'guard_name' => 'admin']);
    }
}
