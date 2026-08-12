<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SeedBrochureRequestPermissions extends Migration
{
    public function up()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $perms = [
            'admin.brochure-requests.index',
            'admin.brochure-requests.delete',
            'admin.brochure-requests.export',
        ];

        foreach ($perms as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'admin']);
        }

        $superAdmin = Role::where('name', 'superadmin')->where('guard_name', 'admin')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions(
                Permission::where('guard_name', 'admin')->pluck('name')
            );
        }
    }

    public function down()
    {
        $perms = [
            'admin.brochure-requests.index',
            'admin.brochure-requests.delete',
            'admin.brochure-requests.export',
        ];

        foreach ($perms as $name) {
            Permission::where('name', $name)->where('guard_name', 'admin')->delete();
        }
    }
}
