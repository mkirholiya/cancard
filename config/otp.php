<?php

return [
    // minutes
    'expiry' => env('OTP_EXPIRY', 10),

    // attempts
    'maxAttempts' => env('OTP_MAX_ATTEMPTS', 3),

    // day
    'lockDays' => env('OTP_LOCK_DAYS', 1),

    // seconds
    'resendafter' => env('OTP_RESEND_AFTER', 60),
];
