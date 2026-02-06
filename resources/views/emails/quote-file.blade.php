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
# Your Quote {{ $quote->quoteno }} - Ready for Review

Dear {{ $quote->firstname }},

Thank you for your quote request. Your quote is attached for review.

@if (!empty($customMessage))
@if (strlen($customMessage) > 100)
@foreach (explode("\n", wordwrap($customMessage, 20)) as $line)
{{ $line }}
@endforeach
@else
{{ $customMessage }}
@endif
@endif

If you have questions or want to proceed, please contact us anytime.

Thank you for choosing us.

{{-- Footer --}}
Thanks,

{{ config('app.name') }}

@endcomponent
