<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Fallback Tax Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration controls the fallback tax behavior when the primary
    | tax service (TaxJar) is unavailable or fails to calculate tax.
    |
    */

    /**
     * Fallback tax rate when tax service fails
     *
     * Set this value to enable fallback tax with the specified rate.
     * Set to null or 0 to disable fallback tax completely.
     *
     * Example values:
     * - 0.13 for 13% tax (enabled)
     * - 0.05 for 5% tax (enabled)
     * - 0 or null for disabled
     */
    'fallback_rate' => env('TAX_FALLBACK_RATE', 0.13),
];
