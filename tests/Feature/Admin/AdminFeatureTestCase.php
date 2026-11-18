<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Currency;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\AssertsWebResponses;
use Tests\TestCase;

abstract class AdminFeatureTestCase extends TestCase
{
    use AssertsWebResponses;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seedDefaultCurrencyForAdminViews();
    }

    /**
     * Backend layouts use formatAmount() / getCurrentCurrency(); empty currencies breaks rendering.
     */
    protected function seedDefaultCurrencyForAdminViews(): void
    {
        Currency::updateOrCreate(
            ['code' => 'USD'],
            [
                'currency_name' => 'US Dollar',
                'exchange_rate' => 1,
                'currency_symbol' => '$',
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => true,
            ]
        );
    }

    /**
     * Super-admin role receives every admin guard permission (see RolePermissionSeeder).
     */
    protected function makeSuperAdmin(array $overrides = []): Admin
    {
        $admin = Admin::factory()->create(array_merge([
            'email' => 'super-'.uniqid('', true).'@cancard.com',
            'status' => 'Active',
        ], $overrides));
        $admin->assignRole('superadmin');

        return $admin->fresh();
    }

    /**
     * Limited "admin" role: dashboard + subset of customer/order permissions only.
     */
    protected function makeLimitedAdmin(array $overrides = []): Admin
    {
        $admin = Admin::factory()->create(array_merge([
            'email' => 'limited-'.uniqid('', true).'@cancard.com',
            'status' => 'Active',
        ], $overrides));
        $admin->assignRole('admin');

        return $admin->fresh();
    }
}
