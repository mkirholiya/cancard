@component('mail::message')
    # Service Portal Verification

    Here is your OTP for the Cancard Service Portal:

    # {{ $otp }}

    Please enter this code on the verification page to log in or complete your registration.

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
