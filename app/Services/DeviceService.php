<?php

namespace App\Services;

use App\Mail\DeviceVerificationOtpMail;
use App\Notifications\DeviceVerificationOtpNotification;
use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;

class DeviceService
{
    public const COOKIE_NAME = 'cancard_device_uuid';
    public const COOKIE_LIFETIME_MINUTES = 525600; // 1 year (in minutes)
    public const OTP_EXPIRY_MINUTES = 10;
    public const OTP_RESEND_SECONDS = 60;
    public const MAX_ATTEMPTS = 5;

    /**
     * Check if device verification (Email OTP) is enabled globally in settings.
     * When enabled, device verification is available and required for new devices.
     * When disabled, device verification is unavailable and bypassed.
     */
    public static function isDeviceVerificationEnabled(): bool
    {
        $setting = \App\Models\Setting::where('key', 'device_verification_enabled')->first();
        if (!$setting || $setting->value === null || $setting->value === '') {
            return true;
        }

        return in_array(strtolower((string) $setting->value), ['1', 'true', 'yes', 'on', 'enabled'], true);
    }

    /**
     * Instance method alias for isDeviceVerificationEnabled.
     */
    public function isVerificationEnabled(): bool
    {
        return self::isDeviceVerificationEnabled();
    }

    /**
     * Get the device UUID from cookie or request header.
     */
    public function getDeviceUuid(Request $request): ?string
    {
        return $request->cookie(self::COOKIE_NAME) ?: $request->header('X-Device-UUID');
    }

    /**
     * Parse device and browser information from the request.
     */
    public function parseDeviceInfo(Request $request): array
    {
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());

        $browser = $agent->browser() ?: 'Unknown Browser';
        $browserVersion = $agent->version($browser);
        $platform = $agent->platform() ?: 'Unknown OS';
        $platformVersion = $agent->version($platform);

        $deviceType = 'desktop';
        if ($agent->isTablet()) {
            $deviceType = 'tablet';
        } elseif ($agent->isMobile()) {
            $deviceType = 'mobile';
        }

        $browserDisplay = $browser . ($browserVersion ? " {$browserVersion}" : '');
        $platformDisplay = $platform . ($platformVersion ? " {$platformVersion}" : '');
        $name = "{$browser} on {$platform}";

