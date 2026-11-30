<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SpireService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SpireCustomerSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_syncs_the_spire_customer_number_to_username_and_name_to_company(): void
    {
        $this->fakeSpireCustomer('customer@example.com', 'Spire Customer Name');
        $user = User::factory()->create(['email' => 'customer@example.com']);

        $stats = app(SpireService::class)->syncCustomerNumbers();

        $this->assertSame('spire-customer-number', $user->fresh()->username);
        $this->assertSame('Spire Customer Name', $user->fresh()->company);
        $this->assertSame(0, $stats['username_conflicts']);
    }

    public function test_it_leaves_username_unchanged_when_spire_customer_number_is_already_used(): void
    {
        $this->fakeSpireCustomer('matched@example.com', 'Existing Username');
        $user = User::factory()->create(['email' => 'matched@example.com']);
        $existingUser = User::factory()->create(['email' => 'other@example.com']);
        $existingUser->forceFill(['username' => 'spire-customer-number'])->save();

        $stats = app(SpireService::class)->syncCustomerNumbers();

        $this->assertNull($user->fresh()->username);
        $this->assertSame(1, $stats['username_conflicts']);
    }

    private function fakeSpireCustomer(string $email, string $name): void
    {
        config([
            'services.spire.use_mock' => false,
            'services.spire.base_url' => 'https://spire.example.test/api',
            'services.spire.company' => 'test-company',
            'services.spire.auth_token' => 'test-token',
        ]);

        Http::fake([
            'https://spire.example.test/api/companies/test-company/customers/*' => Http::response([
                'records' => [[
                    'id' => 'spire-customer-id',
                    'customerNo' => 'spire-customer-number',
                    'name' => $name,
                    'address' => [
                        'email' => $email,
                        'city' => 'Calgary',
                        'provState' => 'AB',
                    ],
                ]],
            ]),
        ]);
    }
}
