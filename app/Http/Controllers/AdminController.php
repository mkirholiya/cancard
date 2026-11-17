<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Routing\Pipeline;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Actions\Fortify\AttemptToAuthenticate;
use App\Mail\AdminTwoFactorOtpMail;
use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;
use App\Actions\Fortify\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\LoginViewResponse;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\LoginRequest;

class AdminController extends Controller
{
    /**
     * The guard implementation.
     *
     * @var \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected $guard;

    /**
     * Create a new controller instance.
     *
     * @param  \Illuminate\Contracts\Auth\StatefulGuard  $guard
     * @return void
     */
    public function __construct(StatefulGuard $guard)
    {
        $this->guard = $guard;

    }

    public function loginForm(){
    	return view('auth.admin-login', ['guard' => 'admin']);
    }

    /**
     * Show the login view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Laravel\Fortify\Contracts\LoginViewResponse
     */
    public function create(Request $request): LoginViewResponse
    {
        return app(LoginViewResponse::class);
    }

    /**
     * Attempt to authenticate a new session.
     *
     * @param  \Laravel\Fortify\Http\Requests\LoginRequest  $request
     * @return mixed
     */
    public function store(LoginRequest $request)
    {
        $wantsJson = $request->expectsJson() || $request->ajax();

        $email = strtolower(trim((string) $request->email));

        // Enforce company email restriction
        if (!Str::endsWith($email, '@cancard.com')) {
            $message = 'Authentication is only permitted with an authorized company email address (@cancard.com).';
            if ($wantsJson) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            throw ValidationException::withMessages([
                'email' => [$message],
            ]);
        }

        // Find admin by email
        $admin = \App\Models\Admin::where('email', $email)->first();

        if ($admin &&
            Hash::check($request->password, $admin->password) &&
            $admin->status === 'Active') {

            // Bypass Two-Factor Authentication verification if APP_ENV is local or development
            if (app()->environment(['local', 'development'])) {
                if (empty($admin->email_verified_at)) {
                    $admin->email_verified_at = now();
                    $admin->save();
                }

                Auth::guard('admin')->login($admin, $request->filled('remember'));
                $request->session()->regenerate();
                $request->session()->forget('url.intended');
                session()->put(['admin.two_factor_confirmed_at' => now()]);

                if (!empty($admin->must_reset_password)) {
                    if ($wantsJson) {
                        return response()->json([
                            'success' => true,
                            'message' => __('Please reset your password to continue.'),
                            'redirect' => route('admin.password.must_reset'),
                        ]);
                    }

                    return redirect()->route('admin.password.must_reset');
                }

                $redirectUrl = method_exists($admin, 'getRedirectUrl') ? $admin->getRedirectUrl() : route('admin.dashboard');

                if ($wantsJson) {
                    return response()->json([
                        'success' => true,
                        'message' => __('Signed in successfully.'),
                        'redirect' => $redirectUrl,
                    ]);
                }

                return redirect()->to($redirectUrl);
            }

            // Compulsory Email OTP verification for all admin logins
            $request->session()->put([
                'login.id' => $admin->getKey(),
                'login.remember' => $request->filled('remember'),
                'admin.2fa.email' => $admin->email,
            ]);

            // Generate 6-digit OTP
            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiresAt = now()->addMinutes(10);

            Cache::put('admin_2fa_otp_' . $admin->id, [
                'otp' => $otp,
                'attempts' => 0,
                'expires_at' => $expiresAt,
            ], $expiresAt);

            Cache::put('admin_2fa_resend_' . $admin->id, true, now()->addSeconds(60));

            try {
                Mail::to($admin->email)->send(new AdminTwoFactorOtpMail($otp, $admin));
            } catch (\Exception $e) {
                Log::error('Admin 2FA OTP Email Dispatch Error: ' . $e->getMessage());
            }

            Log::info("Admin 2FA OTP Generated for {$admin->email}: {$otp}");

            if ($wantsJson) {
                return response()->json([
                    'success' => true,
                    'message' => __('Verification code sent to your company email.'),
                    'redirect' => route('admin.2fa.challenge'),
                ]);
            }

            return redirect()->route('admin.2fa.challenge');
        }

        $message = trans('auth.failed');

        if ($wantsJson) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        throw ValidationException::withMessages([
            'email' => [$message],
        ]);
    }

    /**
     * Get the authentication pipeline instance.
     *
     * @param  \Laravel\Fortify\Http\Requests\LoginRequest  $request
     * @return \Illuminate\Pipeline\Pipeline
     */
    protected function loginPipeline(LoginRequest $request)
    {
        if (Fortify::$authenticateThroughCallback) {
            return (new Pipeline(app()))->send($request)->through(array_filter(
                call_user_func(Fortify::$authenticateThroughCallback, $request)
            ));
        }

        if (is_array(config('fortify.pipelines.login'))) {
            return (new Pipeline(app()))->send($request)->through(array_filter(
                config('fortify.pipelines.login')
            ));
        }

        return (new Pipeline(app()))->send($request)->through(array_filter([
            config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,
            Features::enabled(Features::twoFactorAuthentication()) ? RedirectIfTwoFactorAuthenticatable::class : null,
            AttemptToAuthenticate::class,
            PrepareAuthenticatedSession::class,
        ]));
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Laravel\Fortify\Contracts\LogoutResponse
     */
    public function destroy(Request $request): LogoutResponse
    {
        $this->guard->logout();

        // Do not invalidate the whole session — frontend users share the same session cookie.
        $request->session()->regenerateToken();

        return app(LogoutResponse::class);
    }
}

