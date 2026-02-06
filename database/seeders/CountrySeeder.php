<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $countries = [
            [
                'title' => 'Canada',
                'phonecode' => '1',
                'status' => 'active',
                'iso_code' => 'CA',
            ],
            [
                'title' => 'USA',
                'phonecode' => '1',
                'status' => 'active',
                'iso_code' => 'US',
            ],
            [
                'title' => 'Mexico',
                'phonecode' => '52',
                'status' => 'inactive',
                'iso_code' => 'MX',
            ],
            [
                'title' => 'India',
                'phonecode' => '91',
                'status' => 'inactive',
                'iso_code' => 'IN',
            ],
            [
                'title' => 'UAE',
                'phonecode' => '971',
                'status' => 'inactive',
                'iso_code' => 'AE',
            ]
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}
