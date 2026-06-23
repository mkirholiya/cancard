<?php

namespace App\Mail;

use App\Models\ServiceTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceTicketCustomerNotificationMail extends Mailable implements ShouldQueue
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
        $subject = 'Service Request Acknowledgment: ' . $this->ticket->ticket_number;

        return $this->subject($subject)->markdown('emails.service-ticket-customer-notification');
    }
}
