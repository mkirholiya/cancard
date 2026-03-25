@component('mail::message')
    @php

        $customer_id = $data['customer_id'];
        $email = $data['email'];
        $fullname = $data['name'];
        $phoneno = $data['phoneno'];
        $company = $data['company'];
        $posttitle = $data['posttitle'];
        $corporateaddress = $data['corporateaddress'] ?? '';
    @endphp
    # Hello {{ $fullname }},
    Thank you for submitting your registration request.
    You will receive a notification once your account
    has been approved by Cancard Admin team.
    We look forward to working with you!
    Following are the details you filled
    Customer ID: {{ $customer_id }}
    Name: {{ $fullname }}
    Email: {{ $email }}
    Phone No: {{ $phoneno }}
    Company: {{ $company }}
    Post Title: {{ $posttitle }}
    Corporate Address: {{ $corporateaddress }}

    Thanks,

    {{ config('app.name') }}
@endcomponent
