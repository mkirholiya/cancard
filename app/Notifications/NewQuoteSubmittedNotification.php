<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewQuoteSubmittedNotification extends Notification
{
    use Queueable;

    /** @var int */
    protected $quoteId;

    /** @var string */
    protected $quoteNo;

    /** @var string */
    protected $email;

    /** @var string */
    protected $contactName;

    public function __construct(int $quoteId, string $quoteNo, string $email, string $contactName)
    {
        $this->quoteId = $quoteId;
        $this->quoteNo = $quoteNo;
        $this->email = $email;
        $this->contactName = $contactName;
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
            'type' => 'quote_submitted',
            'title' => 'New quote request',
            'body' => $this->quoteNo.' from '.$this->contactName.' ('.$this->email.').',
            'action_url' => route('adminmyquotedetail', $this->quoteId),
        ];
    }
}
