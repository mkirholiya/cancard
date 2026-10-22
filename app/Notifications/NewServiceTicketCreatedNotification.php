<?php

namespace App\Notifications;

use App\Models\ServiceTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewServiceTicketCreatedNotification extends Notification
{
    use Queueable;

    public $ticket;

    /**
     * Create a new notification instance.
     *
     * @param ServiceTicket $ticket
     */
    public function __construct(ServiceTicket $ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $contact = $this->ticket->contact_name ?: 'Customer';
        $company = !empty($this->ticket->company_name) ? ' (' . $this->ticket->company_name . ')' : '';
        $subject = $this->ticket->subject ? ': ' . $this->ticket->subject : '';

        return [
            'type' => 'service_ticket_created',
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'title' => 'New Service Ticket #' . $this->ticket->ticket_number,
            'body' => $contact . $company . ' submitted ticket #' . $this->ticket->ticket_number . $subject,
            'message' => 'New Service Ticket #' . $this->ticket->ticket_number . ' from ' . $contact,
            'action_url' => route('admin.service-tickets.show', $this->ticket->id),
        ];
    }
}
