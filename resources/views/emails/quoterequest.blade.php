@component('mail::message')
@php
$email=$data['email'];
$quoteno=$data['quoteno'];
$fullname=$data['firstname'].' '.$data['lastname'];
$comment= nl2br($data['comment']);
$quoteitems=$data['quoteitems'];

@endphp
# Hello Admin,
Here are the details:
Quote No: {{$quoteno}}
Name: {{$fullname}}
Email: {{$email}}
Message:
{!! $comment !!}

#Items


@component('mail::table')
| Product Name         | Quantity         |
 | :------------- | :------------- |
@foreach ($quoteitems as $quoteitem)
 |      <a href="{{route('productdetail',$quoteitem->slug)}}">{{ Str::limit($quoteitem->productname, 60) }}</a> | {{$quoteitem->qty}}
 @endforeach

@endcomponent
Thanks,

{{ config('app.name') }}
@endcomponent
