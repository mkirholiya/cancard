<?php

namespace App\Mail;

use App\Models\Admin;
use App\Models\ServiceTicket;
use App\Services\EmailTemplateService;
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
        $fromAddress = config('mail.service_email', config('mail.mailers.service.from.address', config('mail.from.address')));
        $fromName = config('mail.mailers.service.from.name', config('mail.from.name'));
        $this->from($fromAddress, $fromName);

        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Ticket #' . $this->ticket->ticket_number . ' Assigned to You - ' . $appName;

        $rendered = EmailTemplateService::render('service_ticket_assigned', [
            'technician_name' => $this->subAdmin->name,
            'ticket_number'   => $this->ticket->ticket_number,
            'customer_name'   => $this->ticket->contact_name,
            'company_name'    => $this->ticket->company_name ?? 'N/A',
            'email'           => $this->ticket->email ?? 'N/A',
            'phone'           => $this->ticket->phone ?? 'N/A',
            'product_name'    => $this->ticket->product_name ?? 'N/A',
            'serial_number'   => $this->ticket->serial_number ?? 'N/A',
            'ticket_subject'  => $this->ticket->subject ?? 'Service Request',
            'status'          => ucfirst($this->ticket->status ?? 'Pending'),
            'description'     => nl2br(e($this->ticket->description ?? '')),
            'ticket_url'      => route('admin.service-tickets.show', $this->ticket->id),
            'app_name'        => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)
                    ->markdown('emails.service-ticket-assigned');
    }
}
