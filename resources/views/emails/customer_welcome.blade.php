@component('mail::message')
    # Hello {{ $user->name }},

    Thanks for your registration request your account is now active.
    Please use the credentials below to login.

    @component('mail::panel')
        **Email / Username:** `{{ $user->email }}`
        **Temporary Password:** `{{ $temporaryPassword }}`
    @endcomponent

    @component('mail::button', ['url' => $loginUrl])
        Sign In to Your Account
    @endcomponent

    > **Important Security Notice:**
    > For your security, please change your password within 30 days.
    > If you have any questions or require assistance, please feel free to contact our support team.

    Thanks,<br>
    {{ config('app.name', 'Cancard') }}
@endcomponent
