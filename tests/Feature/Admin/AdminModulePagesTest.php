<?php

namespace Tests\Feature\Admin;

/**
 * Smoke tests: authenticated super-admin can load primary backend HTML pages (200).
 * Routes are grouped by area to keep failures easy to map to modules.
 */
class AdminModulePagesTest extends AdminFeatureTestCase
{
    /**
     * HTML shell present on all backend pages using adminmaster.
     *
     * @return string[]
     */
    protected static function adminPageShellFragments(): array
    {
        return ['DOCTYPE html', 'pcoded-main-container'];
    }

    /**
     * Core shell, access control, and configuration.
     *
     * @return array<string, array{0: string, 1: string[]}>
     */
    public static function coreAdminRoutesProvider(): array
    {
        $shell = self::adminPageShellFragments();

        return [
            'dashboard' => ['admin.dashboard', array_merge($shell, ['Total Customers', 'Dashboard'])],
            'profile' => ['admin.profile', $shell],
            'roles' => ['admin.roles.index', $shell],
            'permissions' => ['admin.permissions.index', $shell],
            'admins' => ['admin.admins.index', $shell],
            'settings' => ['admin.settings.index', $shell],
            'order_statuses' => ['admin.order-statuses.index', $shell],
            'currencies' => ['admin.currencies.index', $shell],
        ];
    }

    /**
     * Catalog, content, and CRM-style lists.
     *
     * @return array<string, array{0: string, 1: string[]}>
     */
    public static function catalogContentRoutesProvider(): array
    {
        $shell = self::adminPageShellFragments();

        return [
            'categories' => ['allcategory', $shell],
            'products' => ['allproduct', $shell],
            'applications' => ['allapplications', $shell],
            'customers' => ['allcustomers', $shell],
            'customer_types' => ['allcustomertypes', $shell],
            // 'allvendors' excluded: no `vendors` table migration in this codebase (legacy DB only).
            'blog_categories' => ['allblogcategory', $shell],
            'news' => ['allnews', $shell],
            'coupons' => ['admin.coupons.index', $shell],
            'subscribers' => ['admin.subscribers.index', $shell],
            'reviews' => ['admin.reviews.index', $shell],
            'testimonials' => ['admin.testimonials.index', $shell],
            'product_advice' => ['admin.productadvice.index', $shell],
        ];
    }

    /**
     * Orders, quotes, refunds.
     *
     * @return array<string, array{0: string, 1: string[]}>
     */
    public static function commerceRoutesProvider(): array
    {
        $shell = self::adminPageShellFragments();

        return [
            'orders' => ['adminorders', $shell],
            'quotes' => ['adminmyquotes', $shell],
            'refunds' => ['admin.refunds.index', $shell],
        ];
    }

    /**
     * @dataProvider coreAdminRoutesProvider
     */
    public function test_super_admin_core_pages_load(string $routeName, array $mustContain): void
    {
        $admin = $this->makeSuperAdmin();

        $this->assertHtmlPage(
            $this->actingAs($admin, 'admin')->get(route($routeName)),
            $mustContain
        );
    }

    /**
     * @dataProvider catalogContentRoutesProvider
     */
    public function test_super_admin_catalog_and_content_pages_load(string $routeName, array $mustContain): void
    {
        $admin = $this->makeSuperAdmin();

        $this->assertHtmlPage(
            $this->actingAs($admin, 'admin')->get(route($routeName)),
            $mustContain
        );
    }

    /**
     * @dataProvider commerceRoutesProvider
     */
    public function test_super_admin_commerce_pages_load(string $routeName, array $mustContain): void
    {
        $admin = $this->makeSuperAdmin();

        $this->assertHtmlPage(
            $this->actingAs($admin, 'admin')->get(route($routeName)),
            $mustContain
        );
    }
}
