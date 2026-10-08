<?php

namespace App\Notifications;

use App\Mail\ServiceTicketCustomerNotificationMail;
use App\Mail\ServiceTicketInternalNotificationMail;
use App\Models\ServiceTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ServiceTicketCreatedNotification extends Notification
{
    use Queueable;

    public ServiceTicket $ticket;
    public bool $isCustomer;

    public function __construct(ServiceTicket $ticket, bool $isCustomer = false)
    {
        $this->ticket = $ticket;
        $this->isCustomer = $isCustomer;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $mailable = $this->isCustomer
            ? new ServiceTicketCustomerNotificationMail($this->ticket)
            : new ServiceTicketInternalNotificationMail($this->ticket);

        return $mailable->mailer('service')
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
