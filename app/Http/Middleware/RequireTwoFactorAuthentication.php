<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequireTwoFactorAuthentication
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
        if (app()->environment(['local', 'development'])) {
            return $next($request);
        }

        $user = Auth::guard('admin')->user();

        if ($user && $user->two_factor_secret && !$user->two_factor_confirmed_at) {
            return redirect()->route('admin.2fa.challenge');
        }

        return $next($request);
    }
}
