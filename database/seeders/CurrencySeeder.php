<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing currencies to ensure clean state
        Currency::truncate();

        $currencies = [
            [
                'currency_name' => 'US Dollar',
                'code' => 'USD',
                'currency_symbol' => '$',
                'exchange_rate' => 1.0000,
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => true, // USD must always be default
                'description' => 'United States Dollar - Default currency (cannot be changed)',
            ],
            [
                'currency_name' => 'Euro',
                'code' => 'EUR',
                'currency_symbol' => '€',
                'exchange_rate' => 0.8500,
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => false,
                'description' => 'Euro - European Union currency',
            ],
            [
                'currency_name' => 'British Pound',
                'code' => 'GBP',
                'currency_symbol' => '£',
                'exchange_rate' => 0.7300,
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => false,
                'description' => 'British Pound Sterling',
            ],
            [
                'currency_name' => 'Canadian Dollar',
                'code' => 'CAD',
                'currency_symbol' => 'C$',
                'exchange_rate' => 1.2500,
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => false,
                'description' => 'Canadian Dollar',
            ],
            [
                'currency_name' => 'Australian Dollar',
                'code' => 'AUD',
                'currency_symbol' => 'A$',
                'exchange_rate' => 1.3500,
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => false,
                'description' => 'Australian Dollar',
            ],
            [
                'currency_name' => 'Japanese Yen',
                'code' => 'JPY',
                'currency_symbol' => '¥',
                'exchange_rate' => 110.0000,
                'decimal_numbers' => 0,
                'status' => 'active',
                'is_default' => false,
                'description' => 'Japanese Yen',
            ],
            [
                'currency_name' => 'Chinese Yuan',
                'code' => 'CNY',
                'currency_symbol' => '¥',
                'exchange_rate' => 6.4500,
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => false,
                'description' => 'Chinese Yuan Renminbi',
            ],
            [
                'currency_name' => 'Indian Rupee',
                'code' => 'INR',
                'currency_symbol' => '₹',
                'exchange_rate' => 74.5000,
                'decimal_numbers' => 2,
                'status' => 'active',
                'is_default' => false,
                'description' => 'Indian Rupee',
            ],
        ];

        foreach ($currencies as $currency) {
            Currency::create($currency);
        }
    }
}
