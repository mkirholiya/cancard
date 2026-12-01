<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class SpireService
{
    private const IMPORT_PASSWORD   = 'Test@12345';
    private const INSERT_BATCH_SIZE = 1000;
    private const UPDATE_BATCH_SIZE = 500;
    private const CONTACT_PAGE_SIZE = 1000;
    private const DB_CHUNK_SIZE     = 1000;
    // Spire stores ISO alpha-3 country codes; the local `countries` table uses alpha-2.
    private const COUNTRY_ALPHA3    = [
        'CAN' => 'CA',
        'USA' => 'US',
        'MEX' => 'MX',
        'IND' => 'IN',
        'ARE' => 'AE',
    ];
    private const SYNC_FIELDS       = 'id,customerNo,name,lastInvoiceDate,address';
    private const SYNC_COLUMNS      = [
        'city',
        'province',
        'spire_salesperson',
        'salesperson_code',
        'spire_last_invoice',
    ];

    protected string $baseUrl;
    protected string $company;
    protected ?string $authToken;
    protected string $username;
    protected string $password;

    public function __construct()
    {
        $config = config('services.spire', []);

        $this->baseUrl   = rtrim((string) ($config['base_url'] ?? ''), '/');
        $this->company   = trim((string) ($config['company'] ?? ''));
        $this->authToken = $config['auth_token'] ?? null;
        $this->username  = (string) ($config['username'] ?? '');
        $this->password  = (string) ($config['password'] ?? '');
    }

    public function getCustomers(int $start = 0, int $limit = 0, ?string $fields = null): array
    {
        $query = ['start' => max(0, $start), 'limit' => max(0, $limit)];
        if ($fields !== null && $fields !== '') {
            $query['fields'] = $fields;
        }

        return $this->request($this->customersPath(), $query, 'customers');
    }

    public function getAllCustomers(?string $fields = null): array
    {
        return $this->extractRecords($this->getCustomers(0, 0, $fields), 'customer records');
    }

    public function getCustomerCommunications(string $customerId): array
    {
        $path = $this->customersPath() . rawurlencode($customerId) . '/communications/';
        $data = $this->request($path, [], 'customer communications', ['customer_id' => $customerId]);

        return array_values(array_filter(
            $this->extractRecords($data, 'customer communications'),
            'is_array'
        ));
    }

    public function syncCustomerNumbers(?callable $progress = null): array
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        if (function_exists('ignore_user_abort')) {
            ignore_user_abort(true);
        }

        $records = $this->getAllCustomers(self::SYNC_FIELDS);

        $stats = [
            'spire_records'         => count($records),
            'inserted'              => 0,
            'updated'               => 0,
            'unchanged'             => 0,
            'skipped'               => 0,
            'duplicate_customerno'  => 0,
            'duplicate_customer_no' => 0,
            'duplicate_email'       => 0,
            'missing_email'         => 0,
            'invalid_records'       => 0,
        ];

        if ($records === []) {
            Log::info('Spire customer sync completed (no records)', $stats);
            return $stats;
        }

        [$existingIds, $existingNumbers, $existingEmails] = $this->loadExistingUsers();

        $seenIds      = [];
        $seenNumbers  = [];
        $seenEmails   = [];
        $insertRows   = [];
        $updateRows   = [];
        $passwordHash = null;
        $now          = now()->format('Y-m-d H:i:s');
        $tempBase     = (int) (microtime(true) * 1000000);
        $tempSeq      = 0;

        foreach ($records as $record) {
            if (!is_array($record)) {
                $stats['skipped']++;
                $stats['invalid_records']++;
                continue;
            }

            $customerNo      = trim((string) ($record['customerNo'] ?? ''));
            $spireCustomerId = trim((string) ($record['id'] ?? ''));

            if ($customerNo === '' || $spireCustomerId === '') {
                $stats['skipped']++;
                $stats['invalid_records']++;
                continue;
            }

            if (isset($seenIds[$spireCustomerId])) {
                $stats['skipped']++;
                $stats['duplicate_customerno']++;
                continue;
            }

            // Existing user by Spire ID -> check metadata updates
            if (isset($existingIds[$spireCustomerId])) {
                $seenIds[$spireCustomerId] = true;
                $seenNumbers[$customerNo]  = true;

                $diff = $this->buildChangedSyncRow($record, $existingIds[$spireCustomerId]);
                if ($diff !== null) {
                    $updateRows[] = $diff;
                } else {
                    $stats['unchanged']++;
                }
                continue;
            }

            // Duplicate username / customerNo
            if (isset($existingNumbers[$customerNo]) || isset($seenNumbers[$customerNo])) {
                $stats['skipped']++;
                $stats['duplicate_customer_no']++;
                $seenIds[$spireCustomerId] = true;
                $seenNumbers[$customerNo]  = true;
                continue;
            }

            $email = $this->getCustomerEmail($record);
            if ($email === '') {
                $email = 'temp' . ($tempBase + (++$tempSeq)) . '@example.invalid';
                $stats['missing_email']++;
            } elseif (isset($existingEmails[$email]) || isset($seenEmails[$email])) {
                $email = 'temp' . ($tempBase + (++$tempSeq)) . '@example.invalid';
                $stats['duplicate_email']++;
            }

            $passwordHash ??= Hash::make(self::IMPORT_PASSWORD);
            $spireName       = trim((string) ($record['name'] ?? ''));
            $meta            = $this->extractSpireMetadata($record);

            $insertRows[] = [
                'customer_id'        => $customerNo,
                'username'           => $customerNo,
                'customerno'         => $spireCustomerId,
                'name'               => $spireName !== '' ? $spireName : $customerNo,
                'company'            => $spireName !== '' ? $spireName : null,
                'email'              => $email,
                'password'           => $passwordHash,
                'status'             => 2,
                'is_credit_approve'  => 'none',
                'city'               => $meta['city'],
                'province'           => $meta['province'],
                'spire_salesperson'  => $meta['spire_salesperson'],
                'salesperson_code'   => $meta['salesperson_code'],
                'spire_last_invoice' => $meta['spire_last_invoice'],
                'created_at'         => $now,
                'updated_at'         => $now,
            ];

            $seenIds[$spireCustomerId] = true;
            $seenNumbers[$customerNo]  = true;
            $seenEmails[$email]        = true;
        }

        DB::transaction(function () use ($insertRows, $updateRows, $now, &$stats) {
            foreach (array_chunk($insertRows, self::INSERT_BATCH_SIZE) as $chunk) {
                $stats['inserted'] += DB::table('users')->insertOrIgnore($chunk);
            }

            if ($updateRows !== []) {
                $this->batchUpdateUsers($updateRows, $now);
                $stats['updated'] = count($updateRows);
            }
        });

        if ($progress) {
            $progress($stats);
        }

        Log::info('Spire customer sync completed', $stats);

        return $stats;
    }

    /* ---------------------------------------------------------------
     |  Contacts & Addresses (billing / shipping)
     | ------------------------------------------------------------- */

    /**
     * Fetch Spire contacts. Each contact embeds the billing ("B") or
     * shipping ("S") address it belongs to.
     *
     * @param  string|null  $spireCustomerId  Limit to one customer (Spire customer `id`), or all customers.
     */
    public function getCustomerContacts(?string $spireCustomerId = null): array
    {
        if ($spireCustomerId !== null) {
            $path = $this->customersPath() . rawurlencode($spireCustomerId) . '/contacts/';
            $data = $this->request($path, ['start' => 0, 'limit' => 0], 'customer contacts', ['customer_id' => $spireCustomerId]);

            return array_values(array_filter($this->extractRecords($data, 'customer contacts'), 'is_array'));
        }

        $path    = $this->companyPath() . 'contacts/';
        $filter  = json_encode(['address.linkType' => 'CUST']);
        $records = [];
        $start   = 0;

        do {
            $data = $this->request($path, [
                'start'  => $start,
                'limit'  => self::CONTACT_PAGE_SIZE,
                'filter' => $filter,
            ], 'contacts', ['start' => $start]);

            $page  = $this->extractRecords($data, 'contacts');
            $total = (int) ($data['count'] ?? 0);

            foreach ($page as $record) {
                if (is_array($record)) {
                    $records[] = $record;
                }
            }

            $start += count($page);
        } while ($page !== [] && $start < $total);

        return $records;
    }

    /**
     * Import Spire contacts and their billing / shipping addresses.
     *
     * Addresses are upserted into `addresses` (keyed by `spire_address_id`) and
     * contacts into `customer_contacts` (keyed by `spire_contact_id`). Manually
     * created addresses are never touched.
     *
     * @param  object|null  $onlyUser  A User model to sync just that customer; null syncs everyone.
     */
    public function syncCustomerContacts($onlyUser = null): array
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $stats = [
            'contacts_fetched'   => 0,
            'contacts_saved'     => 0,
            'contacts_removed'   => 0,
            'addresses_saved'    => 0,
            'unmatched_contacts' => 0,
        ];

        $userMap = [];
        if ($onlyUser !== null) {
            $spireCustomerId = trim((string) $onlyUser->customerno);
            if ($spireCustomerId === '') {
                throw new RuntimeException('This customer is not linked to Spire (no Spire customer ID).');
            }
            $records = $this->getCustomerContacts($spireCustomerId);
        } else {
            $records = $this->getCustomerContacts();
            // Spire address `linkNo` is the customer number, stored locally in users.username
            foreach (DB::table('users')->select('id', 'username')->whereNotNull('username')->cursor() as $row) {
                $key = strtoupper(trim((string) $row->username));
                if ($key !== '' && !isset($userMap[$key])) {
                    $userMap[$key] = (int) $row->id;
                }
            }
        }

        $stats['contacts_fetched'] = count($records);
        [$countryIds, $provinceIds] = $this->loadGeoMaps();

        $addresses = [];
        $contacts  = [];
        $userIds   = [];

        foreach ($records as $record) {
            $address        = is_array($record['address'] ?? null) ? $record['address'] : [];
            $spireAddressId = (int) ($address['id'] ?? 0);
            $userId         = $onlyUser !== null
                ? (int) $onlyUser->id
                : ($userMap[strtoupper(trim((string) ($address['linkNo'] ?? '')))] ?? null);

            if (!$userId || !$spireAddressId) {
                $stats['unmatched_contacts']++;
                continue;
            }

            $userIds[$userId] = true;
            $addressType      = strtoupper(trim((string) ($address['type'] ?? 'B'))) === 'S' ? 'shipping' : 'billing';

            if (!isset($addresses[$spireAddressId])) {
                $addresses[$spireAddressId] = $this->buildSpireAddressRow($address, $userId, $addressType, $countryIds, $provinceIds);
            }

            $type        = is_array($record['type'] ?? null) ? $record['type'] : [];
            $name        = $this->spireString($record['name'] ?? null);
            $phone       = $this->spirePhone($record['phone'] ?? null);
            $cell        = $this->spirePhone($record['cell'] ?? null);
            $fax         = $this->spirePhone($record['fax'] ?? null);
            $email       = $this->spireString($record['email'] ?? null);
            $contactType = $this->spireString($type['name'] ?? null);

            // The "Main" contact (type id 0) carries the address' own phone / fax / email
            if ((int) ($type['id'] ?? -1) === 0) {
                $addresses[$spireAddressId]['phone'] ??= $phone;
                $addresses[$spireAddressId]['fax']   ??= $fax;
                $addresses[$spireAddressId]['email'] ??= $email;
            }

            $spireContactId = (int) ($record['id'] ?? 0);
            if (!$spireContactId || ($name === null && $phone === null && $cell === null && $fax === null && $email === null)) {
                continue;
            }

            $contacts[$spireContactId] = [
                'user_id'          => $userId,
                'spire_contact_id' => $spireContactId,
                'spire_address_id' => $spireAddressId,
                'address_type'     => $addressType,
                'ship_id'          => $addresses[$spireAddressId]['ship_id'],
                'name'             => $this->spireLimit($name, 255),
                'contact_type'     => $this->spireLimit($contactType, 100),
                'phone'            => $this->spireLimit($phone, 50),
                'cell'             => $this->spireLimit($cell, 50),
                'fax'              => $this->spireLimit($fax, 50),
                'email'            => $this->spireLimit($email, 255),
            ];
        }

        $userIds = array_keys($userIds);

        DB::transaction(function () use ($addresses, $contacts, $userIds, &$stats) {
            $now = now()->format('Y-m-d H:i:s');

            // Users that already have a default billing / shipping address keep it
            $hasDefaultBilling  = [];
            $hasDefaultShipping = [];
            foreach (array_chunk($userIds, self::DB_CHUNK_SIZE) as $chunk) {
                foreach (DB::table('addresses')->whereIn('user_id', $chunk)->where('is_default', 1)
                    ->select('user_id', 'address_type')->get() as $existingDefault) {
                    if ($existingDefault->address_type === 'billing') {
                        $hasDefaultBilling[(int) $existingDefault->user_id] = true;
                    } elseif ($existingDefault->address_type === 'shipping') {
                        $hasDefaultShipping[(int) $existingDefault->user_id] = true;
                    }
                }
            }

            $addressRows = [];
            foreach ($addresses as $row) {
                $isDefault = 0;
                if ($row['address_type'] === 'billing' && !isset($hasDefaultBilling[$row['user_id']])) {
                    $isDefault = 1;
                    $hasDefaultBilling[$row['user_id']] = true;
                } elseif ($row['address_type'] === 'shipping' && !isset($hasDefaultShipping[$row['user_id']])) {
                    $isDefault = 1;
                    $hasDefaultShipping[$row['user_id']] = true;
                }
                $addressRows[] = $row + [
                    'phone'               => $this->spireLimit($row['phone'], 50),
                    'fax'                 => $this->spireLimit($row['fax'], 50),
                    'email'               => $this->spireLimit($row['email'], 255),
                    'is_default'          => $isDefault,
                    'migrated_from_users' => 0,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ];
            }

            $addressUpdateColumns = [
                'user_id', 'address_type', 'ship_id', 'company_name', 'address1', 'address2',
                'city', 'zipcode', 'country_id', 'province_id', 'phone', 'fax', 'email', 'updated_at',
            ];
            foreach (array_chunk($addressRows, self::INSERT_BATCH_SIZE) as $chunk) {
                DB::table('addresses')->upsert($chunk, ['spire_address_id'], $addressUpdateColumns);
                $stats['addresses_saved'] += count($chunk);
            }

            // spire_address_id => local addresses.id
            $localAddressIds = [];
            foreach (array_chunk(array_keys($addresses), self::DB_CHUNK_SIZE) as $chunk) {
                foreach (DB::table('addresses')->whereIn('spire_address_id', $chunk)->pluck('id', 'spire_address_id') as $spireId => $id) {
                    $localAddressIds[(int) $spireId] = (int) $id;
                }
            }

            $contactRows = [];
            foreach ($contacts as $row) {
                $contactRows[] = $row + [
                    'address_id' => $localAddressIds[$row['spire_address_id']] ?? null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $contactUpdateColumns = [
                'user_id', 'address_id', 'spire_address_id', 'address_type', 'ship_id',
                'name', 'contact_type', 'phone', 'cell', 'fax', 'email', 'updated_at',
            ];
            foreach (array_chunk($contactRows, self::INSERT_BATCH_SIZE) as $chunk) {
                DB::table('customer_contacts')->upsert($chunk, ['spire_contact_id'], $contactUpdateColumns);
                $stats['contacts_saved'] += count($chunk);
            }

            // Remove Spire contacts that no longer exist in Spire for the synced customers
            $staleIds = [];
            foreach (array_chunk($userIds, self::DB_CHUNK_SIZE) as $chunk) {
                foreach (DB::table('customer_contacts')->whereIn('user_id', $chunk)->whereNotNull('spire_contact_id')
                    ->pluck('spire_contact_id', 'id') as $id => $spireContactId) {
                    if (!isset($contacts[(int) $spireContactId])) {
                        $staleIds[] = (int) $id;
                    }
                }
            }
            foreach (array_chunk($staleIds, self::DB_CHUNK_SIZE) as $chunk) {
                $stats['contacts_removed'] += DB::table('customer_contacts')->whereIn('id', $chunk)->delete();
            }
        });

        Log::info('Spire contact sync completed', $stats + ['user_id' => $onlyUser->id ?? null]);

        return $stats;
    }

    protected function buildSpireAddressRow(array $address, int $userId, string $addressType, array $countryIds, array $provinceIds): array
    {
        $extraLines = array_values(array_filter(array_map(function ($line) {
            return trim((string) $line);
        }, [$address['line2'] ?? '', $address['line3'] ?? '', $address['line4'] ?? '']), function ($line) {
            return $line !== '';
        }));

        $country    = strtoupper(trim((string) ($address['country'] ?? '')));
        $countryIso = self::COUNTRY_ALPHA3[$country] ?? $country;
        $province   = strtoupper(trim((string) ($address['provState'] ?? '')));
        $countryId  = $countryIds[$countryIso] ?? null;
        $provinceId = $provinceIds[$countryIso . '-' . $province] ?? null;

        return [
            'user_id'          => $userId,
            'spire_address_id' => (int) $address['id'],
            'address_type'     => $addressType,
            'ship_id'          => $this->spireLimit($this->spireString($address['shipId'] ?? null), 100),
            'company_name'     => $this->spireLimit($this->spireString($address['name'] ?? null), 255),
            'address1'         => mb_substr(trim((string) ($address['line1'] ?? '')), 0, 255),
            'address2'         => $extraLines !== [] ? mb_substr(implode(', ', $extraLines), 0, 255) : null,
            'city'             => mb_substr(trim((string) ($address['city'] ?? '')), 0, 255),
            'zipcode'          => mb_substr(trim((string) ($address['postalCode'] ?? '')), 0, 70),
            // Same convention as the storefront: local ids when known, raw Spire value otherwise
            'country_id'       => $countryId !== null ? (string) $countryId : mb_substr($country, 0, 255),
            'province_id'      => $provinceId !== null ? (string) $provinceId : ($province !== '' ? mb_substr($province, 0, 255) : null),
            'phone'            => null,
            'fax'              => null,
            'email'            => null,
        ];
    }

    /**
     * @return array{0: array<string,int>, 1: array<string,int>}  [alpha2 => country id, "CA-ON" => province id]
     */
    protected function loadGeoMaps(): array
    {
        $countries = [];
        foreach (DB::table('countries')->select('id', 'iso_code')->get() as $row) {
            $countries[strtoupper(trim((string) $row->iso_code))] = (int) $row->id;
        }

        $provinces = [];
        foreach (DB::table('provinces')->select('id', 'iso_code')->get() as $row) {
            $provinces[strtoupper(trim((string) $row->iso_code))] = (int) $row->id;
        }

        return [$countries, $provinces];
    }

    protected function spireString($value): ?string
    {
        if (!is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }

    /**
     * Spire phones come either as "+14509650131;ext=2230" or {"number": "..."}.
     */
    protected function spirePhone($value): ?string
    {
        if (is_array($value)) {
            $value = $value['number'] ?? null;
        }

        $value = $this->spireString($value);

        return $value !== null ? str_ireplace(';ext=', ' ext. ', $value) : null;
    }

    protected function spireLimit(?string $value, int $max): ?string
    {
        return $value !== null ? mb_substr($value, 0, $max) : null;
    }

    /* ---------------------------------------------------------------
     |  HTTP Helpers
     | ------------------------------------------------------------- */

    protected function companyPath(): string
    {
        if ($this->baseUrl === '' || $this->company === '') {
            throw new RuntimeException('Spire base URL or company is not configured.');
        }

        return '/companies/' . rawurlencode($this->company) . '/';
    }

    protected function customersPath(): string
    {
        return $this->companyPath() . 'customers/';
    }

    protected function client(): PendingRequest
    {
        $request = Http::baseUrl($this->baseUrl)->acceptJson();

        if (!empty($this->authToken)) {
            return $request->withHeaders(['Authorization' => 'Basic ' . $this->authToken]);
        }

        if ($this->username !== '') {
            return $request->withBasicAuth($this->username, $this->password);
        }

        throw new RuntimeException('Spire API credentials are not configured.');
    }

    protected function request(string $path, array $query, string $label, array $context = []): array
    {
        try {
            $response = $this->client()->get($path, $query);
        } catch (ConnectionException $e) {
            Log::error("Spire {$label} request failed", $context + ['path' => $path, 'error' => $e->getMessage()]);
            throw new RuntimeException("Spire {$label} request could not be completed.", 0, $e);
        }

        if ($response->failed()) {
            Log::error("Spire {$label} request failed", $context + [
                'path'   => $path,
                'status' => $response->status(),
                'body'   => Str::limit($response->body(), 1000),
            ]);
            throw new RuntimeException("Spire {$label} request failed with status {$response->status()}.");
        }

        $data = $response->json();
        if (!is_array($data)) {
            throw new RuntimeException("Spire returned an invalid {$label} response.");
        }

        return $data;
    }

    protected function extractRecords(array $data, string $label): array
    {
        if (!isset($data['records']) || !is_array($data['records'])) {
            throw new RuntimeException("Spire returned an invalid {$label} response.");
        }

        return $data['records'];
    }

    /* ---------------------------------------------------------------
     |  Batch DB Helpers
     | ------------------------------------------------------------- */

    protected function loadExistingUsers(): array
    {
        $select = array_merge(['id', 'customerno', 'username', 'email'], self::SYNC_COLUMNS);

        $ids     = [];
        $numbers = [];
        $emails  = [];

        // cursor() streams rows one-by-one without hydrating a giant Collection in memory
        foreach (DB::table('users')->select($select)->cursor() as $row) {
            if ($row->customerno !== null && $row->customerno !== '') {
                $ids[(string) $row->customerno] = [
                    'id'                 => (int) $row->id,
                    'city'               => $row->city,
                    'province'           => $row->province,
                    'spire_salesperson'  => $row->spire_salesperson,
                    'salesperson_code'   => $row->salesperson_code,
                    'spire_last_invoice' => $row->spire_last_invoice,
                ];
            }

            if ($row->username !== null && $row->username !== '') {
                $numbers[(string) $row->username] = true;
            }

            if ($row->email !== null && $row->email !== '') {
                $emails[strtolower(trim((string) $row->email))] = true;
            }
        }

        return [$ids, $numbers, $emails];
    }

    protected function buildChangedSyncRow(array $record, array $current): ?array
    {
        $meta    = $this->extractSpireMetadata($record);
        $changed = false;
        $payload = ['id' => $current['id']];

        foreach (self::SYNC_COLUMNS as $col) {
            $effectiveVal  = $meta[$col] ?? $current[$col];
            $payload[$col] = $effectiveVal;

            if ($effectiveVal !== $current[$col]) {
                $changed = true;
            }
        }

        return $changed ? $payload : null;
    }

    protected function batchUpdateUsers(array $rows, string $now): void
    {
        foreach (array_chunk($rows, self::UPDATE_BATCH_SIZE) as $chunk) {
            $ids        = array_column($chunk, 'id');
            $setClauses = [];
            $bindings   = [];

            foreach (self::SYNC_COLUMNS as $col) {
                $cases = [];
                foreach ($chunk as $row) {
                    $cases[]    = 'WHEN ? THEN ?';
                    $bindings[] = $row['id'];
                    $bindings[] = $row[$col];
                }
                $setClauses[] = "`{$col}` = CASE `id` " . implode(' ', $cases) . ' END';
            }

            $setClauses[] = '`updated_at` = ?';
            $bindings[]   = $now;

            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            array_push($bindings, ...$ids);

            DB::update(
                'UPDATE `users` SET ' . implode(', ', $setClauses) . " WHERE `id` IN ({$placeholders})",
                $bindings
            );
        }
    }

    protected function extractSpireMetadata(array $record): array
    {
        $address     = is_array($record['address'] ?? null) ? $record['address'] : [];
        $salesperson = is_array($address['salesperson'] ?? null) ? $address['salesperson'] : [];

        $city = trim((string) ($address['city'] ?? ''));
        $prov = trim((string) ($address['provState'] ?? ''));
        $name = trim((string) ($salesperson['name'] ?? ''));
        $code = trim((string) ($salesperson['code'] ?? ''));
        $inv  = trim((string) ($record['lastInvoiceDate'] ?? ''));

        return [
            'city'               => $city !== '' ? $city : null,
            'province'           => $prov !== '' ? $prov : null,
            'spire_salesperson'  => $name !== '' ? $name : null,
            'salesperson_code'   => $code !== '' ? $code : null,
            'spire_last_invoice' => strlen($inv) >= 10 && preg_match('/^\d{4}-\d{2}-\d{2}/', $inv, $m) ? $m[0] : null,
        ];
    }

    protected function getCustomerEmail(array $record): string
    {
        $address = is_array($record['address'] ?? null) ? $record['address'] : [];

        if (is_scalar($address['email'] ?? null)) {
            $primary = strtolower(trim((string) $address['email']));
            if ($primary !== '') {
                return $primary;
            }
        }

        foreach ($address['contacts'] ?? [] as $contact) {
            if (is_array($contact) && is_scalar($contact['email'] ?? null)) {
                $email = strtolower(trim((string) $contact['email']));
                if ($email !== '') {
                    return $email;
                }
            }
        }

        return '';
    }
}
