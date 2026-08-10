@component('mail::message')
Hello {{ $subAdmin->name }},

You have been assigned a service ticket.

**Ticket Number:** {{ $ticket->ticket_number }}  
**Customer Name:** {{ $ticket->contact_name }}  
**Company:** {{ $ticket->company_name }}  
**Email:** {{ $ticket->email }}  
**Phone:** {{ $ticket->phone }}  
**Product:** {{ $ticket->product_name }}  
**Serial Number:** {{ $ticket->serial_number }}  
**Subject:** {{ $ticket->subject }}  
**Status:** {{ $ticket->status }}  

**Description:**  
{!! nl2br(e($ticket->description)) !!}

@component('mail::button', ['url' => route('admin.service-tickets.show', $ticket->id)])
View Ticket Details
@endcomponent

Thanks,  
{{ config('app.name') }}
@endcomponent
