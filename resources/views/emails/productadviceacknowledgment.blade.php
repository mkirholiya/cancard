@component('mail::message')
# Thank You, {{ $data['name'] }}!

We've received your request and will get back to soon.

Thanks,
{{ config('app.name') }}
@endcomponent
