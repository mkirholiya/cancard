<?php

namespace App\Services;

use App\Notifications\OtpVerificationNotification;
use App\Notifications\RegistrationOtpNotification;
use App\Services\PlivoService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class OtpService
{
    private PlivoService $plivoService;
    private int $otpExpiry;
    private int $maxAttempts;
    private int $lockDays;
    private int $resendCooldown;

    public function __construct(PlivoService $plivoService)
    {
        $this->plivoService   = $plivoService;
        $this->otpExpiry      = (int) config('otp.expiry', 10);        // minutes
        $this->maxAttempts    = (int) config('otp.maxAttempts', 3);    // max failed attempts
        $this->lockDays       = (int) config('otp.lockDays', 1);       // days locked
        $this->resendCooldown = (int) config('otp.resendafter', 60);   // seconds between resends
    }

    /**
     * Generate and dispatch a one-time verification passcode.
     *
     * @param Request $request
     * @param string $type ('email' or 'mobile')
     * @return array
     * @throws Exception
     */
    public function sendOTP(Request $request, string $type = 'email'): array
    {
        if (!in_array($type, ['email', 'mobile'], true)) {
            throw new Exception("Invalid request type.");
        }

        $rawTarget = ($type === 'mobile') ? $request->phone_number : $request->email;
        if (empty($rawTarget)) {
            throw new Exception("Please provide " . ($type === 'mobile' ? 'phone number' : 'email') . ".");
        }

        $target = $this->normalizeTarget((string) $rawTarget, $type);

        if ($type === 'email') {
            if (!filter_var($target, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Please provide a valid email address.");
            }

            if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true) && !app()->environment(['local', 'testing'])) {
                $domain = substr(strrchr($target, "@"), 1);
                $blockedDomains = (array) config('disposable_emails', []);

                foreach ($blockedDomains as $blockedDomain) {
                    if ($domain && str_ends_with(strtolower($domain), strtolower($blockedDomain))) {
                        throw new Exception("Disposable email addresses are not allowed.");
                    }
                }
            }

            if ($request->input('purpose') === 'registration') {
                if (\App\Models\User::withTrashed()->where('email', $target)->exists()) {
                    throw new Exception("Email already registered, try reset password if you forgot your password.");
                }
            }
        }

        $key = $this->cacheKey($target, $type);
        $data = Cache::get($key, []);

        if (!empty($data['locked_until']) && now()->lt($data['locked_until'])) {
            throw new Exception("Too many attempts. Try again after {$this->formatDuration($data['locked_until'])}.");
        }

        if (!empty($data['resend_until']) && now()->lt($data['resend_until'])) {
            $seconds = $this->secondsLeft($data['resend_until']);
            throw new Exception("Resend OTP allowed after {$seconds} second" . ($seconds === 1 ? '' : 's') . ".");
        }

        $otp = (app()->environment('local') && str_ends_with($target, '@cancardtest.com'))
            ? '1234'
            : str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        Cache::put($key, [
            'otp'          => $otp,
            'attempts'     => 0,
            'verified'     => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds($this->resendCooldown),
            'created_at'   => now()->toISOString(),
        ], now()->addMinutes($this->otpExpiry));

        // Store timestamp to track when OTP was sent for accurate expiration messaging
        $timestampKey = $key . '_timestamp';
        Cache::put($timestampKey, now(), now()->addMinutes($this->otpExpiry));

        switch ($type) {
            case 'mobile':
                $message = "Hello User,\nYour one-time passcode (OTP) is {$otp} valid for {$this->otpExpiry} minutes.\nIf you did not request this code, you can safely ignore this message.\nThank you,\n" . config('app.name');
                $this->plivoService->message($target, $message);
                break;

            case 'email':
                if ($request->input('purpose') === 'registration') {
                    Notification::route('mail', $target)->notifyNow(new RegistrationOtpNotification($otp));
                } else {
                    Notification::route('mail', $target)->notifyNow(new OtpVerificationNotification($otp));
                }
                break;
        }

        return [
            'message' => ucfirst($type) . ' OTP sent successfully',
            'token'   => $otp,
        ];
    }

    /**
     * Validate request payload and verify OTP.
     *
     * @param Request $request
     * @param string $type
     * @return string
     * @throws Exception
     */
    public function verifyOTP(Request $request, string $type = 'email'): string
    {
        $data = $request->validate([
            'email'        => 'nullable|email',
            'phone_number' => 'nullable|string|min:10|max:15',
            'otp'          => 'required|string',
            'otp_type'     => 'required|in:email,mobile',
        ]);

        $resolvedType = $data['otp_type'] ?? $type;
        $target = ($resolvedType === 'email') ? ($data['email'] ?? '') : ($data['phone_number'] ?? '');

        return $this->verify((string) $target, (string) $data['otp'], $resolvedType);
    }

    /**
     * Verify an OTP for a given target and channel.
     *
     * @param string $target
     * @param string $otp
     * @param string $type
     * @return string
     * @throws Exception
     */
    public function verify(string $target, string $otp, string $type = 'email'): string
    {
        $target = $this->normalizeTarget($target, $type);
        $otp = trim($otp);

        if (empty($target)) {
            throw new Exception("Please provide " . ($type === 'mobile' ? 'phone number' : 'email') . ".");
        }

        if (empty($otp)) {
            throw new Exception("Please enter verification OTP.");
        }

        $key = $this->cacheKey($target, $type);
        $data = Cache::get($key);

        if (!$data) {
            $timestampKey = $key . '_timestamp';
            $timestamp = Cache::get($timestampKey);

            if ($timestamp && now()->diffInMinutes($timestamp) <= $this->otpExpiry) {
                throw new Exception('OTP has expired. Please request a new one.');
            }

            throw new Exception('Invalid OTP. Please request an OTP first.');
        }

        if (!empty($data['locked_until']) && now()->lt($data['locked_until'])) {
            throw new Exception("Too many attempts. Try again after {$this->formatDuration($data['locked_until'])}.");
        }

        if (($data['attempts'] ?? 0) >= $this->maxAttempts) {
            $lockDuration = now()->addDays($this->lockDays);
            $data['locked_until'] = $lockDuration;
            Cache::put($key, $data, $lockDuration);
            $dayText = $this->lockDays === 1 ? '1 day' : "{$this->lockDays} days";
            throw new Exception("Too many attempts. Try again after {$dayText}.");
        }

        // Timing-safe comparison to prevent side-channel timing attacks
        $storedOtp = (string) ($data['otp'] ?? '');
        if (hash_equals($storedOtp, $otp)) {
            $data['verified'] = true;
            Cache::put($key, $data, now()->addMinutes($this->otpExpiry));
            return ucfirst($type) . ' OTP verified successfully';
        }

        // Increment failed attempts
        $data['attempts'] = ($data['attempts'] ?? 0) + 1;
        $attemptsLeft = max(0, $this->maxAttempts - $data['attempts']);

        if ($attemptsLeft <= 0) {
            $lockDuration = now()->addDays($this->lockDays);
            $data['locked_until'] = $lockDuration;
            // Lock must persist for the entire lock duration
            Cache::put($key, $data, $lockDuration);
            $dayText = $this->lockDays === 1 ? '1 day' : "{$this->lockDays} days";
            throw new Exception("Too many attempts. Try again after {$dayText}.");
        }

        Cache::put($key, $data, now()->addMinutes($this->otpExpiry));
        $attemptWord = $attemptsLeft === 1 ? 'attempt' : 'attempts';
        throw new Exception("Invalid OTP. {$attemptsLeft} {$attemptWord} left.");
    }

    /**
     * Backward-compatible verify helper for store routes.
     *
     * @param Request $request
     * @return string
     * @throws Exception
     */
    public function verifyOtpForStore(Request $request): string
    {
        return $this->verifyOTP($request);
    }

    /**
     * Check if an OTP has been successfully verified and is still valid in cache.
     *
     * @param string $target
     * @param string $type
     * @return bool
     */
    public function isVerified(string $target, string $type = 'email'): bool
    {
        $key = $this->cacheKey($target, $type);
        $data = Cache::get($key);

        return !empty($data['verified']) && (empty($data['locked_until']) || now()->gte($data['locked_until']));
    }

    /**
     * Invalidate and clear OTP cache for a target.
     *
     * @param string $target
     * @param string $type
     * @return bool
     */
    public function clear(string $target, string $type = 'email'): bool
    {
        $key = $this->cacheKey($target, $type);
        Cache::forget($key . '_timestamp');
        return Cache::forget($key);
    }

    /**
     * Generate standard cache key for target and type.
     *
     * @param string $value
     * @param string $type
     * @return string
     */
    public function cacheKey(string $value, string $type): string
    {
        return "otp_{$type}_{$this->normalizeTarget($value, $type)}";
    }

    /**
     * Normalize phone numbers or email addresses for uniform cache lookups.
     *
     * @param string $value
     * @param string $type
     * @return string
     */
    public function normalizeTarget(string $value, string $type): string
    {
        $target = trim($value);

        if ($type === 'email') {
            return strtolower($target);
        }

        return preg_replace('/\D+/', '', $target);
    }

    /**
     * Format a future Carbon instance into human-readable duration (seconds, minutes, hours, or days).
     *
     * @param mixed $time
     * @return string
     */
    private function formatDuration($time): string
    {
        $seconds = $this->secondsLeft($time);
        if ($seconds < 60) {
            return "{$seconds} second" . ($seconds === 1 ? '' : 's');
        }

        $minutes = $this->minutesLeft($time);
        if ($minutes < 60) {
            return "{$minutes} minute" . ($minutes === 1 ? '' : 's');
        }

        $hours = (int) ceil($minutes / 60);
        if ($hours < 24) {
            return "{$hours} hour" . ($hours === 1 ? '' : 's');
        }

        $days = (int) ceil($hours / 24);
        return "{$days} day" . ($days === 1 ? '' : 's');
    }

    private function secondsLeft($time): int
    {
        return max(0, now()->diffInSeconds($time, false));
    }

    private function minutesLeft($time): int
    {
        return max(0, (int) ceil(now()->diffInSeconds($time, false) / 60));
    }
}

