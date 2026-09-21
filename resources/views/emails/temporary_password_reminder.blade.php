@component('mail::message')
# Hello {{ $user->name }},

This is a reminder that the temporary password for your **{{ config('app.name', 'Cancard') }}** account will expire **{{ $daysRemainingText }}**.

@component('mail::button', ['url' => $loginUrl])
Sign In to Change Password
@endcomponent

> **Important Notice:**
> Once your temporary password expires, you will need to use the **Forgot Password** option on the login page to regain access.

If you have any questions, please contact **{{ $contactEmail }}** or our support team.

Thanks,<br>
{{ config('app.name', 'Can-Card') }}
@endcomponent
