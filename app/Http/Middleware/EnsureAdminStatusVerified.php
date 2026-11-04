<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdminStatusVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $admin = Auth::guard('admin')->user();

        if ($admin) {
            // Account status check
            if ($admin->status !== 'Active') {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('admin.login')->withErrors([
                    'email' => 'Your account is inactive. Please contact the administrator.',
                ]);
            }

            // Email verification check (e.g. after super admin changed email)
            if (empty($admin->email_verified_at)) {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('admin.login')->withErrors([
                    'email' => 'Your email address was updated. Please sign in to verify your email via OTP.',
                ]);
            }

            // Password reset check for new admins
            if (!empty($admin->must_reset_password)) {
                if (!$request->routeIs('admin.password.must_reset') &&
                    !$request->routeIs('admin.password.must_reset.update') &&
                    !$request->routeIs('admin.logout')) {
                    return redirect()->route('admin.password.must_reset');
                }
            }
        }

        return $next($request);
    }
}

