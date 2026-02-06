@component('mail::message')
@php
$email = $data['email'];
$fullname = $data['fullname'];
$comment = nl2br($data['comment']);
$phoneno = $data['phoneno'];
@endphp
# Hello Admin,
Here are the details:
Name: {{$fullname}}
Email: {{$email}}
Phone No: {{$phoneno}}
Message:
{!! $comment !!}

Thanks,

{{ config('app.name') }}
@endcomponent
