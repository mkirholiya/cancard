<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class GooglePlaceService
{
    protected $client;
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.google.geocode_api_key');
        $this->apiUrl = 'https://places.googleapis.com/v1';

        $this->client = new Client([
            'base_uri' => $this->apiUrl,
            'timeout' => 10,
            'headers' => [
                'Content-Type' => 'application/json',
                'X-Goog-Api-Key' => $this->apiKey
            ]
        ]);
    }

    /**
     * Get place predictions using Google Places Autocomplete API
     *
     * @param string $input
     * @return array
     */
    public function getPlacePredictions($input)
    {
        if (empty($this->apiKey)) {
            throw new \Exception('Google Places API key not configured');
        }

        try {
            $requestData = [
                'input' => $input,
                'languageCode' => 'en'
            ];

            $response = $this->client->post('/v1/places:autocomplete', [
                'json' => $requestData
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            // Convert new API format to legacy format for compatibility
            $legacyFormat = [
                'status' => 'OK',
                'predictions' => []
            ];

            if (isset($data['suggestions'])) {
                foreach ($data['suggestions'] as $suggestion) {
                    $place = $suggestion['placePrediction'] ?? [];
                    $legacyFormat['predictions'][] = [
                        'place_id' => $place['placeId'] ?? '',
                        'description' => $place['text']['text'] ?? '',
                        'structured_formatting' => [
                            'main_text' => $place['structuredFormat']['mainText']['text'] ?? '',
                            'secondary_text' => $place['structuredFormat']['secondaryText']['text'] ?? ''
                        ]
                    ];
                }
            }

            return $legacyFormat;

        } catch (RequestException $e) {
            throw new \Exception('Unable to get place predictions: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw new \Exception('Unable to get place predictions: ' . $e->getMessage());
        }
    }

    /**
     * Get place details using Google Places Details API
     *
     * @param string $placeId
     * @return array
     */
    public function getPlaceDetails($placeId)
    {
        if (empty($this->apiKey)) {
            throw new \Exception('Google Places API key not configured');
        }

        try {
            $url = $this->apiUrl . '/places/' . $placeId . '?languageCode=en';
            
            $response = $this->client->get($url, [
                'headers' => [
                    'X-Goog-FieldMask' => 'formattedAddress,addressComponents'
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            // Convert new API format to legacy format for compatibility
            $legacyFormat = [
                'status' => 'OK',
                'result' => [
                    'formatted_address' => $data['formattedAddress'] ?? '',
                    'address_components' => []
                ]
            ];

            if (isset($data['addressComponents'])) {
                foreach ($data['addressComponents'] as $component) {
                    $legacyComponent = [
                        'long_name' => $component['longText'] ?? '',
                        'short_name' => $component['shortText'] ?? '',
                        'types' => $component['types'] ?? []
                    ];
                    $legacyFormat['result']['address_components'][] = $legacyComponent;
                }
            }

            return $legacyFormat;

        } catch (RequestException $e) {
            throw new \Exception('Unable to get place details: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw new \Exception('Unable to get place details: ' . $e->getMessage());
        }
    }

    /**
     * Parse place details response to extract address components
     *
     * @param array $placeData
     * @return array
     */
    public function parsePlaceDetails($placeData)
    {
        if (!isset($placeData['result']) || empty($placeData['result'])) {
            return [];
        }

        $result = $placeData['result'];
        $components = [];

        foreach ($result['address_components'] as $component) {
            $types = $component['types'] ?? [];

            // Handle different types from Google Places API (New)
            if (in_array('street_number', $types)) {
                $components['street_number'] = $component['long_name'] ?? $component['longText'] ?? '';
            }
            if (in_array('route', $types)) {
                $components['route'] = $component['long_name'] ?? $component['longText'] ?? '';
            }
            if (in_array('locality', $types) || in_array('postal_town', $types)) {
                $components['city'] = $component['long_name'] ?? $component['longText'] ?? '';
            }
            if (in_array('administrative_area_level_1', $types)) {
                $components['state'] = $component['long_name'] ?? $component['longText'] ?? '';
                $components['state_code'] = $component['short_name'] ?? $component['shortText'] ?? '';
            }
            if (in_array('administrative_area_level_2', $types)) {
                // This might be a district or county, use it as city if city not found
                if (!isset($components['city'])) {
                    $components['city'] = $component['long_name'] ?? $component['longText'] ?? '';
                }
            }
            if (in_array('administrative_area_level_3', $types)) {
                // This might be a sub-district, use it as city if city not found
                if (!isset($components['city'])) {
                    $components['city'] = $component['long_name'] ?? $component['longText'] ?? '';
                }
            }
            if (in_array('country', $types)) {
                $components['country'] = $component['long_name'] ?? $component['longText'] ?? '';
                $components['country_code'] = $component['short_name'] ?? $component['shortText'] ?? '';
            }
            if (in_array('postal_code', $types)) {
                $components['postal_code'] = $component['long_name'] ?? $component['longText'] ?? '';
            }
        }

        // For streetaddress1, keep it empty (user wants full address in streetaddress2)
        $streetaddress1 = '';

        // For streetaddress2, use the full formatted address (minus city, state, country, postal code)
        $streetaddress2 = '';

        if (isset($result['formatted_address'])) {
            $formattedAddress = $result['formatted_address'];

            // Remove city, state, postal code, and country from the end
            $partsToRemove = [
                $components['city'] ?? '',
                $components['state'] ?? '',
                $components['postal_code'] ?? '',
                $components['country'] ?? ''
            ];

            $streetaddress2 = $formattedAddress;

            foreach ($partsToRemove as $part) {
                if (!empty($part)) {
                    $streetaddress2 = str_replace(', ' . $part, '', $streetaddress2);
                    $streetaddress2 = str_replace($part, '', $streetaddress2);
                }
            }

            // Clean up any remaining commas and spaces
            $streetaddress2 = trim($streetaddress2, ', ');
            $streetaddress2 = preg_replace('/,\s*,/', ', ', $streetaddress2);
            $streetaddress2 = trim($streetaddress2);
        }

        // Get country and province IDs
        $countryId = null;
        $provinceId = null;

        if (isset($components['country_code'])) {
            $countryId = $this->getCountryIdFromCode($components['country_code']);
        }

        if ($countryId && isset($components['state_code'])) {
            $provinceId = $this->getProvinceIdFromCode($components['state_code'], $countryId);
        }

        // Return only the required fields
        return [
            'streetaddress1' => $streetaddress1,
            'streetaddress2' => $streetaddress2,
            'country_id' => $countryId,
            'province_id' => $provinceId,
            'city' => $components['city'] ?? '',
            'postcode' => $components['postal_code'] ?? ''
        ];
    }

    /**
     * Get country ID from country code
     *
     * @param string $countryCode
     * @return int|null
     */
    public function getCountryIdFromCode($countryCode)
    {
        $country = \App\Models\Country::where('iso_code', strtoupper($countryCode))->first();
        return $country ? $country->id : null;
    }

    /**
     * Get province ID from province code and country
     *
     * @param string $provinceCode
     * @param int $countryId
     * @return int|null
     */
    public function getProvinceIdFromCode($provinceCode, $countryId)
    {
        // First try with the exact code (could be full ISO like "IN-MP" or short like "MP")
        $province = \App\Models\Province::where('iso_code', strtoupper($provinceCode))
            ->where('country_id', $countryId)
            ->first();

        if ($province) {
            return $province->id;
        }

        // If not found and it's a short code (like "MP"), try to construct full ISO
        if (strlen($provinceCode) <= 3) {
            // Get country code to construct full ISO
            $country = \App\Models\Country::find($countryId);
            if ($country && !empty($country->iso_code)) {
                $fullIsoCode = strtoupper($country->iso_code) . '-' . strtoupper($provinceCode);
                $province = \App\Models\Province::where('iso_code', $fullIsoCode)
                    ->where('country_id', $countryId)
                    ->first();
                
                if ($province) {
                    return $province->id;
                }
            }
        }

        // Try partial match for short codes
        if (strlen($provinceCode) <= 3) {
            $province = \App\Models\Province::where('iso_code', 'LIKE', '%' . strtoupper($provinceCode))
                ->where('country_id', $countryId)
                ->first();
            
            if ($province) {
                return $province->id;
            }
        }

        return null;
    }
}
