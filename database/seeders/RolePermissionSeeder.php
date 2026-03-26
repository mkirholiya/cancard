<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'admin.admins.create',
            'admin.admins.delete',
            'admin.admins.edit',
            'admin.admins.index',
            'admin.admins.show',
            'admin.applications.create',
            'admin.applications.delete',
            'admin.applications.edit',
            'admin.applications.index',
            'admin.applications.show',
            'admin.blog.create',
            'admin.blog.delete',
            'admin.blog.edit',
            'admin.blog.index',
            'admin.blog.show',
            'admin.customers.create',
            'admin.customers.delete',
            'admin.customers.edit',
            'admin.customers.export',
            'admin.customers.index',
            'admin.customers.show',
            'admin.customertype.create',
            'admin.customertype.delete',
            'admin.customertype.edit',
            'admin.customertype.index',
            'admin.customertype.show',
            'admin.dashboard.index',
            'admin.orders.create',
            'admin.orders.edit',
            'admin.orders.index',
            'admin.orders.show',
            'admin.permissions.create',
            'admin.permissions.delete',
            'admin.permissions.edit',
            'admin.permissions.index',
            'admin.permissions.show',
            'admin.productcategories.create',
            'admin.productcategories.delete',
            'admin.productcategories.edit',
            'admin.productcategories.index',
            'admin.productcategories.show',
            'admin.products.create',
            'admin.products.delete',
            'admin.products.edit',
            'admin.products.export',
            'admin.products.import',
            'admin.products.index',
            'admin.products.show',
            'admin.quotes.create',
            'admin.quotes.delete',
            'admin.quotes.edit',
            'admin.quotes.index',
            'admin.quotes.show',
            'admin.quotes.upload',
            'admin.roles.create',
            'admin.roles.delete',
            'admin.roles.edit',
            'admin.roles.index',
            'admin.roles.show',
            'admin.vendors.create',
            'admin.vendors.delete',
            'admin.vendors.edit',
            'admin.vendors.index',
            'admin.vendors.show',
            'admin.productadvice.index',
            'admin.productadvice.create',
            'admin.productadvice.edit',
            'admin.productadvice.delete',
            'admin.reviews.index',
            'admin.reviews.show',
            'admin.reviews.create',
            'admin.reviews.edit',
            'admin.reviews.delete',
            'admin.promocodes.index',
            'admin.promocodes.show',
            'admin.promocodes.create',
            'admin.promocodes.edit',
            'admin.promocodes.delete',
            'admin.coupons.index',
            'admin.coupons.show',
            'admin.coupons.create',
            'admin.coupons.edit',
            'admin.coupons.delete',
            'admin.subscribers.index',
            'admin.subscribers.show',
            'admin.subscribers.create',
            'admin.subscribers.edit',
            'admin.subscribers.delete',
            'admin.currencies.index',
            'admin.currencies.show',
            'admin.currencies.create',
            'admin.currencies.edit',
            'admin.currencies.delete',
            'admin.order-statuses.index',
            'admin.order-statuses.show',
            'admin.order-statuses.create',
            'admin.order-statuses.edit',
            'admin.order-statuses.delete',
            'admin.settings.index',
            'admin.settings.show',
            'admin.settings.create',
            'admin.settings.edit',
            'admin.settings.delete',
            'admin.testimonials.index',
            'admin.testimonials.create',
            'admin.testimonials.edit',
            'admin.testimonials.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'admin']);
        }

        // Create roles and assign created permissions

        // Super Admin - gets all permissions
        $superAdmin = Role::create(['name' => 'superadmin', 'guard_name' => 'admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // setting default roles
        $admin = Role::create(['name' => 'admin', 'guard_name' => 'admin']);
        $admin->givePermissionTo([
            'admin.customers.index',
            'admin.customers.show',
            'admin.customers.create',
            'admin.customers.edit',
        ]);
    }
}
