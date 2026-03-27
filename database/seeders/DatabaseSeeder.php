<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $this->call([
            OrderStatusesSeeder::class,
            SettingsSeeder::class,
            RolePermissionSeeder::class,  // Creates roles and permissions
            AdminUserSeeder::class,       // Creates admin users and assigns roles
            CountrySeeder::class,         // Creates admin countries
            BlogCategorySeeder::class,    // creates blog category
            ProductAdviceSeeder::class,   // creates adviced products
            ReviewSeeder::class,
        ]);
    }
}
