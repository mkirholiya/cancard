@component('mail::message')
# Hello {{ $admin ? $admin->name : 'Administrator' }},

A sign-in attempt was initiated for your **{{ $appName }} Admin Account**.

Your Two-Factor Authentication verification code is:

@component('mail::panel')
<div style="text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #1e3a8a;">
{{ $otp }}
</div>
@endcomponent

This code is valid for **10 minutes** and can only be used once.

> **Security Note:** Cancard admin authentication is strictly restricted to company email addresses. Never share this verification code with anyone.

If you did not attempt to sign in to the Cancard Admin Portal, please contact IT Security immediately.

Regards,  
**{{ $appName }} Security Team**
@endcomponent
