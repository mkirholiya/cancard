<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\AdminTwoFactorOtpMail;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TwoFactorController extends Controller
{
    /**
     * Show the two factor authentication challenge view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function challenge(Request $request)
    {
        $userId = session('login.id');
        if (!$userId) {
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Login session expired. Please sign in again.'
            ]);
        }

        $admin = Admin::find($userId);
        if (!$admin || $admin->status !== 'Active') {
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Authorized user not found or inactive. Please try again.'
            ]);
        }

        $maskedEmail = $this->maskEmail($admin->email);
        $cooldownKey = 'admin_2fa_resend_' . $admin->id;
        $hasCooldown = Cache::has($cooldownKey);

        return view('backend.auth.two-factor-challenge', [
            'admin' => $admin,
            'maskedEmail' => $maskedEmail,
            'hasCooldown' => $hasCooldown,
        ]);
    }

    /**
     * Verify the two factor authentication challenge.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $userId = session('login.id');
        if (!$userId) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Login session expired. Please sign in again.',
                    'redirect' => route('admin.login'),
                ], 422);
            }
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Login session expired. Please sign in again.'
            ]);
        }

        $admin = Admin::find($userId);
        if (!$admin || $admin->status !== 'Active') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin account not found or inactive.',
                    'redirect' => route('admin.login'),
                ], 422);
            }
            return redirect()->route('admin.login')->withErrors([
                'email' => 'Admin account not found or inactive.'
            ]);
        }

        // Must be authorized company email
        if (!Str::endsWith(strtolower($admin->email), '@cancard.com')) {
            session()->forget(['login.id', 'login.remember', 'admin.2fa.email']);
            $msg = 'Authentication is only permitted with an authorized company email address (@cancard.com).';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('admin.login')->withErrors(['email' => $msg]);
        }

        $code = trim(preg_replace('/\s+/', '', (string) $request->code));
        $cacheKey = 'admin_2fa_otp_' . $admin->id;
        $otpData = Cache::get($cacheKey);

        if (!$otpData || empty($otpData['otp'])) {
            $msg = 'The verification code has expired. Please click "Resend Code" to receive a new one.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withErrors(['code' => $msg]);
        }

        if (isset($otpData['attempts']) && (int)$otpData['attempts'] >= 5) {
            $msg = 'Too many failed verification attempts. Please click "Resend Code" to generate a new code.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withErrors(['code' => $msg]);
        }

        // Verify OTP
        if (hash_equals((string)$otpData['otp'], $code)) {
            // Successfully verified!
            Cache::forget($cacheKey);
            Cache::forget('admin_2fa_resend_' . $admin->id);

            // Mark email verified
            $admin->email_verified_at = now();
            $admin->save();

            $remember = session('login.remember', false);
            session()->forget(['login.id', 'login.remember', 'admin.2fa.email']);

            Auth::guard('admin')->login($admin, $remember);
            $request->session()->regenerate();
            $request->session()->forget('url.intended');
            session()->put(['admin.two_factor_confirmed_at' => now()]);

            // If password reset required for new admin, redirect to reset page
            if (!empty($admin->must_reset_password)) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Email verified. Please reset your password to continue.',
                        'redirect' => route('admin.password.must_reset'),
                    ]);
                }

                return redirect()->route('admin.password.must_reset');
            }

            $redirectUrl = method_exists($admin, 'getRedirectUrl') ? $admin->getRedirectUrl() : route('admin.dashboard');

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Two-factor authentication successful.',
                    'redirect' => $redirectUrl,
                ]);
            }

            return redirect()->to($redirectUrl);
        }

        // Failed attempt
        $otpData['attempts'] = isset($otpData['attempts']) ? (int)$otpData['attempts'] + 1 : 1;
        $expiresAt = isset($otpData['expires_at']) ? $otpData['expires_at'] : now()->addMinutes(10);
        Cache::put($cacheKey, $otpData, $expiresAt);

        $msg = 'The provided verification code is incorrect. Please check your company email and try again.';
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => false, 'message' => $msg], 422);
        }

        return back()->withErrors(['code' => $msg]);
    }

    /**
     * Resend a new OTP to the admin's company email during 2FA challenge.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function resend(Request $request)
    {
        $userId = session('login.id');
        if (!$userId) {
            $msg = 'Login session expired. Please sign in again.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'redirect' => route('admin.login')], 422);
            }
            return redirect()->route('admin.login')->withErrors(['email' => $msg]);
        }

        $admin = Admin::find($userId);
        if (!$admin || $admin->status !== 'Active') {
            $msg = 'Authorized user not found. Please try again.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg, 'redirect' => route('admin.login')], 422);
            }
            return redirect()->route('admin.login')->withErrors(['email' => $msg]);
        }

        if (!Str::endsWith(strtolower($admin->email), '@cancard.com')) {
            $msg = 'Authentication is only permitted with an authorized company email address (@cancard.com).';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('admin.login')->withErrors(['email' => $msg]);
        }

        $cooldownKey = 'admin_2fa_resend_' . $admin->id;
        if (Cache::has($cooldownKey)) {
            $msg = 'Please wait before requesting another verification code.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 429);
            }
            return back()->withErrors(['code' => $msg]);
        }

        // Generate new OTP
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        Cache::put('admin_2fa_otp_' . $admin->id, [
            'otp' => $otp,
            'attempts' => 0,
            'expires_at' => $expiresAt,
        ], $expiresAt);

        Cache::put($cooldownKey, true, now()->addSeconds(60));

        try {
            Mail::to($admin->email)->send(new AdminTwoFactorOtpMail($otp, $admin));
        } catch (\Exception $e) {
            Log::error('Admin 2FA OTP Resend Email Error: ' . $e->getMessage());
        }

        Log::info("Admin 2FA OTP Resent for {$admin->email}: {$otp}");

        $masked = $this->maskEmail($admin->email);
        $msg = 'A new 6-digit verification code has been dispatched to your company email (' . $masked . ').';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'cooldown' => 60,
            ]);
        }

        return back()->with('status', $msg);
    }

    /**
     * Send OTP to enable 2FA for logged-in admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generate(Request $request)
    {
        $user = Auth::guard('admin')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        if (!Str::endsWith(strtolower($user->email), '@cancard.com')) {
            return response()->json([
                'error' => 'Two-factor authentication is only available for company email addresses (@cancard.com).'
            ], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        Cache::put('admin_enable_2fa_otp_' . $user->id, $otp, $expiresAt);

        try {
            Mail::to($user->email)->send(new AdminTwoFactorOtpMail($otp, $user));
        } catch (\Exception $e) {
            Log::error('Admin Enable 2FA OTP Email Error: ' . $e->getMessage());
        }

        Log::info("Admin Enable 2FA OTP for {$user->email}: {$otp}");

        return response()->json([
            'success' => true,
            'message' => 'A 6-digit verification code has been dispatched to your company email (' . $this->maskEmail($user->email) . ').',
        ]);
    }

    /**
     * Confirm and enable two-factor authentication with the OTP.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = Auth::guard('admin')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        $code = trim(preg_replace('/\s+/', '', (string) $request->code));
        $cachedOtp = Cache::get('admin_enable_2fa_otp_' . $user->id);

        if (!$cachedOtp || !hash_equals((string) $cachedOtp, $code)) {
            $msg = 'The verification code is incorrect or expired. Please request a new code.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => $msg], 422);
            }
            return back()->withErrors(['code' => $msg]);
        }

        Cache::forget('admin_enable_2fa_otp_' . $user->id);

        $user->two_factor_secret = 'company_email';
        $user->two_factor_confirmed_at = now();
        $user->save();

        $msg = 'Company Email Two-Factor Authentication has been successfully enabled.';
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => $msg]);
        }

        return back()->with('status', $msg);
    }

    /**
     * Disable two-factor authentication for the admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::guard('admin')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'The provided password is incorrect.'], 422);
        }

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        return response()->json(['success' => 'Two-factor authentication has been disabled.']);
    }

    /**
     * Show the two factor authentication setup view.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $user = Auth::guard('admin')->user();
        $enabled = $user && (!empty($user->two_factor_confirmed_at) || !empty($user->two_factor_secret));

        return view('backend.auth.two-factor-setup', [
            'user' => $user,
            'enabled' => $enabled,
        ]);
    }

    /**
     * Mask an email address for privacy.
     *
     * @param string $email
     * @return string
     */
    protected function maskEmail($email)
    {
        if (empty($email) || strpos($email, '@') === false) {
            return $email;
        }

        $parts = explode('@', $email, 2);
        $name = $parts[0];
        $domain = $parts[1];
        $len = strlen($name);

        if ($len <= 2) {
            $maskedName = substr($name, 0, 1) . '*';
        } else {
            $maskedName = substr($name, 0, 1) . str_repeat('*', max(1, $len - 2)) . substr($name, -1);
        }

        return $maskedName . '@' . $domain;
    }
}
