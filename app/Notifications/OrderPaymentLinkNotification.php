<?php

namespace App\Notifications;

use App\Mail\OrderPaymentLinkMail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderPaymentLinkNotification extends Notification
{
    use Queueable;

    public Order $order;
    public string $paymentLink;

    public function __construct(Order $order, string $paymentLink)
    {
        $this->order = $order;
        $this->paymentLink = $paymentLink;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new OrderPaymentLinkMail($this->order, $this->paymentLink))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
