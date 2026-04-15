<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class TaxService
{
    protected $client;
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = $this->normalizeApiKey(config('services.taxjar.api_key'));
        $this->apiUrl = config('services.taxjar.api_url');

        // Remove trailing slash to prevent double slashes
        $this->apiUrl = rtrim($this->apiUrl, '/');
        // .env mistakes: full path or /v2 — base must be host only; client POSTs to /v2/taxes
        if (preg_match('#/v2/taxes$#i', $this->apiUrl)) {
            $this->apiUrl = preg_replace('#/v2/taxes$#i', '', $this->apiUrl);
            $this->apiUrl = rtrim($this->apiUrl, '/');
            Log::warning('TaxJar: TAXJAR_API_URL should be the API host only (not .../v2/taxes). Normalized automatically.');
        }
        if (preg_match('#/v2$#i', $this->apiUrl)) {
            $this->apiUrl = preg_replace('#/v2$#i', '', $this->apiUrl);
            Log::warning('TaxJar: TAXJAR_API_URL should be the API host only (e.g. https://api.taxjar.com), not .../v2. Normalized automatically.');
        }

        $clientConfig = [
            'base_uri' => $this->apiUrl,
            'headers' => [
                'Authorization' => $this->authorizationHeader($this->apiKey),
                'Content-Type' => 'application/json',
            ],
            'timeout' => 15,
            'connect_timeout' => 10,
            'http_errors' => true,
        ];

        if (config('services.taxjar.force_ipv4') && defined('CURL_IPRESOLVE_V4')) {
            $clientConfig['curl'] = [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            ];
        }

        $this->client = new Client($clientConfig);
    }

    /**
     * Check if the tax service is configured with valid API key
     *
     * @return bool
     */
    public function isConfigured()
    {
        return !empty($this->apiKey);
    }

    /**
     * Base URL used for TaxJar requests (after normalizing trailing /v2).
     */
    public function getResolvedApiBaseUrl(): string
    {
        return $this->apiUrl;
    }

    /**
     * Raw POST /v2/taxes exchange for debug route only (no nexus fallback, no tax_source mutation).
     *
     * @return array{request: mixed, response: mixed}
     */
    public function debugTaxesRequestResponse(array $input): array
    {
        if (empty($this->apiKey)) {
            return [
                'request' => $input,
                'response' => ['error' => 'TAXJAR_API_KEY is not set'],
            ];
        }

        $payload = null;

        try {
            $payload = $this->buildTaxPayload($input);

            if (!$payload) {
                return [
                    'request' => $input,
                    'response' => ['error' => 'buildTaxPayload returned null (unsupported country or incomplete address)'],
                ];
            }

            $response = $this->client->post('/v2/taxes', [
                'json' => $payload,
            ]);

            $responseBody = $response->getBody()->getContents();
            $decoded = json_decode($responseBody, true);

            return [
                'request' => $payload,
                'response' => $decoded !== null ? $decoded : $responseBody,
            ];
        } catch (RequestException $e) {
            $out = [
                'error' => $e->getMessage(),
            ];
            if ($e->hasResponse()) {
                $out['http_status'] = $e->getResponse()->getStatusCode();
                $raw = $e->getResponse()->getBody()->getContents();
                $decoded = json_decode($raw, true);
                $out['body'] = $decoded !== null ? $decoded : $raw;
            }

            return [
                'request' => $payload ?? $input,
                'response' => $out,
            ];
        } catch (\Exception $e) {
            return [
                'request' => $payload ?? $input,
                'response' => [
                    'error' => $e->getMessage(),
                    'type' => get_class($e),
                ],
            ];
        }
    }

    /**
     * Calculate tax for given order data
     *
     * @param array $data
     * @return array|null
     */
    public function calculateTax(array $data)
    {
        // Check if API key is configured
        if (empty($this->apiKey)) {
            Log::warning('TaxJar: API key not configured – skipping tax calculation.');
            return null;
        }

        try {
            $payload = $this->buildTaxPayload($data);

            if (!$payload) {
                Log::warning('TaxJar: buildTaxPayload returned null (unsupported country or missing address).', ['input' => $data]);
                return null;
            }

            $endpoint = rtrim($this->apiUrl, '/') . '/v2/taxes';

            Log::info('TaxJar API Request', [
                'url'     => $endpoint,
                'payload' => $payload,
            ]);

            $response = $this->client->post('/v2/taxes', [
                'json' => $payload
            ]);

            $responseBody = $response->getBody()->getContents();
            $result = json_decode($responseBody, true);

            Log::info('TaxJar API Response', [
                'url'    => $endpoint,
                'status' => $response->getStatusCode(),
                'body'   => $result,
            ]);

            $taxData = $result['tax'] ?? null;

            // Preserve TaxJar fields: tax_source (origin|destination|…), rate, taxable_amount, amount_to_collect.
            // Do not overwrite tax_source — used for display and API fidelity.

            // Fallback tax calculation when no nexus is found
            if ($taxData && empty($taxData['has_nexus'])) {
                Log::info('TaxJar: no nexus found – applying fallback tax rates.', [
                    'to_country' => $payload['to_country'] ?? null,
                    'to_state'   => $payload['to_state'] ?? null,
                ]);
                $taxData = $this->calculateFallbackTax($payload);
            }

            return $taxData;

        } catch (RequestException $e) {
            $errorContext = [
                'url'     => rtrim($this->apiUrl, '/') . '/v2/taxes',
                'payload' => $payload ?? [],
                'error'   => $e->getMessage(),
            ];

            $httpStatus = null;
            if ($e->hasResponse()) {
                $httpStatus = $e->getResponse()->getStatusCode();
                $errorContext['response_status'] = $httpStatus;
                $errorContext['response_body']   = $e->getResponse()->getBody()->getContents();
            }

            Log::error('TaxJar API RequestException', $errorContext);
            $this->logTaxJarFailureHint($e, $httpStatus);
            return null;
        } catch (\Exception $e) {
            Log::error('TaxJar API Exception', [
                'url'     => rtrim($this->apiUrl, '/') . '/v2/taxes',
                'payload' => $payload ?? [],
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            $this->logTaxJarFailureHint($e, null);
            return null;
        }
    }

    /**
     * Build tax payload from input data
     *
     * @param array $data
     * @return array|null
     */
    protected function buildTaxPayload(array $data)
    {
        $payload = [
            'from_country' => $data['from_country'] ?? 'CA', // Default to Canada
            'from_zip' => $data['from_zip'] ?? 'K1A 0B1', // Default Ottawa postal code
            'from_state' => $data['from_state'] ?? 'ON', // Default Ontario
            'from_city' => $data['from_city'] ?? 'Ottawa',
            'from_street' => $data['from_street'] ?? '123 Main St',
            'amount' => $data['amount'] ?? 0,
            'shipping' => $data['shipping'] ?? 0,
        ];

        // Handle to_address - either from address fields OR address_id
        if (isset($data['address_id'])) {

            $toAddress = $this->getAddressById($data['address_id']);
            if ($toAddress) {
                $payload['to_country'] = $toAddress['country'];
                $payload['to_zip'] = $toAddress['zipcode'];
                $payload['to_state'] = $toAddress['province'];
                $payload['to_city'] = $toAddress['city'] ?? '';
                $payload['to_street'] = $toAddress['street'] ?? '';

                // Check if country is supported after getting address
                if (!$this->isCountrySupported($toAddress['country'])) {
                    return null;
                }
            } else {
                return null;
            }
        } else {
            // Use direct address fields
            $payload['to_country'] = $data['to_country'] ?? 'US';
            $payload['to_zip'] = $data['to_zip'] ?? '';
            $payload['to_state'] = $data['to_state'] ?? '';
            $payload['to_city'] = $data['to_city'] ?? '';
            $payload['to_street'] = $data['to_street'] ?? '';

            // Check if country is supported
            if (!$this->isCountrySupported($payload['to_country'])) {
                return null;
            }
        }

        // Add nexus addresses if provided
        if (isset($data['nexus_addresses']) && is_array($data['nexus_addresses'])) {
            $payload['nexus_addresses'] = $data['nexus_addresses'];
        }

        // Add line items if provided
        if (isset($data['line_items']) && is_array($data['line_items'])) {
            $payload['line_items'] = $data['line_items'];
        }

        return $payload;
    }

    /**
     * Get address by ID
     *
     * @param int $addressId
     * @return array|null
     */
    protected function getAddressById($addressId)
    {
        $address = \App\Models\Address::with(['country', 'province'])->find($addressId);

        if ($address) {
            $addressData = [
                'country' => $this->getCountryCode($address->country),
                'zipcode' => $address->zipcode,
                'province' => $this->getProvinceCode($address->province),
                'city' => $address->city,
                'street' => trim(($address->address1 ?? '') . ' ' . ($address->address2 ?? '')),
            ];

            return $addressData;
        }

        return null;
    }

    /**
     * Get province code from province model
     *
     * @param \App\Models\Province|null $province
     * @return string
     */
    private function getProvinceCode($province)
    {
        if (!$province) {
            return '';
        }

        // Extract just the state/province code from iso_code (e.g., "FL" from "US-FL")
        $isoCode = $province->iso_code ?? '';
        if (strpos($isoCode, '-') != false) {
            return substr($isoCode, strpos($isoCode, '-') + 1);
        }

        return $isoCode;
    }

    /**
     * Get country code from country model or title
     *
     * @param \App\Models\Country|null $country
     * @return string
     */
    private function getCountryCode($country)
    {
        if (!$country) {
            return 'US';
        }

        // Only map the 5 supported countries
        $countryMap = [
            'Canada' => 'CA',
            'United States' => 'US',
            'UAE' => 'AE',
            'Mexico' => 'MX',
            'India' => 'IN',
        ];

        return $countryMap[$country->title] ?? 'US';
    }

    /**
     * Get tax rate for a location (simplified version)
     *
     * @param array $data
     * @return float|null
     */
    public function getTaxRate(array $data)
    {
        // Check if API key is configured
        if (empty($this->apiKey)) {
            return null;
        }

        $taxData = $this->calculateTax($data);

        if ($taxData && isset($taxData['rate'])) {
            return (float) $taxData['rate'];
        }

        return null;
    }

    /**
     * Get tax amount for a given amount and location
     *
     * @param float $amount
     * @param array $addressData
     * @return float|null
     */
    public function getTaxAmount($amount, array $addressData)
    {
        // Check if API key is configured
        if (empty($this->apiKey)) {
            return null;
        }

        $data = array_merge($addressData, [
            'amount' => $amount,
            'shipping' => 0,
        ]);

        $taxData = $this->calculateTax($data);

        if ($taxData && isset($taxData['amount_to_collect'])) {
            return (float) $taxData['amount_to_collect'];
        }

        return null;
    }

    /**
     * Check if country is supported for tax calculation
     *
     * @param string $countryCode
     * @return bool
     */
    private function isCountrySupported($countryCode)
    {
        return in_array(strtoupper($countryCode), $this->getSupportedCountries());
    }

    /**
     * Get list of supported countries
     *
     * @return array
     */
    private function getSupportedCountries()
    {
        return ['CA', 'US', 'AE', 'MX', 'IN'];
    }

    /**
     * Calculate fallback tax when TaxJar has no nexus
     *
     * @param array $payload
     * @return array
     */
    private function calculateFallbackTax(array $payload)
    {
        $amount = floatval($payload['amount'] ?? 0);
        $country = $payload['to_country'] ?? 'US';
        $state = $payload['to_state'] ?? '';

        // Basic tax rates for common locations
        $taxRates = [
            'US' => [
                'CA' => 0.0875,  // California (8.75%)
                'NY' => 0.08,    // New York (8%)
                'TX' => 0.0625,  // Texas (6.25%)
                'FL' => 0.06,    // Florida (6%)
                'WA' => 0.065,   // Washington (6.5%)
            ],
            'CA' => [
                'ON' => 0.13,    // Ontario (13% HST)
                'QC' => 0.14975, // Quebec (14.975%)
                'BC' => 0.12,    // British Columbia (12%)
                'AB' => 0.05,    // Alberta (5% GST)
            ],
        ];

        $rate = 0;
        if (isset($taxRates[$country][$state])) {
            $rate = $taxRates[$country][$state];
        } elseif ($country === 'US') {
            $rate = 0.07; // Default US rate (7%)
        } elseif ($country === 'CA') {
            $rate = 0.05; // Default Canada rate (5% GST)
        }

        $taxAmount = $amount * $rate;

        return [
            'amount_to_collect' => $taxAmount,
            'freight_taxable' => false,
            'has_nexus' => true, // Set to true since we're applying tax
            'order_total_amount' => $amount + ($payload['shipping'] ?? 0),
            'rate' => $rate,
            'shipping' => $payload['shipping'] ?? 0,
            'tax_source' => 'fallback',
            'taxable_amount' => $amount,
        ];
    }

    /**
     * Actionable hints for common TaxJar failures (DNS, 403 key/host mismatch).
     */
    private function logTaxJarFailureHint(\Throwable $e, ?int $httpStatus): void
    {
        $msg = $e->getMessage();

        if ($httpStatus === 403) {
            $sandbox = stripos($this->apiUrl, 'sandbox') !== false;
            Log::warning('TaxJar hint: 403 Not authorized for resource — token and host must match: (1) Production token from app.taxjar.com API Access → TAXJAR_API_URL=https://api.taxjar.com only. (2) Sandbox-only token → https://api.sandbox.taxjar.com only. Production token + sandbox host (or reverse) returns 403. Confirm account has Sales Tax API / SmartCalcs access.', [
                'taxjar_host' => $this->apiUrl,
                'using_sandbox_url' => $sandbox,
            ]);

            return;
        }

        if (stripos($msg, 'Could not resolve host') !== false || stripos($msg, 'curl error 6') !== false) {
            Log::warning('TaxJar hint: DNS failed — check network/DNS, firewall, or try the other API host (sandbox vs production) if your key only works on one.');

            return;
        }

        if ($httpStatus === 401) {
            Log::warning('TaxJar hint: 401 — copy the API token from TaxJar dashboard (Account → API Access), no extra spaces/quotes. Match host: production token + api.taxjar.com, sandbox token + api.sandbox.taxjar.com. Active subscription may be required for /v2/taxes. If Bearer fails, set TAXJAR_AUTH_STYLE=token in .env.');
        }
    }

    /**
     * Trim and strip accidental wrapping quotes from .env.
     */
    private function normalizeApiKey($key): string
    {
        if ($key === null || $key === '') {
            return '';
        }

        $key = trim((string) $key);
        if (strlen($key) >= 2 && $key[0] === '"' && substr($key, -1) === '"') {
            $key = substr($key, 1, -1);
        }

        return trim($key);
    }

    /**
     * TaxJar accepts Authorization: Bearer {token} or Token token="{token}" (see developers.taxjar.com).
     */
    private function authorizationHeader(string $apiKey): string
    {
        $style = strtolower((string) config('services.taxjar.auth_style', 'bearer'));

        if ($style === 'token') {
            return 'Token token="' . str_replace('"', '\\"', $apiKey) . '"';
        }

        return 'Bearer ' . $apiKey;
    }
}
