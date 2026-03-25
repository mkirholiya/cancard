@component('mail::message')
@php

$customer_id=$data['customer_id'];
$email=$data['email'];
$fullname=$data['name'];
$phoneno=$data['phoneno'];
$company=$data['company'];
$posttitle=$data['posttitle'];
$corporateaddress=$data['corporateaddress'] ?? '';
@endphp
# Hello Admin,
Here are the details of new customer:
Customer ID: {{$customer_id}}
Name: {{$fullname}}
Email: {{$email}}
Phone No: {{$phoneno}}
Company: {{$company}}
Post Title: {{$posttitle}}
Corporate Address: {{$corporateaddress}}

Thanks,

{{ config('app.name') }}
@endcomponent