        return [
            'name' => $name,
            'device_type' => $deviceType,
            'platform' => $platformDisplay,
            'browser' => $browserDisplay,
            'last_ip' => $request->ip(),
            'session_id' => Session::getId(),
            'last_used_at' => now(),
        ];
    }

    /**
     * Find or create device record for the user based on request.
     *
     * Returns array: ['device' => UserDevice, 'is_new' => bool, 'device_uuid' => string]
     */
    public function findOrCreateDevice(User $user, Request $request): array
    {
        $deviceUuid = $this->getDeviceUuid($request);
        $info = $this->parseDeviceInfo($request);

        $device = null;
        if ($deviceUuid) {
            $device = UserDevice::where('user_id', $user->id)
                ->where('device_uuid', $deviceUuid)
                ->first();
        }

        if (!$device) {
            // First device for a user must always be verified by default without OTP.
            // A device is the first device if the user has no currently verified devices.
            $hasVerifiedDevice = UserDevice::where('user_id', $user->id)
                ->where('is_verified', true)
                ->exists();

            $isFirstDevice = !$hasVerifiedDevice;

            // Create device record
            $newUuid = (string) Str::uuid();
            $device = UserDevice::create(array_merge($info, [
                'user_id' => $user->id,
                'device_uuid' => $newUuid,
                'is_verified' => $isFirstDevice,
                'trusted_at' => $isFirstDevice ? now() : null,
            ]));

            return [
                'device' => $device,
                'is_new' => !$isFirstDevice,
                'device_uuid' => $newUuid,
            ];
        }

        // Existing device record found: if user has no other verified devices, ensure this device is verified
        if (!$device->is_verified) {
            $otherVerifiedCount = UserDevice::where('user_id', $user->id)
                ->where('id', '!=', $device->id)
                ->where('is_verified', true)
                ->count();

            if ($otherVerifiedCount === 0) {
                $info['is_verified'] = true;
                $info['trusted_at'] = now();
            }
        }

        // Existing device record found, update active info
        $device->update($info);

        return [
            'device' => $device,
            'is_new' => !$device->is_verified,
            'device_uuid' => $device->device_uuid,
        ];
    }

    /**
     * Get cache key for OTP.
     */
    public function getOtpCacheKey(int $userId, int $deviceId): string
    {
        return "device_otp_{$userId}_{$deviceId}";
    }

    /**
     * Check if there is an active OTP in cache.
     */
    public function hasActiveOtp(User $user, UserDevice $device): bool
    {
        $cacheKey = $this->getOtpCacheKey($user->id, $device->id);
        $cached = Cache::get($cacheKey);
        return !empty($cached) && !empty($cached['otp']) && (!isset($cached['expires_at']) || now()->lt($cached['expires_at']));
    }

    /**
     * Get remaining cooldown seconds before a new OTP can be requested.
     */
    public function getActiveOtpRemainingSeconds(User $user, UserDevice $device): int
    {
        $cacheKey = $this->getOtpCacheKey($user->id, $device->id);
        $cached = Cache::get($cacheKey);
        if ($cached && !empty($cached['resend_until']) && now()->lt($cached['resend_until'])) {
            return (int) now()->diffInSeconds($cached['resend_until']);
        }
        return 0;
    }

    /**
     * Send or resend an email verification OTP for the device.
     */
    public function sendDeviceVerificationOtp(User $user, UserDevice $device): array
    {
        $cacheKey = $this->getOtpCacheKey($user->id, $device->id);
        $existing = Cache::get($cacheKey);

        if ($existing && !empty($existing['resend_until']) && now()->lt($existing['resend_until'])) {
            $secondsLeft = now()->diffInSeconds($existing['resend_until']);
            return [
                'success' => false,
                'message' => "Please wait {$secondsLeft} seconds before requesting a new code.",
                'seconds_left' => $secondsLeft,
            ];
        }

        $otp = sprintf('%06d', random_int(100000, 999999));

        Cache::put($cacheKey, [
            'otp' => $otp,
            'attempts' => 0,
            'resend_until' => now()->addSeconds(self::OTP_RESEND_SECONDS),
            'expires_at' => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
        ], now()->addMinutes(self::OTP_EXPIRY_MINUTES));

        try {
            $user->notifyNow(new DeviceVerificationOtpNotification($otp, $user, $device));
        } catch (\Exception $e) {
            Log::error("Failed sending device OTP to {$user->email}: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Unable to send verification email. Please try again later.',
            ];
        }

        return [
            'success' => true,
            'message' => "Verification code sent to your email address ({$user->email}).",
            'seconds_left' => self::OTP_RESEND_SECONDS,
        ];
    }

    /**
     * Verify the entered OTP for a device.
     */
    public function verifyDeviceOtp(User $user, UserDevice $device, string $enteredOtp): array
    {
        $cacheKey = $this->getOtpCacheKey($user->id, $device->id);
        $cached = Cache::get($cacheKey);

        if (!$cached) {
            return [
                'success' => false,
                'message' => 'Verification code has expired or was not requested. Please request a new code.',
            ];
        }

        if (($cached['attempts'] ?? 0) >= self::MAX_ATTEMPTS) {
            Cache::forget($cacheKey);
            return [
                'success' => false,
                'message' => 'Too many failed attempts. Please request a new verification code.',
            ];
        }

        if (trim($cached['otp']) !== trim($enteredOtp)) {
            $cached['attempts'] = ($cached['attempts'] ?? 0) + 1;
            Cache::put($cacheKey, $cached, now()->addMinutes(self::OTP_EXPIRY_MINUTES));

            $remainingAttempts = self::MAX_ATTEMPTS - $cached['attempts'];
            return [
                'success' => false,
                'message' => "Invalid verification code. {$remainingAttempts} attempts remaining.",
            ];
        }

        // OTP is correct! Mark device verified
        Cache::forget($cacheKey);

        $device->update([
            'is_verified' => true,
            'trusted_at' => now(),
            'last_used_at' => now(),
            'session_id' => Session::getId(),
        ]);

        session([
            'device_verified' => true,
            'current_device_id' => $device->id,
            'current_device_uuid' => $device->device_uuid,
        ]);

        return [
            'success' => true,
            'message' => 'Device verified successfully.',
        ];
    }

    /**
     * Remove all other devices for this user and log out their sessions.
     */
    public function removeOtherDevices(User $user, ?UserDevice $currentDevice): int
    {
        $currentDeviceId = $currentDevice ? $currentDevice->id : 0;
        $currentSessionId = Session::getId();

        // 1. Invalidate all sessions except the current session
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->delete();

        // 2. Delete all other user_devices records
        $query = UserDevice::where('user_id', $user->id);
        if ($currentDeviceId > 0) {
            $query->where('id', '!=', $currentDeviceId);
        }

        return $query->delete();
    }

    /**
     * Remove a single other device and log out its session.
     */
    public function removeSingleDevice(User $user, int $deviceId, ?UserDevice $currentDevice): bool
    {
        if ($currentDevice && $currentDevice->id === $deviceId) {
            return false; // Cannot remove current device with this method
        }

        $device = UserDevice::where('user_id', $user->id)->where('id', $deviceId)->first();
        if (!$device) {
            return false;
        }

        if (!empty($device->session_id)) {
            DB::table('sessions')->where('id', $device->session_id)->delete();
        }

        return (bool) $device->delete();
    }

    /**
     * Get or resolve current authenticated user's device.
     */
    public function getCurrentUserDevice(User $user, Request $request): ?UserDevice
    {
        $deviceUuid = $this->getDeviceUuid($request) ?: session('current_device_uuid');

        if ($deviceUuid) {
            $device = UserDevice::where('user_id', $user->id)
                ->where('device_uuid', $deviceUuid)
                ->first();
            if ($device) {
                return $device;
            }
        }

        $deviceId = session('current_device_id');
        if ($deviceId) {
            return UserDevice::where('user_id', $user->id)->where('id', $deviceId)->first();
        }

        return null;
    }
}
