<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create Super Admin
        $superAdmin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Assign Super Admin role
        $superAdminRole = Role::where('name', 'superadmin')->first();
        $superAdmin->assignRole($superAdminRole, 'admin');

        // Create Admin
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Assign Admin role
        $adminRole = Role::where('name', 'admin')->first();
        $admin->assignRole($adminRole, 'admin');

        // Create Sales Manager
        $salesManager = Admin::create([
            'name' => 'Sales Manager',
            'email' => 'sales@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Assign Sales Manager role
        $salesRole = Role::where('name', 'sales manager')->first();
        $salesManager->assignRole($salesRole, 'admin');
    }
}
