<?php

namespace App\Notifications;

use App\Mail\ServiceTicketRepliedMail;
use App\Models\ServiceTicket;
use App\Models\ServiceTicketResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ServiceTicketRepliedNotification extends Notification
{
    use Queueable;

    public ServiceTicket $ticket;
    public ServiceTicketResponse $response;
    public string $recipientName;
    public bool $isToAdmin;

    public function __construct(ServiceTicket $ticket, ServiceTicketResponse $response, string $recipientName, bool $isToAdmin = false)
    {
        $this->ticket = $ticket;
        $this->response = $response;
        $this->recipientName = $recipientName;
        $this->isToAdmin = $isToAdmin;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new ServiceTicketRepliedMail($this->ticket, $this->response, $this->recipientName, $this->isToAdmin))
            ->mailer('service')
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
