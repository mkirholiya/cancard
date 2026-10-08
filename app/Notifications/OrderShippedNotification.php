<?php

namespace App\Notifications;

use App\Mail\OrderShippedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderShippedNotification extends Notification
{
    use Queueable;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new OrderShippedMail($this->order))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
