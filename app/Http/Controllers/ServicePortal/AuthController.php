<?php

namespace App\Http\Controllers\ServicePortal;

use App\Http\Requests\ServicePortal\LoginRequest;
use App\Http\Requests\ServicePortal\RegisterRequest;
use App\Http\Controllers\Controller;
use App\Models\ServiceUser;
use App\Mail\ServiceOTPVerificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:service')->except('logout');
    }

    /**
     * Show the service login page.
     */
    public function showLogin()
    {
        return view('service.auth.login');
    }

    /**
     * Send OTP to existing user.
     */
    public function sendOtp(LoginRequest $request)
    {
        $email = strtolower(trim($request->email));

        $user = ServiceUser::where('email', $email)->first();
        if ($user) {
            try {
                $this->sendOtpEmail($email);
                return response()->json(['status' => 'otp_sent', 'message' => 'OTP has been sent to your email.']);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to send OTP email: ' . $e->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'new_user', 'message' => 'Email not registered. Please complete your registration details.']);
        }
    }

    /**
     * Register new user and send OTP.
     */
    public function registerAndSendOtp(RegisterRequest $request)
    {
        $email = strtolower(trim($request->email));
        if (ServiceUser::where('email', $email)->exists()) {
            return response()->json(['error' => 'Email already registered. Please request OTP directly.'], 400);
        }

        // Cache registration details for 10 minutes
        Cache::put('service_signup_' . md5($email), [
            'name' => $request->name,
            'email' => $email,
            'phone' => $request->phone,
            'company_name' => $request->company_name,
            'service_address' => $request->service_address,
            'phone_updates' => $request->has('phone_updates') ? true : false,
        ], now()->addMinutes(10));

        try {
            $this->sendOtpEmail($email);
            return response()->json(['status' => 'otp_sent', 'message' => 'Verification OTP has been sent to your email.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to send OTP email: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Verify OTP code and log user in.
     */
    public function verifyOtp(Request $request)
    {
        $email = strtolower(trim($request->email));
        $otp = trim($request->otp);

        if (!$email || !$otp) {
            return response()->json(['error' => 'Email and OTP are required.'], 400);
        }

        $cachedOtp = Cache::get('service_otp_' . md5($email));

        if (!$cachedOtp || $cachedOtp !== $otp) {
            return response()->json(['error' => 'Invalid or expired OTP. Please try again.'], 400);
        }

        // OTP is valid, clear it
        Cache::forget('service_otp_' . md5($email));

        // Check if there is cached signup data
        $signupData = Cache::get('service_signup_' . md5($email));

        if ($signupData) {
            $user = ServiceUser::create($signupData);
            Cache::forget('service_signup_' . md5($email));
        } else {
            $user = ServiceUser::where('email', $email)->first();
            if (!$user) {
                return response()->json(['error' => 'User not found. Please register.'], 404);
            }
        }

        // Authenticate service user
        Auth::guard('service')->login($user, true);

        return response()->json([
            'status' => 'success',
            'redirect' => route('service.dashboard'),
            'message' => 'Logged in successfully.'
        ]);
    }

    /**
     * Log the service user out.
     */
    public function logout(Request $request)
    {
        Auth::guard('service')->logout();
        return redirect()->route('service.login')->with('success', 'Logged out successfully.');
    }

    /**
     * Helper to send OTP mail.
     */
    private function sendOtpEmail($email)
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Cache::put('service_otp_' . md5($email), $otp, now()->addMinutes(10));
        Mail::mailer('service')->to($email)->queue(new ServiceOTPVerificationMail($otp));
    }
}
