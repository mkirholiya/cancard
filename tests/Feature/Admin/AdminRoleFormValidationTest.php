<?php

namespace Tests\Feature\Admin;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * RoleRequest validation: invalid payloads must not create roles; valid payloads succeed.
 * Extend this pattern to other Form Requests (one test class per resource is a good split).
 */
class AdminRoleFormValidationTest extends AdminFeatureTestCase
{
    public function test_store_rejects_invalid_payloads(): void
    {
        $admin = $this->makeSuperAdmin();
        $permissionId = Permission::where('guard_name', 'admin')->value('id');

        $cases = [
            'missing_name' => [
                'payload' => ['permissions' => [$permissionId]],
                'errors' => ['name'],
            ],
            'missing_permissions' => [
                'payload' => ['name' => 'validrolename'],
                'errors' => ['permissions'],
            ],
            'empty_permissions' => [
                'payload' => ['name' => 'validrolename', 'permissions' => []],
                'errors' => ['permissions'],
            ],
            'name_too_short' => [
                'payload' => ['name' => 'ab', 'permissions' => [$permissionId]],
                'errors' => ['name'],
            ],
            'name_invalid_characters' => [
                'payload' => ['name' => 'role-one', 'permissions' => [$permissionId]],
                'errors' => ['name'],
            ],
            'invalid_permission_id' => [
                'payload' => ['name' => 'validrolename', 'permissions' => [999999999]],
                'errors' => ['permissions.0'],
            ],
        ];

        foreach ($cases as $label => $case) {
            $response = $this->actingAs($admin, 'admin')
                ->from(route('admin.roles.create'))
                ->post(route('admin.roles.store'), $case['payload']);

            $response->assertSessionHasErrors($case['errors'], "Case [{$label}]");
        }
    }

    public function test_store_rejects_duplicate_role_name(): void
    {
        $admin = $this->makeSuperAdmin();
        $permissionId = Permission::where('guard_name', 'admin')->value('id');

        Role::create(['name' => 'existingrole', 'guard_name' => 'admin']);

        $response = $this->actingAs($admin, 'admin')
            ->from(route('admin.roles.create'))
            ->post(route('admin.roles.store'), [
                'name' => 'existingrole',
                'permissions' => [$permissionId],
            ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_store_accepts_valid_role(): void
    {
        $admin = $this->makeSuperAdmin();
        $permissionId = Permission::where('guard_name', 'admin')->value('id');
        // RoleRequest allows only letters and spaces (no digits from uniqid()).
        $name = 'Support Staff '.substr(str_shuffle(str_repeat('abcdefghijklmnopqrstuvwxyz', 2)), 0, 8);

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.roles.store'), [
                'name' => $name,
                'permissions' => [$permissionId],
            ]);

        $response->assertRedirect(route('admin.roles.index'));
        $response->assertSessionHas('message');
        $this->assertDatabaseHas('roles', [
            'name' => strtolower($name),
            'guard_name' => 'admin',
        ]);
    }

    public function test_update_rejects_invalid_payloads(): void
    {
        $admin = $this->makeSuperAdmin();
        $permissionId = Permission::where('guard_name', 'admin')->value('id');
        $role = Role::create(['name' => 'updatetarget'.uniqid(), 'guard_name' => 'admin']);
        $role->givePermissionTo(Permission::find($permissionId));

        $cases = [
            'name_too_short' => [
                'payload' => ['name' => 'xx', 'permissions' => [$permissionId]],
                'errors' => ['name'],
            ],
            'name_invalid_characters' => [
                'payload' => ['name' => 'bad-name', 'permissions' => [$permissionId]],
                'errors' => ['name'],
            ],
            'empty_permissions' => [
                'payload' => ['name' => 'goodnameee', 'permissions' => []],
                'errors' => ['permissions'],
            ],
        ];

        foreach ($cases as $label => $case) {
            $response = $this->actingAs($admin, 'admin')
                ->from(route('admin.roles.edit', $role))
                ->patch(route('admin.roles.update', $role), $case['payload']);

            $response->assertSessionHasErrors($case['errors'], "Case [{$label}]");
        }
    }

    public function test_update_rejects_duplicate_name_of_another_role(): void
    {
        $admin = $this->makeSuperAdmin();
        $permissionId = Permission::where('guard_name', 'admin')->value('id');

        Role::create(['name' => 'takenrole', 'guard_name' => 'admin']);
        $role = Role::create(['name' => 'otherrole'.uniqid(), 'guard_name' => 'admin']);
        $role->givePermissionTo(Permission::find($permissionId));

        $response = $this->actingAs($admin, 'admin')
            ->from(route('admin.roles.edit', $role))
            ->patch(route('admin.roles.update', $role), [
                'name' => 'takenrole',
                'permissions' => [$permissionId],
            ]);

        $response->assertSessionHasErrors('name');
    }
}
