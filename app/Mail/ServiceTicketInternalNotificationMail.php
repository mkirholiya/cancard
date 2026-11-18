<?php

namespace App\Mail;

use App\Models\ServiceTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceTicketInternalNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $ticket;

    /**
     * Create a new message instance.
     *
     * @param ServiceTicket $ticket
     * @return void
     */
    public function __construct(ServiceTicket $ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'New Service Ticket Submitted: ' . $this->ticket->ticket_number;
        $fromAddress = config('mail.mailers.service.from.address', config('mail.from.address'));
        $fromName = config('mail.mailers.service.from.name', config('mail.from.name'));

        return $this->from($fromAddress, $fromName)
            ->subject($subject)
            ->markdown('emails.service-ticket-internal-notification');
    }
}
