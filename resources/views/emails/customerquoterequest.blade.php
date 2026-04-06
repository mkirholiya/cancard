@component('mail::message')
@php
$email=$data['email'];
$quoteno=$data['quoteno'];
$fullname=$data['firstname'].' '.$data['lastname'];
$comment= nl2br($data['comment']);
$quoteitems=$data['quoteitems'];

@endphp
# Hello {{$fullname}},
We Have recieved your quote request. We will get back to you soon
Here are the details of your request:
Quote No: {{$quoteno}}
Name: {{$fullname}}
Email: {{$email}}
Message:
{!! $comment !!}

#Items
@component('mail::table')
| Product Name | Accessories | Qty |
| :------------- | :------------- | :------------- |
@foreach ($quoteitems as $quoteitem)
| <a href="{{ route('productdetail', $quoteitem->slug) }}">{{ Str::limit($quoteitem->productname, 60) }}</a> | {{ !empty($quoteitem->accessories_label) ? Str::limit($quoteitem->accessories_label, 120) : '—' }} | {{ $quoteitem->qty }}
@endforeach
@endcomponent

Thanks,

{{ config('app.name') }}
@endcomponent
