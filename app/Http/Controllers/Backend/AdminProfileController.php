<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\AdminTwoFactorOtpMail;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminProfileController extends Controller
{
    public function AdminProfile()
    {
        $admindata = Auth::guard('admin')->user();
        return view('admin.profile', compact('admindata'));
    }

    public function AdminProfileUpdate(Request $request)
    {
        $adminid = Auth::guard('admin')->id();
        $admindata = Admin::findOrFail($adminid);

        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:admins,email,' . $admindata->id,
                'regex:/^[A-Za-z0-9._%+-]+@cancard\.com$/i',
            ],
        ], [
            'email.regex' => 'Admin email must be an authorized company email address (@cancard.com)',
        ]);

        $newEmail = strtolower(trim((string)$request->email));
        $emailChanged = ($newEmail !== strtolower((string)$admindata->email));

        // Only super admin can change email
        if ($emailChanged && !$admindata->hasRole('superadmin')) {
            $notification = [
                'message' => 'Only Super Admin can change email addresses.',
                'alert-type' => 'error',
                'action' => 'error',
            ];
            return redirect()->back()->with($notification);
        }

        $admindata->name = $request->name;

        if ($emailChanged) {
            // Keep old email login intact until new email OTP is verified
            $admindata->pending_email = $newEmail;
            $admindata->save();

            // Generate 6-digit OTP for the new email
            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiresAt = now()->addMinutes(15);

            Cache::put('admin_pending_email_otp_' . $admindata->id, [
                'otp' => $otp,
                'email' => $newEmail,
                'attempts' => 0,
                'expires_at' => $expiresAt,
            ], $expiresAt);

            Cache::put('admin_pending_email_resend_' . $admindata->id, true, now()->addSeconds(60));

            try {
                Mail::to($newEmail)->send(new AdminTwoFactorOtpMail($otp, $admindata));
            } catch (\Exception $e) {
                Log::error('Admin Profile Email Change OTP Error: ' . $e->getMessage());
            }

            Log::info("Admin Pending Email OTP generated for {$newEmail}: {$otp}");

            $notification = [
                'message' => 'A 6-digit verification code was sent to ' . $newEmail . '. Please verify OTP to complete the change. Your active login email remains ' . $admindata->email . ' until verified.',
                'alert-type' => 'warning',
                'action' => 'warning',
            ];

            return redirect()->route('admin.profile')
                ->with($notification)
                ->with('open_email_verify_modal', true)
                ->with('pending_email', $newEmail);
        }

        $admindata->save();

        $notification = [
            'message' => 'Admin Information Updated Successfully',
            'alert-type' => 'success',
            'action' => 'success',
        ];
        return redirect()->route('admin.profile')->with($notification);
    }

    public function verifyPendingEmail(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $admin = Auth::guard('admin')->user();
        if (!$admin || empty($admin->pending_email)) {
            return redirect()->route('admin.profile')->with([
                'message' => 'No pending email change request found.',
                'alert-type' => 'error',
            ]);
        }

        $cacheKey = 'admin_pending_email_otp_' . $admin->id;
        $otpData = Cache::get($cacheKey);

        if (!$otpData || empty($otpData['otp'])) {
            return redirect()->route('admin.profile')->with([
                'message' => 'The verification code has expired. Please request a new code.',
                'alert-type' => 'error',
            ])->with('open_email_verify_modal', true)->with('pending_email', $admin->pending_email);
        }

        if (isset($otpData['attempts']) && (int)$otpData['attempts'] >= 5) {
            return redirect()->route('admin.profile')->with([
                'message' => 'Too many failed verification attempts. Please click Resend Code.',
                'alert-type' => 'error',
            ])->with('open_email_verify_modal', true)->with('pending_email', $admin->pending_email);
        }

        $code = trim(preg_replace('/\s+/', '', (string) $request->code));

        if (hash_equals((string)$otpData['otp'], $code)) {
            $newEmail = $admin->pending_email;

            // Commit new email to database
            $admin->email = $newEmail;
            $admin->pending_email = null;
            $admin->email_verified_at = now();
            $admin->remember_token = Str::random(60);
            $admin->save();

            Cache::forget($cacheKey);
            Cache::forget('admin_pending_email_resend_' . $admin->id);

            // Invalidate other active sessions
            try {
                DB::table('sessions')->where('user_id', $admin->id)->delete();
            } catch (\Exception $e) {}

            // Log out super admin to complete transition to new email
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with([
                'message' => 'Your email has been verified and updated to ' . $newEmail . '. Please sign in with your new email.',
                'alert-type' => 'success',
            ]);
        }

        $otpData['attempts'] = isset($otpData['attempts']) ? (int)$otpData['attempts'] + 1 : 1;
        Cache::put($cacheKey, $otpData, now()->addMinutes(15));

        return redirect()->route('admin.profile')->with([
            'message' => 'The verification code is incorrect. Please try again.',
            'alert-type' => 'error',
        ])->with('open_email_verify_modal', true)->with('pending_email', $admin->pending_email);
    }

    public function resendPendingEmailOtp(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || empty($admin->pending_email)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'No pending email change request found.'], 404);
            }
            return redirect()->route('admin.profile');
        }

        $cooldownKey = 'admin_pending_email_resend_' . $admin->id;
        if (Cache::has($cooldownKey)) {
            $msg = 'Please wait 60 seconds before requesting another code.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 429);
            }
            return redirect()->route('admin.profile')->with([
                'message' => $msg,
                'alert-type' => 'warning',
            ])->with('open_email_verify_modal', true)->with('pending_email', $admin->pending_email);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(15);

        Cache::put('admin_pending_email_otp_' . $admin->id, [
            'otp' => $otp,
            'email' => $admin->pending_email,
            'attempts' => 0,
            'expires_at' => $expiresAt,
        ], $expiresAt);

        Cache::put($cooldownKey, true, now()->addSeconds(60));

        try {
            Mail::to($admin->pending_email)->send(new AdminTwoFactorOtpMail($otp, $admin));
        } catch (\Exception $e) {
            Log::error('Admin Resend Pending Email OTP Error: ' . $e->getMessage());
        }

        $msg = 'A fresh 6-digit code has been dispatched to ' . $admin->pending_email . '.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return redirect()->route('admin.profile')->with([
            'message' => $msg,
            'alert-type' => 'success',
        ])->with('open_email_verify_modal', true)->with('pending_email', $admin->pending_email);
    }

    public function cancelPendingEmail()
    {
        $admin = Auth::guard('admin')->user();
        if ($admin && !empty($admin->pending_email)) {
            $pending = $admin->pending_email;
            $admin->pending_email = null;
            $admin->save();

            Cache::forget('admin_pending_email_otp_' . $admin->id);
            Cache::forget('admin_pending_email_resend_' . $admin->id);

            return redirect()->route('admin.profile')->with([
                'message' => 'Pending email change to ' . $pending . ' has been cancelled. Your active email remains ' . $admin->email . '.',
                'alert-type' => 'info',
            ]);
        }

        return redirect()->route('admin.profile');
    }

    public function AdminPasswordUpdate(Request $request)
    {
        $validateData = $request->validate([
            'currentpassword' => 'required',
            'password' => 'required|confirmed|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/',
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        ]);

        $adminid = Auth::guard('admin')->id();
        $admindata = Admin::findOrFail($adminid);

        $hashedpassword = $admindata->password;
        if (Hash::check($request->currentpassword, $hashedpassword)) {
            $admindata->password = Hash::make($request->password);
            $admindata->must_reset_password = false;
            $admindata->save();
            Auth::guard('admin')->logout();
            $request->session()->regenerateToken();
            return redirect()->route('admin.login')->with([
                'message' => 'Password updated successfully. Please log in again.',
                'action' => 'success',
            ]);
        } else {
            $notification = [
                'message' => 'Current password is incorrect',
                'alert-type' => 'error',
                'action' => 'error',
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function showResetRequiredPassword()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || empty($admin->must_reset_password)) {
            return redirect()->route('admin.dashboard');
        }

        return view('backend.auth.reset-password-required', compact('admin'));
    }

    public function updateResetRequiredPassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/',
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        ]);

        $admin->password = Hash::make($request->password);
        $admin->must_reset_password = false;
        $admin->save();

        $redirectUrl = method_exists($admin, 'getRedirectUrl') ? $admin->getRedirectUrl() : route('admin.dashboard');

        $notification = [
            'message' => 'Your password has been successfully set. Welcome to the admin portal.',
            'alert-type' => 'success',
        ];

        return redirect()->to($redirectUrl)->with($notification);
    }
}
