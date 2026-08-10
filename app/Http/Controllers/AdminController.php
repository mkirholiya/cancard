<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Routing\Pipeline;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Actions\Fortify\AttemptToAuthenticate;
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

        // Find admin by email
        $admin = \App\Models\Admin::where('email', $request->email)->first();

        if ($admin &&
            Hash::check($request->password, $admin->password) &&
            $admin->status === 'Active') {

            // Check if 2FA is enabled
            if ($admin->two_factor_secret && in_array(\Laravel\Fortify\TwoFactorAuthenticatable::class, class_uses_recursive($admin))) {
                // Store session for 2FA
                $request->session()->put([
                    'login.id' => $admin->getKey(),
                    'login.remember' => $request->filled('remember'),
                ]);

                if ($wantsJson) {
                    return response()->json([
                        'success' => true,
                        'message' => __('Two-factor authentication required.'),
                        'redirect' => route('admin.2fa.challenge'),
                    ]);
                }

                return redirect()->route('admin.2fa.challenge');
            }

            // Login without 2FA
            Auth::guard('admin')->login($admin, $request->filled('remember'));
            $request->session()->regenerate();

            $defaultUrl = $admin->getRedirectUrl();
            if ($wantsJson) {
                $targetUrl = $request->session()->pull('url.intended', $defaultUrl);

                return response()->json([
                    'success' => true,
                    'message' => __('Logged in successfully.'),
                    'redirect' => $targetUrl,
                ]);
            }

            return redirect()->intended($defaultUrl);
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

