@component('mail::message')
New service ticket ({{ $ticket->ticket_number }}) has been submitted. Please see the details below and login to review any attachments.

Name: {{ $ticket->contact_name }}

Company name: {{ $ticket->company_name }}

Email: {{ $ticket->email }}

Phone: {{ $ticket->phone }}

Product: {{ $ticket->product_name }}
@if(!empty($ticket->manufacture))

Manufacturer: {{ $ticket->manufacture }}
@endif

Serial number: {{ $ticket->serial_number }}

@if(!empty($ticket->customer_no ?: $ticket->reference_no))

Customer No: {{ $ticket->customer_no ?: $ticket->reference_no }}
@endif

Sub: {{ $ticket->subject }}
@if(!empty($ticket->tracking_no))

Tracking No: {{ $ticket->tracking_no }}
@endif
@if(!empty($ticket->tracking_company))

Tracking Company: {{ $ticket->tracking_company }}
@endif

Message:
{!! nl2br(e($ticket->description)) !!}

Image / Video: {{ !empty($ticket->file_path) ? 'Uploaded (please log in to admin panel to view)' : 'none' }}
@endcomponent
