<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
                'min:10',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
        ], [
            'password.regex' => 'The password must be at least 10 characters and contain at least one uppercase character, one number, and one special character.',
        ]);

        $resetUser = null;

        // Here we will attempt to reset the user's password. If it is successful we
        // will update their password and persist the user to the database. Otherwise
        // we will parse the error and return the response.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use (&$resetUser, $request) {
                $resetUser = $user;
                $user->forceFill([
                    'password' => Hash::make($request->password),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with the error message.
        if ($status == Password::PASSWORD_RESET) {
            // Auto-login the user after password reset
            if ($resetUser) {
                Auth::login($resetUser, true);
                return redirect()->route('orders')->with('success', 'Password has been reset successfully!');
            }
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);
    }
}
