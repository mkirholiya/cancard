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

    public function test_it_imports_a_real_spire_record_with_no_email_as_a_placeholder_user(): void
    {
        config([
            'services.spire.base_url' => 'https://spire.example.test/api',
            'services.spire.company' => 'test-company',
            'services.spire.auth_token' => 'test-token',
        ]);

        // Shape taken from a real Spire v2 /customers/ response
        Http::fake([
            'https://spire.example.test/api/companies/test-company/customers/*' => Http::response([
                'records' => [[
                    'id' => 2025,
                    'customerNo' => 'ACME',
                    'name' => 'Acme Supply',
                    'hold' => false,
                    'status' => 'A',
                    'lastInvoiceDate' => '2024-09-21',
                    'specialCode' => ' ',
                    'paymentTerms' => ['code' => 'NET30', 'description' => 'Net 30 Days'],
                    'lastModified' => '2026-01-03T15:39:41.622542',
                    'address' => [
                        'line1' => '100 Main St',
                        'line2' => '',
                        'city' => 'Vancouver',
                        'postalCode' => 'V6B 1A1',
                        'provState' => 'BC',
                        'country' => 'CAN',
                        'phone' => ['number' => '+16045550100', 'format' => 1],
                        'fax' => ['number' => '', 'format' => 1],
                        'contacts' => [['name' => ''], ['name' => ''], ['name' => '']],
                        'territory' => ['code' => 'INDUSTRIAL', 'description' => 'Industrial'],
                        'salesperson' => ['code' => 'DAVID', 'name' => 'David'],
                        'salesTaxes' => [['code' => 3, 'exempt' => ''], ['code' => 0, 'exempt' => '']],
                        'priceLevel' => ['id' => 1, 'code' => '01', 'description' => 'Price Level 1'],
                        'email' => '',
                        'defaultWarehouse' => 'VA',
                    ],
                    'created' => '2014-08-25T17:00:57.490000',
                    'modified' => '2021-05-10T18:57:36.917954',
                ]],
                'start' => 0,
                'limit' => 10,
                'count' => 1,
            ]),
        ]);

        $stats = app(SpireService::class)->syncCustomerNumbers();

        $user = User::where('customerno', '2025')->first();
        $this->assertNotNull($user);
        $this->assertSame('ACME', $user->username);
        $this->assertSame('Acme Supply', $user->company);
        $this->assertStringEndsWith('@example.invalid', $user->email);
        $this->assertSame(1, $stats['inserted']);
        $this->assertSame(1, $stats['missing_email']);

        // A second run must not create a duplicate
        $again = app(SpireService::class)->syncCustomerNumbers();
        $this->assertSame(0, $again['inserted']);
        $this->assertSame(1, User::where('customerno', '2025')->count());
    }

    public function test_it_updates_an_existing_customer_when_only_last_modified_is_newer(): void
    {
        config([
            'services.spire.base_url' => 'https://spire.example.test/api',
            'services.spire.company' => 'test-company',
            'services.spire.auth_token' => 'test-token',
        ]);

        $user = User::factory()->create(['email' => 'acme@example.com']);
        $user->forceFill([
            'customerno' => '2025',
            'username' => 'ACME',
            'city' => 'Old City',
            'updated_at' => '2025-06-01 00:00:00',
        ])->save();

        Http::fake([
            'https://spire.example.test/api/companies/test-company/customers/*' => Http::response([
                'records' => [[
                    'id' => 2025,
                    'customerNo' => 'ACME',
                    'name' => 'Acme Supply',
                    'address' => ['email' => 'acme@example.com', 'city' => 'Vancouver'],
                    'created' => '2014-08-25T17:00:57.490000',
                    'modified' => '2021-05-10T18:57:36.917954',
                    'lastModified' => '2026-01-03T15:39:41.622542',
                ]],
                'count' => 1,
            ]),
        ]);

        $stats = app(SpireService::class)->syncCustomerNumbers();

        $this->assertSame('Vancouver', $user->fresh()->city);
        $this->assertSame(1, $stats['updated']);
    }

    public function test_contact_sync_replaces_a_placeholder_email_with_the_billing_main_contact_email(): void
    {
        $user = $this->placeholderCustomer('ACME');
        $this->fakeSpireContacts([
            $this->spireContact(1, 10, 'ACME', 'S', 0, 'ship@acme.example'),
            $this->spireContact(2, 11, 'ACME', 'B', 5, 'ap@acme.example'),
            $this->spireContact(3, 11, 'ACME', 'B', 0, 'Not given; Billing@Acme.example'),
        ]);

        $stats = app(SpireService::class)->syncCustomerContacts();

        $this->assertSame('billing@acme.example', $user->fresh()->email);
        $this->assertSame(1, $stats['emails_filled']);
    }

    public function test_contact_sync_keeps_the_placeholder_when_the_contact_email_belongs_to_another_account(): void
    {
        $user = $this->placeholderCustomer('ACME');
        User::factory()->create(['email' => 'billing@acme.example']);
        $this->fakeSpireContacts([$this->spireContact(1, 10, 'ACME', 'B', 0, 'billing@acme.example')]);

        $stats = app(SpireService::class)->syncCustomerContacts();

        $this->assertStringEndsWith('@example.invalid', $user->fresh()->email);
        $this->assertSame(0, $stats['emails_filled']);
    }

    public function test_contact_sync_never_changes_a_real_account_email(): void
    {
        $user = User::factory()->create(['email' => 'owner@acme.example']);
        $user->forceFill(['customerno' => '2025', 'username' => 'ACME'])->save();
        $this->fakeSpireContacts([$this->spireContact(1, 10, 'ACME', 'B', 0, 'billing@acme.example')]);

        $stats = app(SpireService::class)->syncCustomerContacts();

        $this->assertSame('owner@acme.example', $user->fresh()->email);
        $this->assertSame(0, $stats['emails_filled']);
    }

    private function placeholderCustomer(string $customerNo): User
    {
        $user = User::factory()->create(['email' => 'temp1700000000000001@example.invalid']);
        $user->forceFill(['customerno' => '2025', 'username' => $customerNo])->save();

        return $user;
    }

    private function spireContact(int $id, int $addressId, string $customerNo, string $addressType, int $typeId, string $email): array
    {
        return [
            'id' => $id,
            'name' => 'Contact ' . $id,
            'email' => $email,
            'phone' => ['number' => '+16045550100', 'format' => 1],
            'type' => ['id' => $typeId, 'name' => $typeId === 0 ? 'Main' : 'Accounts Payable'],
            'address' => [
                'id' => $addressId,
                'linkNo' => $customerNo,
                'linkType' => 'CUST',
                'type' => $addressType,
                'line1' => '100 Main St',
                'city' => 'Vancouver',
                'provState' => 'BC',
                'country' => 'CAN',
            ],
        ];
    }

    private function fakeSpireContacts(array $contacts): void
    {
        config([
            'services.spire.base_url' => 'https://spire.example.test/api',
            'services.spire.company' => 'test-company',
            'services.spire.auth_token' => 'test-token',
        ]);

        Http::fake([
            'https://spire.example.test/api/companies/test-company/contacts/*' => Http::response([
                'records' => $contacts,
                'count' => count($contacts),
            ]),
        ]);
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
