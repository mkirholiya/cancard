<?php

namespace Tests\Feature\Frontend;

use App\Models\Currency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\AssertsWebResponses;
use Tests\TestCase;

abstract class FrontendFeatureTestCase extends TestCase
{
    use AssertsWebResponses;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedDefaultCurrencyForFrontend();
    }

    protected function seedDefaultCurrencyForFrontend(): void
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
     * Verified customer (Fortify "verified" middleware + typical session auth).
     */
    protected function makeVerifiedCustomer(array $overrides = []): User
    {
        $this->withSession(['device_verified' => true]);

        return User::factory()->create(array_merge([
            'email_verified_at' => now(),
        ], $overrides));
    }

}
