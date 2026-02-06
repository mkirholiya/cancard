@component('mail::message', ['otp' => $otp])
# Hello User,
Your One Time Password (OTP) for contact form verification is:

{{ $otp }}

This OTP is valid for 10 minutes. Please do not share this OTP with anyone.

If you didn't request this OTP, please ignore this email.

Thanks,

{{ config('app.name') }}
@endcomponent
