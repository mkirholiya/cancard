<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TaxRate;

class TaxRateSeeder extends Seeder
{
    public function run()
    {
        $taxrates = [

            // United States (Average Sales Tax example)
            [
                'name' => 'Sales Tax',
                'code' => 'US-STANDARD',
                'rate' => 7.2500,
                'country_id' => 1,
                'province_id' => null,
                'is_active' => true,
                'is_default' => true,
            ],

            // Canada
            [
                'name' => 'GST',
                'code' => 'CA-GST',
                'rate' => 5.0000,
                'country_id' => 2,
                'province_id' => null,
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'name' => 'HST',
                'code' => 'CA-HST',
                'rate' => 13.0000,
                'country_id' => 2,
                'province_id' => null,
                'is_active' => true,
                'is_default' => false,
            ],

            // Mexico
            [
                'name' => 'VAT',
                'code' => 'MX-VAT',
                'rate' => 16.0000,
                'country_id' => 3,
                'province_id' => null,
                'is_active' => true,
                'is_default' => true,
            ],

            // India
            [
                'name' => 'GST Standard',
                'code' => 'IN-GST-STD',
                'rate' => 18.0000,
                'country_id' => 4,
                'province_id' => null,
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'name' => 'GST Reduced',
                'code' => 'IN-GST-RED',
                'rate' => 5.0000,
                'country_id' => 4,
                'province_id' => null,
                'is_active' => true,
                'is_default' => false,
            ],
            [
                'name' => 'GST Zero',
                'code' => 'IN-GST-ZERO',
                'rate' => 0.0000,
                'country_id' => 4,
                'province_id' => null,
                'is_active' => true,
                'is_default' => false,
            ],

            // United Arab Emirates
            [
                'name' => 'VAT',
                'code' => 'AE-VAT',
                'rate' => 5.0000,
                'country_id' => 5,
                'province_id' => null,
                'is_active' => true,
                'is_default' => true,
            ],
        ];

        foreach ($taxrates as $taxrate) {
            TaxRate::create($taxrate);
        }
    }
}
