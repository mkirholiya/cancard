# Checkout Page APIs Documentation

This document outlines all the APIs used on the checkout page, including their methods, hostnames, and payloads.

## Table of Contents

1. [Google Places Autocomplete API](#google-places-autocomplete-api)
2. [TaxJar Tax Calculation API](#taxjar-tax-calculation-api)
3. [ShipEngine Shipping API](#shipengine-shipping-api)
4. [Internal Checkout APIs](#internal-checkout-apis)

---

## Google Places Autocomplete API

### 1. Place Autocomplete
Used for address autocomplete functionality in billing and shipping address forms.

**Method:** `POST`  
**Hostname:** `https://places.googleapis.com`  
**Endpoint:** `/v1/places:autocomplete`

**Headers:**
```json
{
    "Content-Type": "application/json",
    "X-Goog-Api-Key": "YOUR_GOOGLE_API_KEY"
}
```

**Payload:**
```json
{
    "input": "1600 Amphitheatre Parkway",
    "languageCode": "en"
}
```

**Response Format:**
```json
{
    "status": "OK",
    "predictions": [
        {
            "place_id": "ChIJ2eUge_6jwokRvLpdFZs5LxM",
            "description": "1600 Amphitheatre Parkway, Mountain View, CA, USA",
            "structured_formatting": {
                "main_text": "1600 Amphitheatre Parkway",
                "secondary_text": "Mountain View, CA, USA"
            }
        }
    ]
}
```

### 2. Place Details
Used to get detailed address information from a selected place.

**Method:** `GET`  
**Hostname:** `https://places.googleapis.com`  
**Endpoint:** `/places/{placeId}?languageCode=en`

**Headers:**
```json
{
    "X-Goog-FieldMask": "formattedAddress,addressComponents"
}
```

**Response Format:**
```json
{
    "status": "OK",
    "result": {
        "formatted_address": "1600 Amphitheatre Parkway, Mountain View, CA 94043, USA",
        "address_components": [
            {
                "long_name": "1600",
                "short_name": "1600",
                "types": ["street_number"]
            },
            {
                "long_name": "Amphitheatre Parkway",
                "short_name": "Amphitheatre Pkwy",
                "types": ["route"]
            }
        ]
    }
}
```

---

## TaxJar Tax Calculation API

### Tax Calculation
Used to calculate sales tax based on shipping address and order amount.

**Method:** `POST`  
**Hostname:** `https://api.taxjar.com`  
**Endpoint:** `/v2/taxes`

**Headers:**
```json
{
    "Authorization": "Bearer YOUR_TAXJAR_API_KEY",
    "Content-Type": "application/json"
}
```

**Payload:**
```json
{
    "from_country": "CA",
    "from_zip": "K1A 0B1",
    "from_state": "ON",
    "from_city": "Ottawa",
    "from_street": "123 Main St",
    "to_country": "US",
    "to_zip": "94043",
    "to_state": "CA",
    "to_city": "Mountain View",
    "to_street": "1600 Amphitheatre Parkway",
    "amount": 100.00,
    "shipping": 15.00,
    "line_items": [
        {
            "id": "1",
            "quantity": 1,
            "unit_price": 100.00,
            "product_tax_code": "20010"
        }
    ]
}
```

**Response Format:**
```json
{
    "tax": {
        "order_total_amount": 115.00,
        "shipping": 15.00,
        "taxable_amount": 100.00,
        "amount_to_collect": 8.25,
        "rate": 0.0825,
        "has_nexus": true,
        "freight_taxable": false,
        "tax_source": "destination",
        "breakdown": {
            "taxable_amount": 100.00,
            "tax_collectable": 8.25,
            "combined_tax_rate": 0.0825,
            "state_taxable_amount": 100.00,
            "state_tax_rate": 0.0625,
            "state_tax_collectable": 6.25,
            "county_taxable_amount": 100.00,
            "county_tax_rate": 0.01,
            "county_tax_collectable": 1.00,
            "city_taxable_amount": 0.00,
            "city_tax_rate": 0.0,
            "city_tax_collectable": 0.00,
            "special_district_taxable_amount": 100.00,
            "special_tax_rate": 0.01,
            "special_district_tax_collectable": 1.00,
            "line_items": [
                {
                    "id": "1",
                    "taxable_amount": 100.00,
                    "tax_collectable": 8.25,
                    "combined_tax_rate": 0.0825,
                    "state_taxable_amount": 100.00,
                    "state_sales_tax_rate": 0.0625,
                    "state_amount": 6.25,
                    "county_taxable_amount": 100.00,
                    "county_tax_rate": 0.01,
                    "county_amount": 1.00,
                    "city_taxable_amount": 0.00,
                    "city_tax_rate": 0.0,
                    "city_amount": 0.00,
                    "special_district_taxable_amount": 100.00,
                    "special_tax_rate": 0.01,
                    "special_district_amount": 1.00
                }
            ]
        }
    }
}
```

**Supported Countries:** CA, US, AE, MX, IN

---

## ShipEngine Shipping API

### Shipping Rates Calculation
Used to calculate real-time shipping rates based on package dimensions and destination.

**Method:** `POST`  
**Hostname:** `https://api.shipengine.com`  
**Endpoint:** `/v1/rates`

**Headers:**
```json
{
    "API-Key": "YOUR_SHIPENGINE_API_KEY",
    "Content-Type": "application/json"
}
```

**Payload:**
```json
{
    "shipment": {
        "carrier_ids": ["se-123456"],
        "service_codes": null,
        "ship_from": {
            "name": "Sender Name",
            "phone": "555-555-5555",
            "address_line1": "123 Main St",
            "address_line2": "Suite 100",
            "city_locality": "Ottawa",
            "state_province": "ON",
            "postal_code": "K1A 0B1",
            "country_code": "CA"
        },
        "ship_to": {
            "name": "Recipient Name",
            "phone": "555-555-5555",
            "address_line1": "1600 Amphitheatre Parkway",
            "city_locality": "Mountain View",
            "state_province": "CA",
            "postal_code": "94043",
            "country_code": "US"
        },
        "packages": [
            {
                "weight": {
                    "value": 2.5,
                    "unit": "pound"
                },
                "dimensions": {
                    "length": 10.0,
                    "width": 8.0,
                    "height": 6.0,
                    "unit": "inch"
                }
            }
        ],
        "confirmation": "delivery",
        "address_residential_indicator": "no"
    },
    "rate_options": {
        "carrier_ids": ["se-123456"],
        "service_codes": null,
        "package_types": [],
        "calculate_tax_amount": false,
        "preferred_currency": "usd",
        "is_return": null,
        "rate_type": "check",
        "display_schemes": []
    }
}
```

**Response Format:**
```json
{
    "rate_response": {
        "rates": [
            {
                "rate_id": "se-1234567",
                "carrier_name": "UPS",
                "service_type": "UPS Ground",
                "service_code": "ups_ground",
                "shipping_amount": {
                    "currency": "USD",
                    "amount": 12.50
                },
                "delivery_days": 3,
                "package_type": "package",
                "carrier_friendly_name": "UPS",
                "service_friendly_name": "UPS Ground",
                "estimated_delivery_date": "2024-01-15T00:00:00Z",
                "ship_date": "2024-01-12T00:00:00Z"
            }
        ],
        "invalid_rates": []
    }
}
```

---

## Internal Checkout APIs

### 1. Place Predictions (Google Places Wrapper)
**Method:** `POST`  
**Hostname:** `{your-domain}`  
**Endpoint:** `/checkout/place-predictions`

**Headers:**
```json
{
    "Content-Type": "application/json",
    "X-CSRF-TOKEN": "csrf_token_here"
}
```

**Payload:**
```json
{
    "input": "1600 Amphitheatre Parkway"
}
```

### 2. Place Details (Google Places Wrapper)
**Method:** `POST`  
**Hostname:** `{your-domain}`  
**Endpoint:** `/checkout/place-details`

**Headers:**
```json
{
    "Content-Type": "application/json",
    "X-CSRF-TOKEN": "csrf_token_here"
}
```

**Payload:**
```json
{
    "place_id": "ChIJ2eUge_6jwokRvLpdFZs5LxM"
}
```

### 3. Tax Calculation (TaxJar Wrapper)
**Method:** `POST`  
**Hostname:** `{your-domain}`  
**Endpoint:** `/tax/calculate`

**Headers:**
```json
{
    "Content-Type": "application/json",
    "X-CSRF-TOKEN": "csrf_token_here"
}
```

**Payload:**
```json
{
    "_token": "csrf_token_here",
    "amount": 100.00,
    "shipping": 15.00,
    "to_country": "US",
    "to_zip": "94043",
    "to_state": "CA",
    "to_city": "Mountain View",
    "to_street": "1600 Amphitheatre Parkway"
}
```

**Alternative Payload (using address_id):**
```json
{
    "_token": "csrf_token_here",
    "amount": 100.00,
    "shipping": 15.00,
    "address_id": 123
}
```

### 4. Shipping Rates (ShipEngine Wrapper)
**Method:** `POST`  
**Hostname:** `{your-domain}`  
**Endpoint:** `/checkout/shipping-rates`

**Headers:**
```json
{
    "Content-Type": "application/json",
    "X-CSRF-TOKEN": "csrf_token_here"
}
```

**Payload (using address_id):**
```json
{
    "_token": "csrf_token_here",
    "shipping_address_id": 123,
    "same_as_billing": false
}
```

**Payload (using form fields):**
```json
{
    "_token": "csrf_token_here",
    "sfirstname": "John",
    "slastname": "Doe",
    "sstreetaddress1": "1600",
    "sstreetaddress2": "Amphitheatre Parkway",
    "scity": "Mountain View",
    "spostcode": "94043",
    "scountry_id": 1,
    "sprovince_id": 12,
    "same_as_billing": false
}
```

### 5. Store Order
**Method:** `POST`  
**Hostname:** `{your-domain}`  
**Endpoint:** `/checkout/store`

**Headers:**
```json
{
    "Content-Type": "multipart/form-data",
    "X-CSRF-TOKEN": "csrf_token_here"
}
```

**Payload (simplified):**
```json
{
    "_token": "csrf_token_here",
    "bfirstname": "John",
    "blastname": "Doe",
    "bstreetaddress1": "1600 Amphitheatre Parkway",
    "bcity": "Mountain View",
    "bpostcode": "94043",
    "bcountry_id": 1,
    "bprovince_id": 12,
    "same_as_billing": true,
    "payment_type": "Purchase Order",
    "purchaseno": "PO123456",
    "ordernotes": "Special delivery instructions",
    "acceptance": true
}
```

---

## API Configuration Requirements

### Environment Variables
```env
# Google Places API
GOOGLE_GEOCODE_API_KEY=your_google_places_api_key

# TaxJar API
TAXJAR_API_KEY=your_taxjar_api_key
TAXJAR_API_URL=https://api.taxjar.com

# ShipEngine API
SHIPENGINE_API_KEY=your_shipengine_api_key
SHIPENGINE_API_URL=https://api.shipengine.com
SHIPENGINE_CARRIER_IDS=se-123456,se-789012

# Stripe (for online payments)
STRIPE_KEY=pk_test_your_stripe_publishable_key
STRIPE_SECRET=sk_test_your_stripe_secret_key
```

### Configuration Files

#### Shipping Origins (config/shipping.php)
```php
'origins' => [
    'CA' => [
        'name' => 'Canadian Warehouse',
        'phone' => '555-555-5555',
        'address_line1' => '123 Main St',
        'city_locality' => 'Ottawa',
        'state_province' => 'ON',
        'postal_code' => 'K1A 0B1',
        'country_code' => 'CA'
    ],
    'US' => [
        'name' => 'US Warehouse',
        'phone' => '555-555-5555',
        'address_line1' => '456 Market St',
        'city_locality' => 'San Francisco',
        'state_province' => 'CA',
        'postal_code' => '94105',
        'country_code' => 'US'
    ]
],
'default_origin' => 'CA'
```

---

## Error Handling

### Common Error Responses

**Google Places API Errors:**
```json
{
    "error": "Unable to get place predictions: API_KEY_INVALID"
}
```

**TaxJar API Errors:**
```json
{
    "tax_amount": 0,
    "tax_rate": 0,
    "message": "Tax calculation not available"
}
```

**ShipEngine API Errors:**
```json
{
    "success": false,
    "message": "Unable to calculate shipping rates: Invalid carrier ID"
}
```

**Internal API Errors:**
```json
{
    "success": false,
    "message": "Shipping rates are still being calculated. Please wait and try again.",
    "error_type": "shipping_not_calculated"
}
```

---

## Rate Limits and Best Practices

1. **Google Places API:** 100 requests per second per project
2. **TaxJar API:** 100 requests per second (sandbox), 500 requests per second (production)
3. **ShipEngine API:** 40 requests per second per API key

### Best Practices:
- Implement client-side debouncing for autocomplete (300ms delay)
- Cache tax calculations for identical addresses
- Store shipping rates in session to avoid recalculation
- Use fallback shipping rates when external APIs are unavailable
- Implement proper error handling and user feedback

---

## Security Considerations

1. Never expose API keys in frontend code
2. Use CSRF tokens for all internal API calls
3. Validate all user inputs on the server side
4. Implement rate limiting on internal endpoints
5. Log API calls for debugging and monitoring
6. Use HTTPS for all API communications

---

## Testing

### Test API Keys
Use sandbox/test API keys during development:
- Google Places: Use test API key from Google Cloud Console
- TaxJar: Use sandbox API key (ends with `_test`)
- ShipEngine: Use sandbox environment API key

### Mock Responses
Implement mock responses for testing without hitting actual APIs:
```javascript
// Mock Google Places response
const mockPlacePredictions = {
    status: 'OK',
    predictions: [
        {
            place_id: 'test_place_id',
            description: '123 Test St, Test City, TS 12345',
            structured_formatting: {
                main_text: '123 Test St',
                secondary_text: 'Test City, TS 12345'
            }
        }
    ]
};
```

---

## Support and Documentation

- [Google Places API Documentation](https://developers.google.com/maps/documentation/places/web-service)
- [TaxJar API Documentation](https://developers.taxjar.com/api/reference/)
- [ShipEngine API Documentation](https://www.shipengine.com/docs/reference)

For issues with the checkout page APIs, contact the development team with:
1. API endpoint and method
2. Request payload
3. Response received
4. Error messages (if any)
5. Browser console errors
6. Server logs (if available)
