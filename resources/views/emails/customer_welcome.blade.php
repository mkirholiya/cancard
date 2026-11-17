@component('mail::message')
    # Hello {{ $user->name }},

    Your account has been created successfully. You can now login with the credentials below.

    @component('mail::panel')
        **Email:** `{{ $user->email }}`
        **Temporary Password:** `{{ $temporaryPassword }}`
    @endcomponent

    @component('mail::button', ['url' => $loginUrl])
        Sign In to Your Account
    @endcomponent

    > **⚠️ IMPORTANT - Mandatory Password Reset:**
    > For your account security, you will be required to set a new password on your first login.
    > This temporary password is valid for {{ $expiryDays }} days. Please log in and set your permanent password as soon as possible.

    If you have any questions or require assistance, please contact our support team.

    Thanks,<br>
    {{ config('app.name', 'Cancard') }}
@endcomponent
