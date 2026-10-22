<?php

namespace App\Mail;

use App\Models\ServiceTicket;
use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceTicketCustomerNotificationMail extends Mailable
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
        $fromAddress = config('mail.mailers.service.from.address', config('mail.from.address'));
        $fromName = config('mail.mailers.service.from.name', config('mail.from.name'));
        $this->from($fromAddress, $fromName);

        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Service Ticket #' . $this->ticket->ticket_number . ' Received - ' . $appName;

        $rendered = EmailTemplateService::render('service_ticket_customer', [
            'customer_name'  => $this->ticket->contact_name ?? 'Customer',
            'user_name'      => $this->ticket->contact_name ?? 'Customer',
            'ticket_number'  => $this->ticket->ticket_number,
            'ticket_subject' => $this->ticket->subject ?? 'Service Request',
            'app_name'       => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)->markdown('emails.service-ticket-customer-notification');
    }
}
