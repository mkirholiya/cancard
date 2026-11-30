<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserStatusActive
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
        $user = Auth::guard('web')->user();

        if ($user) {
            // Refresh user from database to get latest status
            $user->refresh();

            // Account status check - user status must be 1 (active)
            if ((int) $user->status !== 1) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $message = (int) $user->status === 2
                    ? 'Your account is pending approval. Our team will review your registration and contact you once it is approved.'
                    : 'Your account is inactive. Please contact our team for assistance.';

                return redirect()->route('login')->with('notification', $message);
            }
        }

        return $next($request);
    }
}
