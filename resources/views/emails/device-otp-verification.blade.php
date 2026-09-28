@component('mail::message', ['otp' => $otp])
# Hello {{ $user->name ?? 'Customer' }},

We detected a sign-in attempt from a new or unverified device on your **{{ config('app.name') }}** account.

### Your Device Verification Code:
# **{{ $otp }}**

This code is valid for **10 minutes**. Please enter it on the verification screen to confirm your identity and authorize this device.

---

### Sign-in Attempt Details:
- **Device:** {{ $device->name ?? 'Unknown Device' }}
- **Browser:** {{ $device->browser ?? 'Unknown Browser' }}
- **Platform:** {{ $device->platform ?? 'Unknown OS' }}
- **IP Address:** {{ $device->last_ip ?? 'Unknown IP' }}
- **Time:** {{ now()->toFormattedDateString() }} {{ now()->format('h:i A T') }}

---

*If you did not attempt this sign-in, please change your password immediately and review your connected devices in your Security settings.*

Thanks,<br>
{{ config('app.name') }}
@endcomponent
