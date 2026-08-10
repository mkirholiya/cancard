<?php

namespace App\Mail;

use App\Models\Admin;
use App\Models\ServiceTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceTicketAssignedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $ticket;
    public $subAdmin;

    /**
     * Create a new message instance.
     *
     * @param ServiceTicket $ticket
     * @param Admin $subAdmin
     * @return void
     */
    public function __construct(ServiceTicket $ticket, Admin $subAdmin)
    {
        $this->ticket = $ticket;
        $this->subAdmin = $subAdmin;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Service Ticket Assigned to You: ' . $this->ticket->ticket_number;

        return $this->subject($subject)
                    ->markdown('emails.service-ticket-assigned');
    }
}
