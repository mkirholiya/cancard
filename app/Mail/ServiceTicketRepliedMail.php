<?php

namespace App\Mail;

use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use App\Services\EmailTemplateService;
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
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Update on Ticket #' . $this->ticket->ticket_number . ': ' . $this->ticket->subject . ' - ' . $appName;

        $ticketUrl = $this->isToAdmin
            ? url('/admin/service-tickets/' . $this->ticket->id)
            : url('/service/tickets/' . $this->ticket->id);

        $rendered = EmailTemplateService::render('service_ticket_reply', [
            'customer_name'   => $this->recipientName,
            'user_name'       => $this->recipientName,
            'ticket_number'   => $this->ticket->ticket_number,
            'ticket_subject'  => $this->ticket->subject,
            'responder_name'  => $this->ticketResponse->sender_name ?? 'Service Team',
            'responder_role'  => ucfirst($this->ticketResponse->sender_type ?? 'Staff'),
            'reply_message'   => nl2br(e($this->ticketResponse->message ?? '')),
            'ticket_url'      => $ticketUrl,
            'app_name'        => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            $mail = $this->subject($rendered['subject'])
                         ->view('emails.dynamic', [
                             'subject' => $rendered['subject'],
                             'content' => $rendered['content'],
                         ]);
        } else {
            $mail = $this->subject($defaultSubject)->markdown('emails.service-reply-notification');
        }

        if (!empty($this->ticketResponse->file_path)) {
            $paths = is_array($this->ticketResponse->file_path) ? $this->ticketResponse->file_path : [$this->ticketResponse->file_path];
            foreach ($paths as $path) {
                $fullPath = storage_path('app/public/' . $path);
                if (file_exists($fullPath)) {
                    $mail->attach($fullPath);
                }
            }
        }

        return $mail;
    }
}
