<?php

namespace App\Mail;

use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceTicketRepliedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public $ticketResponse;
    public $recipientName;
    public $isToAdmin;

    /**
     * Create a new message instance.
     *
     * @param ServiceTicket $ticket
     * @param ServiceTicketResponse $ticketResponse
     * @param string $recipientName
     * @param bool $isToAdmin
     * @return void
     */
    public function __construct(ServiceTicket $ticket, ServiceTicketResponse $ticketResponse, string $recipientName, bool $isToAdmin = false)
    {
        $this->ticket = $ticket;
        $this->ticketResponse = $ticketResponse;
        $this->recipientName = $recipientName;
        $this->isToAdmin = $isToAdmin;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Reply on Support Ticket: ' . $this->ticket->ticket_number . ' - ' . $this->ticket->subject;
        $mail = $this->subject($subject)->markdown('emails.service-reply-notification');

        if (!empty($this->ticketResponse->file_path)) {
            foreach ($this->ticketResponse->file_path as $path) {
                $fullPath = storage_path('app/public/' . $path);
                if (file_exists($fullPath)) {
                    $mail->attach($fullPath);
                }
            }
        }

        return $mail;
    }
}
