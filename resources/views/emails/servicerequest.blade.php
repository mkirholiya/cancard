@component('mail::message')
@php

$fullname           = $data['fullname'] ?? '';
$email              = $data['email'] ?? '';
$phoneno            = $data['phoneno'] ?? '';
$company_name       = $data['company_name'] ?? '';
$address            = $data['address'] ?? '';
$product_name       = $data['product_name'] ?? '';
$product_type       = $data['product_type'] ?? '';
$issue              = $data['issue'] ?? '';
$visit_date         = $data['visit_date'] ?? '';
$service_type       = $data['service_type'] ?? '';
$comment            = nl2br($data['comment'] ?? '');
$product_image_path = $data['product_image_path'] ?? null;
@endphp

# Hello Admin,
Here are the details:

Name: {{ $fullname }}
Email: {{ $email }}
Phone No: {{ $phoneno }}
Company Name: {{ $company_name }}
Address (Service Location): {{ $address }}

Product Name: {{ $product_name }}
Product Type: {{ $product_type }}
Issue: {{ $issue }}
Visit Date: {{ $visit_date }}
Service Type: {{ $service_type }}

@if($product_image_path)
    Product Image: Attached to this email.
@endif

Message:
{!! $comment !!}

Thanks,

{{ config('app.name') }}
@endcomponent
