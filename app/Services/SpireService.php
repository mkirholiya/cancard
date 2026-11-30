<?php

namespace App\Services;

use App\Models\User;
use Generator;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SpireService
{
    private const IMPORT_PASSWORD   = 'Test@12345';
    private const CONNECT_TIMEOUT   = 15;
    private const RETRY_TIMES       = 3;
    private const RETRY_SLEEP_MS    = 1000;
    private const LOG_BODY_LIMIT    = 1000;

    protected int $lastTempStamp = 0;
    protected string $baseUrl;
    protected string $company;
    protected ?string $authToken;
    protected int $timeout;
    protected int $pageLimit;
    protected bool $useMock;
    protected string $mockCustomersFile;
    protected string $mockCommunicationsFile;

    public function __construct()
    {
        $config = config('services.spire', []);

        $this->baseUrl   = rtrim((string) ($config['base_url'] ?? ''), '/');
        $this->company   = (string) ($config['company'] ?? '');
        $this->timeout   = (int) ($config['timeout'] ?? 30);
        $this->pageLimit = max(1, (int) ($config['page_limit'] ?? 10));
        $this->useMock   = filter_var($config['use_mock'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $this->mockCustomersFile        = $config['mock_customers_file'] ?? resource_path('mock/spire/customers.json');
        $this->mockCommunicationsFile   = $config['mock_communications_file'] ?? resource_path('mock/spire/communications.json');

        $this->authToken = $config['auth_token'] ?? null;
        if (empty($this->authToken) && !empty($config['username'])) {
            $this->authToken = base64_encode($config['username'] . ':' . ($config['password'] ?? ''));
        }
    }

    /* ---------------------------------------------------------------
     |  Public API
     | ------------------------------------------------------------- */

    /**
     * Fetch one page of customers; a zero limit requests all records.
     */
    public function getCustomers(int $start = 0, ?int $limit = null): array
    {
        $requestedLimit = $limit ?? $this->pageLimit;
        $limit = $requestedLimit === 0
            ? 0
            : min($this->pageLimit, max(1, $requestedLimit));

        if ($this->useMock) {
            return $this->getMockCustomers($start, $limit);
        }

        return $this->request($this->customersUrl(), ['start' => $start, 'limit' => $limit], 'customers');
    }

    /**
     * Fetch every customer record. Prefer iterateCustomerPages() for big datasets.
     */
    public function getAllCustomers(): array
    {
        $records = [];
        foreach ($this->iterateCustomerPages() as $items) {
            array_push($records, ...$items);
        }

        return $records;
    }

    /**
     * Lazily yield one page of customer records at a time (flat memory use).
     */
    public function iterateCustomerPages(): Generator
    {
        $start = 0;

        do {
            $page = $this->getCustomers($start, $this->pageLimit);
            $items = $this->extractRecords($page, 'customer records');
            $start += count($items);

            if ($items) {
                yield $items;
            }
        } while (count($items) >= $this->pageLimit);
    }

    /**
     * Fetch communication records for a Spire customer (or the mock JSON file).
     */
    public function getCustomerCommunications(string $customerId): array
    {
        if ($this->useMock) {
            return $this->getMockCommunications();
        }

        $url  = $this->customersUrl() . rawurlencode($customerId) . '/communications/';
        $data = $this->request($url, [], 'customer communications', ['customer_id' => $customerId]);

        return array_values(array_filter(
            $this->extractRecords($data, 'customer communications'),
            'is_array'
        ));
    }

    /**
     * Import Spire customers not already present in the users table.
     * Existing spire id / customer number / email are skipped, so re-runs are safe.
     */
    public function syncCustomerNumbers(?callable $progress = null): array
    {
        // Long imports must not be killed by PHP's max_execution_time.
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        ignore_user_abort(true);

        $stats = [
            'spire_records'         => 0,
            'inserted'              => 0,
            'skipped'               => 0,
            'duplicate_customerno'  => 0,
            'duplicate_customer_no' => 0,
            'duplicate_email'       => 0,
            'missing_email'         => 0,
            'invalid_records'       => 0,
            'salesperson_updated'   => 0,
        ];

        // Same password for every imported user; hash once and reuse.
        $passwordHash = Hash::make(self::IMPORT_PASSWORD);

        foreach ($this->iterateCustomerPages() as $page) {
            $stats['spire_records'] += count($page);
            $this->importCustomerChunk($page, $stats, $passwordHash);

            if ($progress) {
                $progress($stats);
            }
        }

        Log::info('Spire customer sync completed', $stats);

        return $stats;
    }

    /* ---------------------------------------------------------------
     |  HTTP helpers
     | ------------------------------------------------------------- */

    protected function customersUrl(): string
    {
        return "{$this->baseUrl}/companies/{$this->company}/customers/";
    }

    protected function client(): PendingRequest
    {
        if (empty($this->authToken)) {
            throw new RuntimeException('Spire API credentials are not configured.');
        }

        return Http::withHeaders([
                'Authorization' => 'Basic ' . $this->authToken,
                'Accept'        => 'application/json',
            ])
            ->connectTimeout(self::CONNECT_TIMEOUT)
            ->timeout($this->timeout)
            ->retry(self::RETRY_TIMES, self::RETRY_SLEEP_MS, null, false);
    }

    /**
     * Perform a GET and return decoded JSON, with uniform logging/errors.
     */
    protected function request(string $url, array $query, string $label, array $context = []): array
    {
        try {
            $response = $this->client()->get($url, $query);
        } catch (ConnectionException $e) {
            Log::error("Spire {$label} request failed", $context + ['url' => $url, 'error' => $e->getMessage()]);
            throw new RuntimeException("Spire {$label} request could not be completed.", 0, $e);
        }

        if ($response->failed()) {
            Log::error("Spire {$label} request failed", $context + [
                'url'    => $url,
                'status' => $response->status(),
                'body'   => mb_substr($response->body(), 0, self::LOG_BODY_LIMIT),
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
     |  Import
     | ------------------------------------------------------------- */

    protected function importCustomerChunk(array $recordChunk, array &$stats, string $passwordHash): void
    {
        $candidates = $this->buildCandidates($recordChunk, $stats);
        if (empty($candidates)) {
            return;
        }

        $existing = $this->loadExisting($candidates);
        $seen     = ['ids' => [], 'numbers' => [], 'emails' => []];
        $rows     = [];
        $now      = now();

        foreach ($candidates as $c) {
            $duplicate = $this->duplicateType($c, $existing, $seen);
            if ($duplicate !== null) {
                if ($duplicate === 'duplicate_customerno') {
                    $this->syncExistingSalesperson($c, $existing, $stats);
                }
                $stats['skipped']++;
                $stats[$duplicate]++;
                continue;
            }

            // Email is never a skip reason: if it is already taken, use a placeholder.
            if (isset($existing['emails'][$c['email']]) || isset($seen['emails'][$c['email']])) {
                $c['email'] = $this->generateTempEmail();
                $stats['duplicate_email']++; // counts emails replaced, not records skipped
            }

            $rows[] = $this->buildUserRow($c, $passwordHash, $now);

            $seen['ids'][$c['spire_customer_id']] = true;
            $seen['numbers'][$c['customer_no']]   = true;
            $seen['emails'][$c['email']]          = true;
        }

        if ($rows) {
            User::insert($rows);
            $stats['inserted'] += count($rows);
        }
    }

    /**
     * Validate raw records and keep only those with id, customer number and email.
     */
    protected function buildCandidates(array $recordChunk, array &$stats): array
    {
        $candidates = [];

        foreach ($recordChunk as $record) {
            $customerNo      = is_array($record) ? trim((string) ($record['customerNo'] ?? '')) : '';
            $spireCustomerId = is_array($record) ? trim((string) ($record['id'] ?? '')) : '';

            if ($customerNo === '' || $spireCustomerId === '') {
                $stats['skipped']++;
                $stats['invalid_records']++;
                continue;
            }

            $email = $this->getCustomerEmail($record);
            if ($email === '') {
                // No email in Spire: generate a unique placeholder instead of skipping.
                $email = $this->generateTempEmail();
                $stats['missing_email']++;
            }

            $candidates[] = [
                'record'            => $record,
                'customer_no'       => $customerNo,
                'spire_customer_id' => $spireCustomerId,
                'email'             => $email,
            ];
        }

        return $candidates;
    }

    /**
     * Look up (in 3 queries) which ids / numbers / emails already exist, incl. soft-deleted.
     */
    protected function loadExisting(array $candidates): array
    {
        $ids     = array_unique(array_column($candidates, 'spire_customer_id'));
        $numbers = array_unique(array_column($candidates, 'customer_no'));
        $emails  = array_unique(array_column($candidates, 'email'));

        $existingEmails = [];
        foreach (User::withTrashed()->whereIn('email', $emails)->pluck('email') as $email) {
            $existingEmails[$this->normalizeEmail($email)] = true;
        }

        return [
            'ids'     => $this->loadExistingIds($ids),
            'numbers' => array_fill_keys(User::withTrashed()->whereIn('username', $numbers)->pluck('username')->all(), true),
            'emails'  => $existingEmails,
        ];
    }

    /**
     * Map existing Spire ids to their user id and current salesperson relation.
     */
    protected function loadExistingIds(array $ids): array
    {
        $map = [];
        $rows = User::withTrashed()
            ->whereIn('customerno', $ids)
            ->get(['id', 'customerno', 'salesperson_code']);

        foreach ($rows as $row) {
            $map[$row->customerno] = ['id' => $row->id, 'salesperson_code' => $row->salesperson_code];
        }

        return $map;
    }

    /**
     * Keep the salesperson code in sync for customers that already exist.
     */
    protected function syncExistingSalesperson(array $c, array $existing, array &$stats): void
    {
        $current = $existing['ids'][$c['spire_customer_id']] ?? null;
        $newCode = $this->extractSalesperson($c['record'])[1];

        // Never wipe a stored relation when the API has no salesperson.
        if (!$current || $newCode === null || $current['salesperson_code'] === $newCode) {
            return;
        }

        User::withTrashed()->where('id', $current['id'])->update(['salesperson_code' => $newCode]);
        $stats['salesperson_updated']++;
    }

    /**
     * @return array{0: ?string, 1: ?string} [name, code] from address.salesperson
     */
    protected function extractSalesperson(array $record): array
    {
        $address = is_array($record['address'] ?? null) ? $record['address'] : [];
        $sp      = is_array($address['salesperson'] ?? null) ? $address['salesperson'] : [];

        $name = trim((string) ($sp['name'] ?? ''));
        $code = trim((string) ($sp['code'] ?? ''));

        return [$name !== '' ? $name : null, $code !== '' ? $code : null];
    }

    /**
     * Return the stats key to bump if the customer number / id already exists, else null.
     */
    protected function duplicateType(array $c, array $existing, array $seen): ?string
    {
        if (isset($existing['ids'][$c['spire_customer_id']]) || isset($seen['ids'][$c['spire_customer_id']])) {
            return 'duplicate_customerno';
        }
        if (isset($existing['numbers'][$c['customer_no']]) || isset($seen['numbers'][$c['customer_no']])) {
            return 'duplicate_customer_no';
        }
        return null;
    }

    protected function buildUserRow(array $c, string $passwordHash, $now): array
    {
        $record      = $c['record'];
        $address     = is_array($record['address'] ?? null) ? $record['address'] : [];
        $spireName   = trim((string) ($record['name'] ?? ''));
        [$salespersonName, $salespersonCode] = $this->extractSalesperson($record);
        $lastInvoice = trim((string) ($record['lastInvoiceDate'] ?? ''));

        return [
            'customer_id'        => $c['customer_no'],
            'username'           => $c['customer_no'],
            'customerno'         => $c['spire_customer_id'],
            'name'               => $spireName !== '' ? $spireName : $c['customer_no'],
            'company'            => $spireName !== '' ? $spireName : null,
            'email'              => $c['email'],
            'password'           => $passwordHash,
            'status'             => 2,      // 2: pending
            'is_credit_approve'  => 'none', // not credit approved
            'city'               => trim((string) ($address['city'] ?? '')) ?: null,
            'province'           => trim((string) ($address['provState'] ?? '')) ?: null,
            'spire_salesperson'  => $salespersonName,
            'salesperson_code'   => $salespersonCode,
            'spire_last_invoice' => $lastInvoice !== '' ? $lastInvoice : null,
            'created_at'         => $now,
            'updated_at'         => $now,
        ];
    }

    /**
     * Use the primary email, falling back to the first contact email.
     */
    protected function getCustomerEmail(array $record): string
    {
        $address = is_array($record['address'] ?? null) ? $record['address'] : [];

        $primary = $this->normalizeEmail($this->scalarString($address['email'] ?? null));
        if ($primary !== '') {
            return $primary;
        }

        foreach ($address['contacts'] ?? [] as $contact) {
            if (!is_array($contact)) {
                continue;
            }

            $email = $this->normalizeEmail($this->scalarString($contact['email'] ?? null));
            if ($email !== '') {
                return $email;
            }
        }

        return '';
    }

    /**
     * Placeholder email like temp1764522067123456@gmail.com (microsecond timestamp, strictly increasing).
     */
    protected function generateTempEmail(): string
    {
        $stamp = (int) (microtime(true) * 1000000);
        $stamp = max($stamp, $this->lastTempStamp + 1);
        $this->lastTempStamp = $stamp;

        return "temp{$stamp}@gmail.com";
    }

    protected function scalarString($value): ?string
    {
        return is_scalar($value) ? (string) $value : null;
    }

    protected function normalizeEmail(?string $email): string
    {
        return strtolower(trim((string) $email));
    }

    /* ---------------------------------------------------------------
     |  Mock data
     | ------------------------------------------------------------- */

    protected function getMockCustomers(int $start, int $limit): array
    {
        $all = $this->readMockFile($this->mockCustomersFile, 'customers')['records'] ?? [];

        return [
            'start'   => $start,
            'limit'   => $limit,
            'count'   => count($all),
            'records' => $limit === 0 ? array_slice($all, $start) : array_slice($all, $start, $limit),
        ];
    }

    protected function getMockCommunications(): array
    {
        $data = $this->readMockFile($this->mockCommunicationsFile, 'communications');

        return array_values(array_filter($this->extractRecords($data, 'mock communications'), 'is_array'));
    }

    protected function readMockFile(string $file, string $label): array
    {
        if (!is_file($file)) {
            throw new RuntimeException("Spire mock {$label} file not found: {$file}");
        }

        $data = json_decode(file_get_contents($file), true);
        if (!is_array($data)) {
            throw new RuntimeException("Spire mock {$label} file contains invalid JSON.");
        }

        return $data;
    }
}
