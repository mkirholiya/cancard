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
        $this->apiKey = config('services.taxjar.api_key');
        $this->apiUrl = config('services.taxjar.api_url');

        // Remove trailing slash to prevent double slashes
        $this->apiUrl = rtrim($this->apiUrl, '/');

        $this->client = new Client([
            'base_uri' => $this->apiUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'timeout' => 10,
        ]);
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

            // Fallback tax calculation when no nexus is found
            if ($taxData && !$taxData['has_nexus']) {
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

            if ($e->hasResponse()) {
                $errorContext['response_status'] = $e->getResponse()->getStatusCode();
                $errorContext['response_body']   = $e->getResponse()->getBody()->getContents();
            }

            Log::error('TaxJar API RequestException', $errorContext);
            return null;
        } catch (\Exception $e) {
            Log::error('TaxJar API Exception', [
                'url'     => rtrim($this->apiUrl, '/') . '/v2/taxes',
                'payload' => $payload ?? [],
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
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
}
