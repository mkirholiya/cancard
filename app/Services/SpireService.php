<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SpireService
{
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
        $this->pageLimit = min(10, max(1, (int) ($config['page_limit'] ?? 10)));
        $this->useMock   = filter_var($config['use_mock'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $this->mockCustomersFile = resource_path('mock/spire/customers.json');
        $this->mockCommunicationsFile = resource_path('mock/spire/communications.json');

        $this->authToken = $config['auth_token'] ?? null;
        if (empty($this->authToken) && !empty($config['username'])) {
            $this->authToken = base64_encode($config['username'] . ':' . ($config['password'] ?? ''));
        }
    }

    /**
     * Fetch customers from Spire; a zero limit requests all records.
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

        if (empty($this->authToken)) {
            throw new RuntimeException('Spire API credentials are not configured.');
        }

        $url = "{$this->baseUrl}/companies/{$this->company}/customers/";

        $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $this->authToken,
                'Accept'        => 'application/json',
            ])
            ->timeout($this->timeout)
            ->get($url, ['start' => $start, 'limit' => $limit]);

        if ($response->failed()) {
            Log::error('Spire customers request failed', [
                'url'    => $url,
                'status' => $response->status(),
                'body'   => mb_substr($response->body(), 0, 1000),
            ]);
            throw new RuntimeException('Spire API request failed with status ' . $response->status() . '.');
        }

        $data = $response->json();
        if (!is_array($data)) {
            throw new RuntimeException('Spire API returned an invalid response.');
        }

        return $data;
    }

    /**
     * Fetch every customer record from Spire, following pagination.
     */
    public function getAllCustomers(): array
    {
        $records = [];
        $start   = 0;

        do {
            $page      = $this->getCustomers($start, $this->pageLimit);
            $pageItems = $page['records'] ?? [];
            $records   = array_merge($records, $pageItems);
            $start    += count($pageItems);
        } while (count($pageItems) >= $this->pageLimit && count($pageItems) > 0);

        return $records;
    }

    /**
     * Fetch communication records for a Spire customer (or the mock JSON file).
     */
    public function getCustomerCommunications(string $customerId): array
    {
        if ($this->useMock) {
            return $this->getMockCommunications();
        }

        if (empty($this->authToken)) {
            throw new RuntimeException('Spire API credentials are not configured.');
        }

        $url = "{$this->baseUrl}/companies/{$this->company}/customers/" . rawurlencode($customerId) . '/communications/';
        info('Using Spire API Endpoint', ['url' => $url]);
        try {
            $response = Http::withHeaders([
                    'Authorization' => 'Basic ' . $this->authToken,
                    'Accept'        => 'application/json',
                ])
                ->timeout($this->timeout)
                ->get($url);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Spire customer communications request failed', [
                'customer_id' => $customerId,
                'error'       => $e->getMessage(),
            ]);
            throw new RuntimeException('Spire customer communications request could not be completed.', 0, $e);
        }

        if ($response->failed()) {
            Log::error('Spire customer communications request failed', [
                'customer_id' => $customerId,
                'status'      => $response->status(),
                'body'        => mb_substr($response->body(), 0, 1000),
            ]);
            throw new RuntimeException('Spire customer communications request failed with status ' . $response->status() . '.');
        }

        $data = $response->json();
        if (!is_array($data) || !isset($data['records']) || !is_array($data['records'])) {
            throw new RuntimeException('Spire returned an invalid customer communications response.');
        }

        return array_values(array_filter($data['records'], 'is_array'));
    }

    /**
     * Sync local customer details only when the local email matches a Spire
     * customer address or contact email.
     */
    public function syncCustomerNumbers(): array
    {
        $page     = $this->getCustomers(0, 0);
        $records  = $page['records'] ?? [];
        $emailMap = $this->buildEmailMap($records);

        $stats = [
            'spire_records' => count($records),
            'updated'       => 0,
            'skipped'       => 0,
            'not_matched'   => 0,
            'username_conflicts' => 0,
        ];

        $stats['skipped'] = 0;

        if (empty($emailMap)) {
            return $stats;
        }

        User::whereNotNull('email')
            ->select([
                'id', 'username', 'email', 'customer_id', 'customerno', 'company',
                'city', 'province', 'spire_salesperson', 'spire_last_invoice',
            ])
            ->chunkById(100, function ($users) use ($emailMap, &$stats) {
                foreach ($users as $user) {
                    $email = $this->normalizeEmail($user->email);

                    if (!isset($emailMap[$email])) {
                        $stats['not_matched']++;
                        continue;
                    }

                    $spireCustomer = $emailMap[$email];
                    $customerNo = $spireCustomer['customerNo'];
                    $spireCustomerId = $spireCustomer['id'];

                    // Keep each Spire customer number and record ID unique locally.
                    $address = $spireCustomer['address'] ?? [];
                    $salesperson = trim((string) ($address['salesperson']['name'] ?? ''));
                    $lastInvoice = trim((string) ($spireCustomer['lastInvoiceDate'] ?? ''));
                    $spireName = trim((string) $spireCustomer['name']);

                    $updateData = [
                        'customer_id' => $customerNo,
                        'username' => $customerNo !== '' ? $customerNo : $user->username,
                        'customerno' => $spireCustomerId !== null && $spireCustomerId !== '' ? $spireCustomerId : $user->customerno,
                        'company' => $spireName !== '' ? $spireName : $user->company,
                        'city' => trim((string) ($address['city'] ?? '')) ?: null,
                        'province' => trim((string) ($address['provState'] ?? '')) ?: null,
                        'spire_salesperson' => $salesperson ?: null,
                        'spire_last_invoice' => $lastInvoice !== '' ? $lastInvoice : null,
                    ];

                    $usernameConflict = $customerNo !== ''
                        && User::where('username', $customerNo)->where('id', '!=', $user->id)->exists();

                    if ($usernameConflict) {
                        $updateData['username'] = $user->username;
                        $stats['username_conflicts']++;
                        Log::warning('Spire customer number conflicts with an existing username', [
                            'user_id' => $user->id,
                            'spire_customer_id' => $spireCustomerId,
                        ]);
                    }

                    $changed = false;
                    foreach ($updateData as $field => $value) {
                        if ($user->{$field} != $value) {
                            $changed = true;
                            break;
                        }
                    }

                    if (!$changed) {
                        $stats['skipped']++;
                        continue;
                    }

                    $user->fill($updateData);
                    if (!$usernameConflict && $customerNo !== '') {
                        $user->username = $customerNo;
                    }
                    $user->save();

                    $stats['updated']++;
                }
            });

        Log::info('Spire customer sync completed', $stats);

        return $stats;
    }

    /**
     * Build an [email => Spire customer] map. Primary address emails take
     * precedence over contact emails when the same email appears twice.
     */
    protected function buildEmailMap(array $records): array
    {
        $primary  = [];
        $contacts = [];

        foreach ($records as $record) {
            $customerNo = trim((string) ($record['customerNo'] ?? ''));
            if ($customerNo === '') {
                continue;
            }

            $customer = [
                'customerNo' => $customerNo,
                'id' => isset($record['id']) ? (string) $record['id'] : null,
                'name' => trim((string) ($record['name'] ?? '')),
                'address' => $record['address'] ?? [],
                'lastInvoiceDate' => $record['lastInvoiceDate'] ?? null,
            ];

            $email = $this->normalizeEmail($record['address']['email'] ?? null);
            if ($email !== '' && !isset($primary[$email])) {
                $primary[$email] = $customer;
            }

            foreach ($record['address']['contacts'] ?? [] as $contact) {
                $contactEmail = $this->normalizeEmail($contact['email'] ?? null);
                if ($contactEmail !== '' && !isset($contacts[$contactEmail])) {
                    $contacts[$contactEmail] = $customer;
                }
            }
        }

        return $primary + $contacts;
    }

    protected function normalizeEmail(?string $email): string
    {
        return strtolower(trim((string) $email));
    }

    protected function getMockCustomers(int $start, int $limit): array
    {
        if (!is_file($this->mockCustomersFile)) {
            throw new RuntimeException('Spire mock customers file not found: ' . $this->mockCustomersFile);
        }

        $data = json_decode(file_get_contents($this->mockCustomersFile), true);
        if (!is_array($data)) {
            throw new RuntimeException('Spire mock customers file contains invalid JSON.');
        }

        $all     = $data['records'] ?? [];
        $records = $limit === 0
            ? array_slice($all, $start)
            : array_slice($all, $start, $limit);

        return [
            'start'   => $start,
            'limit'   => $limit,
            'count'   => count($all),
            'records' => $records,
        ];
    }

    protected function getMockCommunications(): array
    {
        if (!is_file($this->mockCommunicationsFile)) {
            throw new RuntimeException('Spire mock communications file not found: ' . $this->mockCommunicationsFile);
        }

        $data = json_decode(file_get_contents($this->mockCommunicationsFile), true);
        if (!is_array($data) || !isset($data['records']) || !is_array($data['records'])) {
            throw new RuntimeException('Spire mock communications file contains invalid JSON.');
        }

        return array_values(array_filter($data['records'], 'is_array'));
    }
}
