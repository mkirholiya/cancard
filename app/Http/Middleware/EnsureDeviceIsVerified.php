<?php

namespace App\Http\Middleware;

use App\Services\DeviceService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureDeviceIsVerified
{
    protected $deviceService;

    public function __construct(DeviceService $deviceService)
    {
        $this->deviceService = $deviceService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Only enforce for authenticated web customers
        if (!$user) {
            return $next($request);
        }

        // If device verification is globally disabled in admin settings, bypass check
        if (!DeviceService::isDeviceVerificationEnabled()) {
            return $next($request);
        }

        // Exempt verification and logout routes from redirection
        $exemptRoutes = [
            'device.verify',
            'device.verify.submit',
            'device.send.otp',
            'device.resend.otp',
            'user.logout',
            'logout',
        ];

        if ($request->route() && in_array($request->route()->getName(), $exemptRoutes, true)) {
            return $next($request);
        }

        // Fast-path: session already has verified flag
        if ($request->session()->get('device_verified') === true) {
            return $next($request);
        }

        // Check if device in database is verified (or resolve/create first device)
        $device = $this->deviceService->getCurrentUserDevice($user, $request);
        if (!$device) {
            $deviceResult = $this->deviceService->findOrCreateDevice($user, $request);
            $device = $deviceResult['device'];
        }

        if ($device && $device->is_verified) {
            $request->session()->put([
                'device_verified' => true,
                'current_device_id' => $device->id,
                'current_device_uuid' => $device->device_uuid,
            ]);

            $response = $next($request);
            if (is_object($response) && method_exists($response, 'withCookie')) {
                return $response->withCookie(cookie(
                    DeviceService::COOKIE_NAME,
                    $device->device_uuid,
                    DeviceService::COOKIE_LIFETIME_MINUTES
                ));
            }

            return $response;
        }

        // Device is not verified: redirect to verification screen
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'device_verification_required' => true,
                'redirect_url' => route('device.verify'),
                'message' => 'Device verification required. Please verify with the OTP sent to your email.',
            ], 403);
        }

        return redirect()->route('device.verify')->with(
            'warning',
            'Please verify your device with the OTP sent to your email address to continue.'
        );
    }
}
