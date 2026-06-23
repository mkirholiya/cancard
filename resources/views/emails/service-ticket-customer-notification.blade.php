@component('mail::message')
Dear {{ $ticket->contact_name }}, 
Thank you for submitting your service request. 
Your ticket number is {{ $ticket->ticket_number }}. 
Someone from the service team will contact you for next steps. 
Please login to your cancard.com account to review updates and status. 

Thank you.
@endcomponent
