@component('mail::message')
# Verify Your Email Address

Thank you for starting your registration with {{ config('app.name', 'Cancard') }}. Please use the one-time verification code **{{ $otp }}** to verify your email address.

⏱ This code expires in **10 minutes**

Never share this verification code with anyone. {{ config('app.name', 'Cancard') }} representatives will never ask for your code.

---

If you did not request this verification code, you can safely disregard this email.
@endcomponent
