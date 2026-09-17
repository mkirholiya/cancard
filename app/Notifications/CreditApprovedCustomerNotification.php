<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CreditApprovedCustomerNotification extends Notification
{
    use Queueable;

    public User $user;
    public ?Order $order;

    /**
     * Create a new notification instance.
     *
     * @param User $user
     * @param Order|null $order
     */
    public function __construct(User $user, ?Order $order = null)
    {
        $this->user = $user;
        $this->order = $order ?? $user->orders()->whereIn('status', ['pending', 'awaiting_payment'])->latest()->first();
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        $companyName  = $this->user->company ?: 'Your Company';
        $customerName = $this->user->name ?: 'Customer';
        $customerNo   = $this->user->customerno ?: ($this->user->customer_id ?: 'N/A');

        $actionUrl = $this->order
            ? route('checkout.payment', $this->order->id)
            : route('homepage');

        $actionText = $this->order
            ? 'Complete Order with Purchase Order'
            : 'Explore Products & Shop Now';

        return (new MailMessage)
            ->subject('Credit Approval Confirmed - Purchase Order Payment Enabled (' . config('app.name') . ')')
            ->markdown('emails.credit_approved_customer', [
                'user'         => $this->user,
                'order'        => $this->order,
                'customerName' => $customerName,
                'companyName'  => $companyName,
                'customerNo'   => $customerNo,
                'actionUrl'    => $actionUrl,
                'actionText'   => $actionText,
            ]);
    }
}
