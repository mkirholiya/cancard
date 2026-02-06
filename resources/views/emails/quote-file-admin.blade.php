@component('mail::message')

@php
$customer_id = $data['customer_id'] ?? null;
$email = $data['email'] ?? null;
$fullname = $data['name'] ?? null;
$phoneno = $data['phoneno'] ?? null;
$company = $data['company'] ?? null;
$posttitle = $data['posttitle'] ?? null;
$corporateaddress = $data['corporateaddress'] ?? null;
@endphp

{{-- Body --}}
# New Quote File Uploaded

A new quote file has been uploaded and sent to the customer.

Quote: {{ $quote->quoteno }}

Customer: {{ $quote->firstname }} {{ $quote->lastname }}

Email: {{ $quote->email }}

@if (!empty($customMessage))

@if (strlen($customMessage) > 100)
@foreach (explode("\n", wordwrap($customMessage, 20)) as $line)
{{ $line }}
@endforeach
@else
{{ $customMessage }}
@endif

@endif

The quote file is attached to this email.


[View Quote]({{ config('app.url') . '/admin/quotedetail/' . $quote->id }})


{{-- Footer --}}
Thanks,

{{ config('app.name') }}

@endcomponent
