<?php

namespace App\Notifications;

use App\Mail\ServiceTicketAssignedMail;
use App\Models\Admin;
use App\Models\ServiceTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ServiceTicketAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public ServiceTicket $ticket;
    public Admin $subAdmin;

    public function __construct(ServiceTicket $ticket, Admin $subAdmin)
    {
        $this->ticket = $ticket;
        $this->subAdmin = $subAdmin;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new ServiceTicketAssignedMail($this->ticket, $this->subAdmin))
            ->mailer('service')
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
