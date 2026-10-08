@component('mail::message')
    # Hello {{ $recipientName }},

    A new reply has been posted on the support ticket **{{ $ticket->ticket_number }}**: *{{ $ticket->subject }}*.

    **Posted By:** {{ $ticketResponse->sender_name }} ({{ ucfirst($ticketResponse->sender_type) }})

    ---

    **Message:**
    {!! nl2br(e($ticketResponse->message)) !!}

    ---

    @if (!empty($ticketResponse->file_path))
        *Attachments are included with this reply.*
    @endif

    @if ($isToAdmin)
        @component('mail::button', ['url' => url('/admin/service-tickets/' . $ticket->id)])
            View Ticket in Admin Portal
        @endcomponent
    @else
        @component('mail::button', ['url' => url('/service/tickets/' . $ticket->id)])
            View Ticket in Service Portal
        @endcomponent
    @endif

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
