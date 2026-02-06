@component('mail::message')

{{-- Body --}}
# New Newsletter Subscription

A new customer has subscribed to our newsletter.

Email: {{ $email }}

@if (!empty($fullname))
Name: {{ $fullname }}
@endif

@if (!empty($company))
Company: {{ $company }}
@endif

@if (!empty($phoneno))
Phone: {{ $phoneno }}
@endif

@if (!empty($posttitle))
Title: {{ $posttitle }}
@endif

@if (!empty($corporateaddress))
Address: {{ $corporateaddress }}
@endif

Subscription Date (mm-dd-yyyy): {{ now()->format('m-d-Y H:i:s') }}

[View All Subscribers]({{ config('app.url') . '/admin/subscribers' }})

{{-- Footer --}}
Thanks,

{{ config('app.name') }}

@endcomponent
