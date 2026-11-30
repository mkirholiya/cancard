<?php

namespace App\Providers;

use Illuminate\Contracts\Auth\StatefulGuard;
use App\Actions\Fortify\AttemptToAuthenticate;
use App\Actions\Fortify\RedirectIfTwoFactorAuthenticatable;
use App\Http\Controllers\AdminController;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\LoginRequest;
use App\Models\User;
use Hash;
use Auth;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
       $this->app->when([AdminController::class, AttemptToAuthenticate::class, RedirectIfTwoFactorAuthenticatable::class ])
            ->needs(StatefulGuard::class)
            ->give(function(){
                return Auth::guard('admin');
            });

        // Register custom LogoutResponse for admin logout
        $this->app->singleton(
            \Laravel\Fortify\Contracts\LogoutResponse::class,
            \App\Http\Responses\LogoutResponse::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::authenticateUsing(function (LoginRequest $request) {
            // Detect if this is admin login by checking the current route name
            $isAdminLogin = $request->routeIs('admin.login');

            if ($isAdminLogin) {
                $admin = \App\Models\Admin::where('email', $request->email)->first();

                if ($admin && Hash::check($request->password, $admin->password)) {
                    if ($admin->status !== 'Active') {
                        throw ValidationException::withMessages([
                            'email' => ['Your account is inactive. Please contact the administrator.'],
                        ]);
                    }
                    return $admin;
                }
            } else {
                // Regular user authentication
                $user = User::where('email', $request->email)->first();

                if ($user && Hash::check($request->password, $user->password)) {
                    if ((int) $user->status !== 1) {
                        $message = (int) $user->status === 2
                            ? 'Your account is pending approval. Our team will review your registration and contact you once it is approved.'
                            : 'Your account is inactive. Please contact our team for assistance.';

                        throw ValidationException::withMessages([
                            'email' => [$message],
                        ]);
                    }

                    // Update last_login for regular users
                    if (!session()->has('impersonated_by_admin')) {
                        $user->update(['last_login' => now()]);
                    }

                    return $user;
                }
            }

            return null;
        });

        Fortify::registerView(function () {
            $countries = \App\Models\Country::where('status', 'active')->get();

            $applications = \App\Models\Application::where('status', '1')->get();

            return view('auth.register', compact('countries', 'applications'));
        });

        $this->app->singleton(
            \Laravel\Fortify\Contracts\RegisterResponse::class,
            \App\Http\Responses\RegisterResponse::class,
        );
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
