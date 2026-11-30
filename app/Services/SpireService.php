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
     |  HTTP Helpers
     | ------------------------------------------------------------- */

    protected function customersPath(): string
    {
        if ($this->baseUrl === '' || $this->company === '') {
            throw new RuntimeException('Spire base URL or company is not configured.');
        }

        return '/companies/' . rawurlencode($this->company) . '/customers/';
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
