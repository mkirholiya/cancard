<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shipping Origin Addresses
    |--------------------------------------------------------------------------
    |
    | These are the origin addresses used for shipping calculations.
    | The appropriate address will be selected based on the destination country.
    |
    */

    'origins' => [
        'CA' => [
            'name' => 'Head Office',
            'address_line1' => '90 Nolan Ct #14',
            'city_locality' => 'Markham',
            'state_province' => 'ON',
            'postal_code' => 'L3R 4L9',
            'country_code' => 'CA',
            'phone' => '555-555-5555'
        ],
        'US' => [
            'name' => 'US Office',
            'address_line1' => '1350 Avenue of the Americas, FL 2',
            'city_locality' => 'New York',
            'state_province' => 'NY',
            'postal_code' => '10019',
            'country_code' => 'US',
            'phone' => '555-555-5555'
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Origin
    |--------------------------------------------------------------------------
    |
    | This is the default origin address to use when no specific country
    | origin is configured. Defaults to Canada.
    |
    */
    'default_origin' => 'CA',

    /*
    |--------------------------------------------------------------------------
    | Shipping Rate Multiplier
    |--------------------------------------------------------------------------
    |
    | Multiplier applied to ShipEngine rate responses to equalize carrier
    | quotes with actual real-world shipping costs.
    |
    */
    'rate_multiplier' => (float) env('SHIPPING_RATE_MULTIPLIER', 1.0),
];
