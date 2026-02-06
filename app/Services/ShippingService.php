<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class ShippingService
{
    protected $client;
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.shipengine.api_key');
        $this->apiUrl = config('services.shipengine.api_url');
        $this->apiUrl = rtrim($this->apiUrl, '/');

        $this->client = new Client([
            'base_uri' => $this->apiUrl,
            'headers' => [
                'API-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'timeout' => 10,
        ]);
    }

    /**
     * Get shipping origin address based on destination country
     *
     * @param string $destinationCountry
     * @return array
     */
    public function getShippingOriginAddress($destinationCountry)
    {
        $origins = config('shipping.origins');
        $defaultOrigin = config('shipping.default_origin', 'CA');

        // Use destination country as origin if configured, otherwise use default
        $originKey = isset($origins[$destinationCountry]) ? $destinationCountry : $defaultOrigin;

        return $origins[$originKey];
    }

    /**
     * Get shipping rates for a shipment
     *
     * @param array $shipmentData
     * @return array
     */
    public function getShippingRates(array $shipmentData)
    {
        // Check if API key is configured
        if (empty($this->apiKey)) {
            throw new \Exception('ShipEngine API key not configured');
        }

        try {
            // Check if this is international shipping

            // Wrap shipment data according to ShipEngine API format
            $requestData = [
                'shipment' => $shipmentData,
                'rate_options' => [
                    'carrier_ids' => $shipmentData['carrier_ids'],
                    'service_codes' => null,
                    'package_types' => [],
                    'calculate_tax_amount' => false,
                    'preferred_currency' => 'usd',
                    'is_return' => null,
                    'rate_type' => 'check',
                    'display_schemes' => []
                ]
            ];

            $response = $this->client->post('/v1/rates', [
                'json' => $requestData
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            // Combine valid and invalid rates for display
            $allRates = array_merge(
                $data['rate_response']['rates'] ?? [],
                $data['rate_response']['invalid_rates'] ?? []
            );

            return [
                'rate_response' => [
                    'rates' => $allRates, // Return all rates (valid + invalid)
                    'invalid_rates' => [], // Clear invalid rates since they're now included in rates
                ] + $data['rate_response']
            ];

        } catch (RequestException $e) {
            $errorDetails = [
                'error_message' => $e->getMessage(),
                'shipment_data' => $requestData,
                'api_key_set' => !empty($this->apiKey),
                'timestamp' => now()->toISOString()
            ];

            if ($e->hasResponse()) {
                $responseBody = $e->getResponse()->getBody()->getContents();
                $errorDetails['response_status'] = $e->getResponse()->getStatusCode();
                $errorDetails['response_body'] = $responseBody;

                // Try to parse response body as JSON for better logging
                try {
                    $decodedResponse = json_decode($responseBody, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $errorDetails['parsed_response'] = $decodedResponse;
                    }
                } catch (\Exception $jsonException) {
                    // Keep raw response if JSON parsing fails
                }
            }

            throw new \Exception('Unable to get shipping rates: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw new \Exception('Unable to get shipping rates: ' . $e->getMessage());
        }
    }

    /**
     * Create shipment data for ShipEngine API
     *
     * @param array $fromAddress
     * @param array $toAddress
     * @param array $packages
     * @return array
     */
    public function createShipmentData(array $fromAddress, array $toAddress, array $packages)
    {
        $carrierIds = config('services.shipengine.carrier_ids', []);

        // If no carrier IDs are configured, throw an exception
        if (empty($carrierIds)) {
            throw new \Exception('ShipEngine carrier IDs not configured. Please add SHIPENGINE_CARRIER_IDS to your .env file.');
        }

        return [
            'carrier_ids' => $carrierIds,
            'service_codes' => null,
            'ship_from' => $fromAddress,
            'ship_to' => $toAddress,
            'packages' => $packages,
            'confirmation' => 'delivery',
            'address_residential_indicator' => 'no'
        ];
    }

    /**
     * Format address for ShipEngine API
     *
     * @param object $address
     * @return array
     */
    public function formatAddress($address)
    {
        return [
            'name' => trim(($address->firstname ?? '') . ' ' . ($address->lastname ?? '')) ?: 'Customer',
            'phone' => $address->phone ?? '',
            'address_line1' => $address->address1 ?? '',
            'address_line2' => $address->address2 ?? '',
            'city_locality' => $address->city ?? '',
            'state_province' => $address->state ?? '',
            'postal_code' => $address->postcode ?? $address->zipcode ?? '',
            'country_code' => $address->country ?? ''
        ];
    }

    /**
     * Create packages from cart items
     *
     * @param array $cartItems
     * @return array
     */
    public function createPackagesFromCart(array $cartItems)
    {
        $dimensions = $this->calculatePackageDimensions($cartItems);

        return [
            [
                'weight' => [
                    'value' => max($dimensions['weight'], 0.1), // Use calculated weight, minimum 0.1 lb
                    'unit' => 'pound'
                ],
                'dimensions' => [
                    'length' => $dimensions['length'],
                    'width' => $dimensions['width'],
                    'height' => $dimensions['height'],
                    'unit' => 'inch'
                ]
            ]
        ];
    }

    /**
     * Calculate package dimensions based on cart items
     *
     * @param array $cartItems
     * @return array
     */
    protected function calculatePackageDimensions(array $cartItems)
    {
        $totalVolume = 0;
        $totalWeight = 0;
        $maxDimensions = ['length' => 0, 'width' => 0, 'height' => 0];

        foreach ($cartItems as $item) {
            // Handle both object and array formats
            $product = null;
            $qty = 1;

            if (is_object($item)) {
                $product = $item->product ?? null;
                $qty = $item->qty ?? 1;
            } elseif (is_array($item)) {
                $product = $item['product'] ?? null;
                $qty = $item['qty'] ?? 1;
            }

            if (!$product) {
                // Use default dimensions if product is not available (in inches)
                $defaultLength = 4; // inches
                $defaultWidth = 4; // inches
                $defaultHeight = 4; // inches
                $defaultWeight = 500; // grams

                $totalVolume += ($defaultLength * $defaultWidth * $defaultHeight) * $qty;
                $totalWeight += $defaultWeight * $qty;

                $maxDimensions['length'] = max($maxDimensions['length'], $defaultLength);
                $maxDimensions['width'] = max($maxDimensions['width'], $defaultWidth);
                $maxDimensions['height'] = max($maxDimensions['height'], $defaultHeight);
                continue;
            }

            // Get product dimensions in inches and weight in grams
            $length = $product->length ?? 4;
            $width = $product->width ?? 4;
            $height = $product->height ?? 4;
            $weight = $product->weight ?? 500;

            // Calculate volume for this item (cubic inches)
            $itemVolume = ($length * $width * $height) * $qty;
            $totalVolume += $itemVolume;

            // Add to total weight (grams)
            $totalWeight += $weight * $qty;

            // Track maximum dimensions
            $maxDimensions['length'] = max($maxDimensions['length'], $length);
            $maxDimensions['width'] = max($maxDimensions['width'], $width);
            $maxDimensions['height'] = max($maxDimensions['height'], $height);
        }

        // Convert total weight from grams to pounds (1 gram = 0.00220462 pounds)
        $totalWeightInPounds = $totalWeight * 0.00220462;

        // Use dimensions directly since they're already in inches
        $lengthInInches = $maxDimensions['length'];
        $widthInInches = $maxDimensions['width'];
        $heightInInches = $maxDimensions['height'];

        // Ensure minimum dimensions for shipping
        $lengthInInches = max($lengthInInches, 6);
        $widthInInches = max($widthInInches, 4);
        $heightInInches = max($heightInInches, 3);

        return [
            'length' => round($lengthInInches, 2),
            'width' => round($widthInInches, 2),
            'height' => round($heightInInches, 2),
            'weight' => $totalWeightInPounds
        ];
    }
}
