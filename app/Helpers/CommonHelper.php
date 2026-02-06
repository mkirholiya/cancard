<?php

use App\Models\Currency;
use App\Http\Controllers\Frontend\CurrencyController;

if (!function_exists('formatAmount')) {
    /**
     * Format amount with optional currency symbol and comma separation for two decimal places
     *
     * @param float $amount
     * @param string $symbol
     * @param bool $convertCurrency
     * @return string
     */
    function formatAmount($amount, $symbol = '$', $convertCurrency = true)
    {
        if ($convertCurrency) {
            $currency = CurrencyController::getCurrentCurrency();
            $convertedAmount = $amount * $currency->exchange_rate;
            return $currency->currency_symbol . number_format($convertedAmount, $currency->decimal_numbers, '.', ',');
        }

        return $symbol . number_format($amount, 2, '.', ',');
    }
}

if (!function_exists('getCurrentCurrency')) {
    /**
     * Get current currency for the user
     *
     * @return Currency
     */
    function getCurrentCurrency()
    {
        return CurrencyController::getCurrentCurrency();
    }
}

if (!function_exists('convertAmount')) {
    /**
     * Convert amount to current currency without formatting
     *
     * @param float $amount
     * @return float
     */
    function convertAmount($amount)
    {
        $currency = getCurrentCurrency();
        return $amount * $currency->exchange_rate;
    }
}

if (!function_exists('formatDate')) {
    /**
     * Format date according to specified format
     * Default display format: m-d-Y
     * Form submission format: Y-m-d
     *
     * @param mixed $date
     * @param string $format
     * @return string
     */
    function formatDate($date, $format = 'm-d-Y')
    {
        if (empty($date)) {
            return '';
        }

        $dateObject = null;

        // Handle different date input types
        if (is_string($date)) {
            $dateObject = \Carbon\Carbon::parse($date);
        } elseif ($date instanceof \Carbon\Carbon) {
            $dateObject = $date;
        } elseif ($date instanceof \DateTime) {
            $dateObject = \Carbon\Carbon::instance($date);
        } else {
            return '';
        }

        // Return format based on type
        switch ($format) {
            case 'submit':
                return $dateObject->format('Y-m-d');
            default:
                return $dateObject->format($format);
        }
    }
}
