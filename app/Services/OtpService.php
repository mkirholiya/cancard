<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\OTPVerificationMail;
use App\Mail\RegistrationOTPMail;
use App\Services\PlivoService;

class OtpService
{
    private $plivoService;
    private $otpExpiry;
    private $maxAttempts;
    private $lockDays;
    private $resendCooldown;

    public function __construct(PlivoService $plivoService)
    {
        $this->plivoService   = $plivoService;
        $this->otpExpiry     = config('otp.expiry');        // minutes
        $this->maxAttempts   = config('otp.maxAttempts');   // attempts
        $this->lockDays      = config('otp.lockDays');      // days
        $this->resendCooldown = config('otp.resendafter');  // seconds
    }

    public function sendOTP(Request $request, string $type = 'email')
    {
        $target = ($type == 'mobile') ? $request->phone_number : $request->email;

        if (!in_array($type, ['email', 'mobile'])) {
            throw new \Exception("Invalid request.");
        }

        if (!$target) {
            throw new \Exception("Please provide " . ($type == 'mobile' ? 'phone number' : 'email') . ".");
        }

        if ($type === 'email') {
            if (!in_array(request()->getHost(), ['localhost', '127.0.0.1'], true) && !app()->environment('local')) {
                $domain = substr(strrchr($target, "@"), 1);
                $blockedDomains = config('disposable_emails', []);

                foreach ($blockedDomains as $blockedDomain) {
                    if ($domain && str_ends_with(strtolower($domain), strtolower($blockedDomain))) {
                        throw new \Exception("Disposable email addresses are not allowed.");
                    }
                }
            }

            if ($request->input('purpose') === 'registration') {
                if (\App\Models\User::withTrashed()->where('email', $target)->exists()) {
                    throw new \Exception("The email is already taken.");
                }
            }
        }

        $key = $this->cacheKey($target, $type);
        $data = Cache::get($key, []);

        if (!empty($data['resend_until']) && now()->lt($data['resend_until'])) {
            throw new \Exception("Resend OTP allowed after {$this->secondsLeft($data['resend_until'])} seconds.");
        }

        if (!empty($data['locked_until']) && now()->lt($data['locked_until'])) {
            throw new \Exception("Too many attempts. Try again in {$this->secondsLeft($data['locked_until'])} seconds.");
        }

        $otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        Cache::put($key, [
            'otp' => $otp,
            'attempts' => 0,
            'verified' => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds($this->resendCooldown($type)),
        ], now()->addMinutes($this->otpExpiry));

        // Store timestamp to track when OTP was sent
        $timestampKey = $key . '_timestamp';
        Cache::put($timestampKey, now(), now()->addMinutes($this->otpExpiry));

        switch ($type) {
            case 'mobile':
                $message = "Hello User,\nYour one-time passcode (OTP) is $otp valid for 10 minutes.\nIf you did not request this code, you can safely ignore this message.\nThank you,\n" . config('app.name');

                $this->plivoService->message($target, $message);
                break;
            case 'email':
                if ($request->input('purpose') === 'registration') {
                    Mail::mailer('service')->to($target)->send(new RegistrationOTPMail($otp));
                } else {
                    Mail::mailer('service')->to($target)->send(new OTPVerificationMail($otp));
                }
                break;
        }

        return [
            'message' => ucfirst($type) . ' OTP sent successfully',
            'token' => $otp,
        ];
    }

    public function verifyOTP(Request $request, string $type = 'email')
    {
        $data = $request->validate([
            'email' => 'nullable|email',
            'phone_number' => 'nullable|string|min:10|max:15',
            'otp' => 'required|string',
            'otp_type' => 'required|in:email,mobile',
        ]);

        $target = $type == 'email' ? $data['email'] : $data['phone_number'];
        return $this->verify($target, $data['otp'], $type);
    }

    public function verify(string $target, string $otp, string $type)
    {
        $key = $this->cacheKey($target, $type);
        $data = Cache::get($key);

        if (!$data) {
            // Check if there was a recent OTP request by looking for a separate timestamp
            $timestampKey = $key . '_timestamp';
            $timestamp = Cache::get($timestampKey);

            if ($timestamp && now()->diffInMinutes($timestamp) <= $this->otpExpiry) {
                throw new \Exception('OTP has expired. Please request a new one.');
            } else {
                throw new \Exception('Invalid OTP. Please request an OTP first.');
            }
        }

        if (!empty($data['locked_until']) && now()->lt($data['locked_until'])) {
            throw new \Exception("Too many attempts. Try again after {$this->secondsLeft($data['locked_until'])} seconds.");
        }

        if ($data['attempts'] >= $this->maxAttempts) {
            $data['locked_until'] = now()->addDays($this->lockDays);
            Cache::put($key, $data, now()->addMinutes($this->otpExpiry));
            throw new \Exception("Too many attempts. Try again after {$this->lockDays} day.");
        }

        if ($data['otp'] == $otp) {
            $data['verified'] = true;
            Cache::put($key, $data, now()->addMinutes($this->otpExpiry));
            return ucfirst($type) . ' OTP verified successfully';
        }

        $data['attempts']++;
        Cache::put($key, $data, now()->addMinutes($this->otpExpiry));
        throw new \Exception("Invalid OTP. " . ($this->maxAttempts - $data['attempts']) . " attempts left.");
    }

    public function verifyOtpForStore(Request $request)
    {
        $data = $request->validate([
            'email' => 'nullable|email',
            'phone_number' => 'nullable|string|min:10|max:15',
            'otp' => 'required|string',
            'otp_type' => 'required|in:email,mobile',
        ]);

        $target = $data['otp_type'] == 'email' ? $data['email'] : $data['phone_number'];
        $key = $this->cacheKey($target, $data['otp_type']);
        $cache = Cache::get($key);

        if (!$cache || (!empty($cache['locked_until']) && now()->lt($cache['locked_until'])) || $cache['otp'] !== $data['otp']) {
            throw new \Exception('Invalid or expired OTP.');
        }

        $cache['verified'] = true;
        Cache::put($key, $cache, now()->addMinutes($this->otpExpiry));

        return 'OTP verified successfully';
    }

    private function cacheKey(string $value, string $type): string
    {
        return "otp_{$type}_{$this->normalizeTarget($value, $type)}";
    }

    private function normalizeTarget(string $value, string $type): string
    {
        $target = trim($value);

        if ($type === 'email') {
            return strtolower($target);
        }

        return preg_replace('/\D+/', '', $target);
    }

    private function resendCooldown(string $type): int
    {
        return $type == 'email' ? $this->resendCooldown : $this->resendCooldown;
    }

    private function secondsLeft($time): int
    {
        return max(0, now()->diffInSeconds($time, false));
    }
}
