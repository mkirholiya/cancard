<?php

namespace App\Notifications;

use App\Mail\RefundMail;
use App\Models\Order;
use App\Models\Refund;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RefundProcessedNotification extends Notification
{
    use Queueable;

    public Order $order;
    public Refund $refund;
    public bool $sendToCustomer;

    public function __construct(Order $order, Refund $refund, bool $sendToCustomer = true)
    {
        $this->order = $order;
        $this->refund = $refund;
        $this->sendToCustomer = $sendToCustomer;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new RefundMail($this->order, $this->refund, $this->sendToCustomer))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
