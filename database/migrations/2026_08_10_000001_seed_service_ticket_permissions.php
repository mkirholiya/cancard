<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SeedServiceTicketPermissions extends Migration
{
    public function up()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $perms = [
            'admin.service-tickets.index',
            'admin.service-tickets.show',
            'admin.service-tickets.reply',
            'admin.service-tickets.status',
            'admin.service-tickets.assign',
            'admin.service-tickets.upload-attachment',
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
            'admin.service-tickets.index',
            'admin.service-tickets.show',
            'admin.service-tickets.reply',
            'admin.service-tickets.status',
            'admin.service-tickets.assign',
            'admin.service-tickets.upload-attachment',
        ];

        foreach ($perms as $name) {
            Permission::where('name', $name)->where('guard_name', 'admin')->delete();
        }
    }
}
