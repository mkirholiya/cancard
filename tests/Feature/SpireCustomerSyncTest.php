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
        $this->assertSame('spire-customer-id', $user->fresh()->customerno);
        $this->assertSame(0, $stats['username_conflicts']);
        $this->assertSame(1, $stats['linked']);
        $this->assertSame(0, $stats['inserted']);
        $this->assertSame(1, User::where('email', 'customer@example.com')->count());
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

    public function test_it_imports_a_new_customer_using_the_first_valid_email(): void
    {
        $this->fakeSpireCustomer('not-an-email; Buyer@Example.com', 'New Customer');

        $stats = app(SpireService::class)->syncCustomerNumbers();

        $user = User::where('customerno', 'spire-customer-id')->first();
        $this->assertNotNull($user);
        $this->assertSame('buyer@example.com', $user->email);
        $this->assertSame('spire-customer-number', $user->username);
        $this->assertSame(1, $stats['inserted']);
        $this->assertSame(0, $stats['missing_email']);
    }

    public function test_it_skips_a_customer_number_that_differs_only_by_case(): void
    {
        $this->fakeSpireCustomer('fresh@example.com', 'Case Customer');
        $existingUser = User::factory()->create(['email' => 'other@example.com']);
        $existingUser->forceFill(['username' => 'SPIRE-CUSTOMER-NUMBER'])->save();

        $stats = app(SpireService::class)->syncCustomerNumbers();

        $this->assertSame(0, $stats['inserted']);
        $this->assertSame(1, $stats['duplicate_customer_no']);
        $this->assertNull(User::where('email', 'fresh@example.com')->first());
    }

    public function test_it_fetches_remaining_pages_when_spire_reports_more_records(): void
    {
        config([
            'services.spire.base_url' => 'https://spire.example.test/api',
            'services.spire.company' => 'test-company',
            'services.spire.auth_token' => 'test-token',
        ]);

        Http::fake(function ($request) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
            $start = (int) ($query['start'] ?? 0);

            return Http::response([
                'count' => 2,
                'records' => [[
                    'id' => 'spire-id-' . $start,
                    'customerNo' => 'CUST-' . $start,
                    'name' => 'Customer ' . $start,
                    'address' => ['email' => 'customer' . $start . '@example.com'],
                ]],
            ]);
        });

        $stats = app(SpireService::class)->syncCustomerNumbers();

        $this->assertSame(2, $stats['spire_records']);
        $this->assertSame(2, $stats['inserted']);
    }

    private function fakeSpireCustomer(string $email, string $name): void
    {
        config([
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
