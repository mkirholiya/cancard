@component('mail::message')
@php
$fullname = $data['name'];
$purchasedoc = $data['purchasedoc'];
$email = $data['email'];
$phoneno = $data['phoneno'];
$sendtocustomer = $data['sendtocustomer'];
@endphp

@if($sendtocustomer == 0)
You have received an PO request from {{$fullname}}
Fullname : {{$fullname}}
Email : {{$email}}
Phone : {{$phoneno}}
Purchase Order : <a href="{{ asset('storage/uploads/orders/'.$purchasedoc) }}">Click Here</a>
@else
 Purchase Order : <a href="{{ asset('storage/uploads/orders/'.$purchasedoc) }}">Click Here</a>
@endif


Thanks,

{{ config('app.name') }}
@endcomponent
