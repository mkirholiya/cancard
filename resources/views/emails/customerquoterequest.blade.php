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
| Product Name         | Quantity         |
 | :------------- | :------------- |
@foreach ($quoteitems as $quoteitem)
    @if (in_array($quoteitem->catids, [96, 97, 98, 99]))
 |      <a href="{{route('productdetails',$quoteitem->slug)}}">{{ Str::limit($quoteitem->productname, 60) }}</a> | {{$quoteitem->qty}}
    @else
        <a href="{{route('productdetail',$quoteitem->slug)}}">{{ Str::limit($quoteitem->productname, 60) }}</a> | {{$quoteitem->qty}}
    @endif
 @endforeach
@endcomponent

Thanks,

{{ config('app.name') }}
@endcomponent
