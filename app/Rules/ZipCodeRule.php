<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ZipCodeRule implements Rule
{
    /**
     * Country code: 1 = Canada, 2 = US
     *
     * @var int|null
     */
    private $country;

    /**
     * When shipping is same as billing, skip this validation
     *
     * @var bool
     */
    private $sameAsBilling;

    public function __construct(?int $country, $same_as_billing = null)
    {
        $this->country = $country;
        $this->sameAsBilling = in_array($same_as_billing, ['on', '1', true, 1], true);
    }

    /**
     * Determine if the validation rule passes.
     */
    public function passes($attribute, $value)
    {
        $value = trim((string) $value);

        // If same as billing, zip code is irrelevant → pass automatically
        if ($this->sameAsBilling || !$value) {
            return true;
        }

        // Fail if no country is selected
        if (!$this->country) {
            return false;
        }

        // Country-specific validation
        if ($this->country === 1) {
            // Canada: A1A 1A1
            return (bool) preg_match('/^[A-Za-z]\d[A-Za-z][ -]?\d[A-Za-z]\d$/', $value);
        }

        if ($this->country === 2) {
            // US: 12345 or 12345-6789
            return (bool) preg_match('/^\d{5}(-\d{4})?$/', $value);
        }

        // For other countries, assume 6-digit code
        return (bool) preg_match('/^\d{6}$/', $value);
    }

    /**
     * Get the validation error message.
     */
    public function message()
    {
        if ($this->country === 1) {
            return 'The post code must be a valid Canadian postal code.';
        }

        if ($this->country === 2) {
            return 'The post code must be a valid US ZIP code.';
        }

        return 'The post code must be a valid code.';
    }
}
