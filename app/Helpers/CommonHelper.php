<?php

use App\Models\Currency;
use App\Models\OrderStatus;
use App\Models\Setting;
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
     * Default display format: from config('app.date_format') - sourced from DATE_FORMAT env
     * DateTime format: from config('app.datetime_format') - sourced from DATETIME_FORMAT env
     * Form submission format: Y-m-d
     *
     * @param mixed $date
     * @param string $format - Use 'submit' for form format, 'datetime' for date+time, or custom format string
     * @return string
     */
    function formatDate($date, $format = null)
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

        // Determine format to use
        if ($format === null) {
            // Use default DATE_FORMAT from config
            $format = config('app.date_format', 'm-d-Y');
        } elseif ($format === 'submit') {
            // Form submission format
            return $dateObject->format('Y-m-d');
        } elseif ($format === 'datetime') {
            // Date+Time format from config
            $format = config('app.datetime_format', 'm-d-Y h:i A');
        }

        // Return formatted date using provided or config-based format
        return $dateObject->format($format);
    }
}

if (!function_exists('getSetting')) {
    /**
     * Read application settings from the database.
     *
     * @param string|array $key Setting key or list of keys
     * @param string|null $type Use 'float' to cast numeric values, 'array' to JSON-decode a single key
     * @param mixed $default When a single key has no row, this value is used before casting
     * @return mixed Scalar, float, decoded array (single key + type array), or key => value map (array input)
     */
    function getSetting($key, $type = null, $default = null)
    {
        $toFloat = function ($value) {
            if ($value === null || $value === '') {
                return 0.0;
            }
            return (float) $value;
        };

        if (is_array($key)) {
            $rows = Setting::whereIn('key', $key)->pluck('value', 'key')->all();
            $out = [];
            foreach ($key as $k) {
                $out[$k] = array_key_exists($k, $rows) ? $rows[$k] : null;
            }
            if ($type === 'float') {
                foreach ($out as $k => $v) {
                    $out[$k] = $toFloat($v);
                }
            }
            return $out;
        }

        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            $value = $default;
        } else {
            $value = $setting->value;
        }

        if ($type === 'float') {
            return $toFloat($value);
        }

        if ($type === 'array') {
            if ($value === null || $value === '') {
                return [];
            }
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }

        return $value;
    }
}

if (!function_exists('resolveOrderStatusFromSetting')) {
    /**
     * Read an order status code from settings and ensure it exists on order_statuses (active).
     * Falls back when the row is missing, empty, or the code is invalid/inactive.
     */
    function resolveOrderStatusFromSetting(string $settingKey, string $fallbackCode): string
    {
        $code = getSetting($settingKey, 'string', $fallbackCode);
        if ($code === null || $code === '') {
            $code = $fallbackCode;
        }

        $exists = OrderStatus::query()
            ->where('code', $code)
            ->where('is_active', true)
            ->exists();

        return $exists ? $code : $fallbackCode;
    }
}
