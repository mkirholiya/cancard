<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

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
            'admin.blogcategory.create',
            'admin.blogcategory.delete',
            'admin.blogcategory.edit',
            'admin.blogcategory.index',
            'admin.blogcategory.show',
            'admin.brochure-requests.delete',
            'admin.brochure-requests.export',
            'admin.brochure-requests.index',
            'admin.credit-approvals.index',
            'admin.credit-approvals.edit',
            'admin.customer-pricing.import',
            'admin.customer-pricing.edit',
            'admin.customers.create',
            'admin.customers.delete',
            'admin.customers.edit',
            'admin.customers.export',
            'admin.customer-import.import',
            'admin.customers.index',
            'admin.customers.show',
            'admin.customertype.create',
            'admin.customertype.delete',
            'admin.customertype.edit',
            'admin.customertype.index',
            'admin.customertype.show',
            'admin.dashboard.index',
            'admin.homepage-sliders.index',
            'admin.homepage-sliders.show',
            'admin.homepage-sliders.create',
            'admin.homepage-sliders.edit',
            'admin.homepage-sliders.delete',
            'admin.orders.create',
            'admin.orders.delete',
            'admin.orders.edit',
            'admin.orders.export',
            'admin.orders.index',
            'admin.orders.show',
            'admin.refunds.index',
            'admin.refunds.show',
            'admin.refunds.edit',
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
            'admin.product-pricing.import',
            'admin.products.index',
            'admin.products.show',
            'admin.productadvice.create',
            'admin.productadvice.delete',
            'admin.productadvice.edit',
            'admin.productadvice.index',
            'admin.productadvice.show',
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
            'admin.reviews.index',
            'admin.reviews.show',
            'admin.reviews.create',
            'admin.reviews.edit',
            'admin.reviews.delete',
            'admin.testimonials.index',
            'admin.testimonials.create',
            'admin.testimonials.edit',
            'admin.testimonials.delete',
            'admin.testimonials.show',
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
            'admin.service-tickets.index',
            'admin.service-tickets.show',
            'admin.service-tickets.create',
            'admin.service-tickets.edit',
            'admin.service-tickets.export',
            'admin.service-tickets.reply',
            'admin.service-tickets.status',
            'admin.service-tickets.assign',
            'admin.service-tickets.upload-attachment',
            'admin.email-templates.index',
            'admin.email-templates.show',
            'admin.email-templates.create',
            'admin.email-templates.edit',
            'admin.email-templates.delete',
            'admin.notifications.index',
            'admin.notifications.show',
            'admin.notifications.delete',
            'admin.notifications.read',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'admin']
            );
        }

        $superAdmin = Role::firstOrCreate(
            ['name' => 'superadmin', 'guard_name' => 'admin']
        );
        $superAdmin->syncPermissions(Permission::where('guard_name', 'admin')->pluck('name'));

        $admin = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'admin']
        );
        if ($admin->permissions()->count() === 0) {
            $admin->syncPermissions([
                'admin.dashboard.index',
                'admin.customers.index',
                'admin.customers.show',
                'admin.customers.create',
                'admin.customers.edit',
                'admin.orders.index',
                'admin.orders.show',
            ]);
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
