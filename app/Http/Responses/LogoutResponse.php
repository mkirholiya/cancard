<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;

class LogoutResponse implements LogoutResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        // For admin logout, redirect to admin login page
        if ($request->is('admin/*') || $request->is('admin')) {
            return redirect()->route('admin.login');
        }

        // For regular users, redirect to homepage or login
        return redirect()->route('login');
    }
}
