@component('mail::message')
# Welcome to {{ $app_name }}!

Hi {{ $user->name }},

A new account has been created for you. To get started, please set your password by clicking the button below.

@component('mail::button', ['url' => $resetUrl])
Set Your Password
@endcomponent

This link will expire in 60 minutes.

If you didn't create this account or have any questions, please contact our support team.

Thanks,<br>
{{ $app_name }}
@endcomponent
