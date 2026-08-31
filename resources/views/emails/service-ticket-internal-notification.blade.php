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

Sub: {{ $ticket->subject }}

Message:
{!! nl2br(e($ticket->description)) !!}

Image / Video: {{ !empty($ticket->file_path) ? 'Uploaded (please log in to admin panel to view)' : 'none' }}
@endcomponent
