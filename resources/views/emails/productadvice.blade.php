@component('mail::message')
# Hello Admin,

A new product request has been submitted. Here are the details:

**Name:** {{ $data['name'] }}

**Email:** {{ $data['email'] }}

**Phone Number:** {{ $data['phone_number'] }}

**Company Name:** {{ $data['company_name'] ?? 'N/A' }}

**Business Name:** {{ $data['business_name'] ?? 'N/A' }}

**Message:**
{!! nl2br($data['message']) !!}

@if(isset($data['image']) && $data['image'])
**Image:** An image was uploaded with this request. You can view it in the admin panel.
@endif

**Status:** {{ $data['status'] ?? 'pending' }}

Please review this request and take appropriate action.

Thanks,

{{ config('app.name') }}
@endcomponent
