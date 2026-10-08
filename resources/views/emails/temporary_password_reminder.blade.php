@component('mail::message')
    # Hello {{ $user->name }},

    This is a reminder that the temporary password for your **{{ config('app.name', 'Cancard') }}** account will expire
    **{{ $daysRemainingText }}**.

    @component('mail::button', ['url' => $loginUrl])
        Sign In to Change Password
    @endcomponent

    If you have any questions, please contact **{{ $contactEmail }}** or our support team.

    Thanks,<br>
    {{ config('app.name', 'Cancard') }}
@endcomponent
