<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCustomerRegisteredNotification extends Notification
{
    use Queueable;

    /** @var int */
    protected $userId;

    /** @var string */
    protected $name;

    /** @var string */
    protected $email;

    /** @var string */
    protected $customerId;

    public function __construct(int $userId, string $name, string $email, string $customerId)
    {
        $this->userId = $userId;
        $this->name = $name;
        $this->email = $email;
        $this->customerId = $customerId;
    }

    /**
     * @param  mixed  $notifiable
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * @param  mixed  $notifiable
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
    {
        return [
            'type' => 'customer_registered',
            'title' => 'New customer registration',
            'body' => $this->name.' ('.$this->email.') registered — customer #'.$this->customerId.' is pending approval.',
            'action_url' => route('editcustomer', $this->userId),
        ];
    }
}
