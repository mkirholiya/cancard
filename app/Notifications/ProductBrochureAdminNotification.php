<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductBrochureAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $requestData;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($requestData)
    {
        $this->requestData = $requestData;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        // If the notifiable is an Admin model, use database channel
        // If the notifiable is a string (AnonymousNotifiable from route), use mail channel
        if (is_string($notifiable) || ($notifiable instanceof \App\Models\Admin === false)) {
            return ['mail'];
        }
        
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Brochure Request: ' . $this->requestData['product_name'])
                    ->greeting('Hello Admin,')
                    ->line('A new brochure request has been submitted.')
                    ->line('**Product:** ' . $this->requestData['product_name'])
                    ->line('**Name:** ' . $this->requestData['name'])
                    ->line('**Email:** ' . $this->requestData['email'])
                    ->line('**Phone:** ' . ($this->requestData['contact_no'] ?? 'N/A'))
                    ->line('**Company:** ' . ($this->requestData['company_name'] ?? 'N/A'))
                    ->line('**Language:** ' . strtoupper($this->requestData['lang']))
                    ->action('View Brochure Requests', route('admin.brochure.requests'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $productName = $this->requestData['product_name'] ?? 'Product';
        $name = $this->requestData['name'] ?? 'Visitor';
        $email = $this->requestData['email'] ?? '';
        $company = !empty($this->requestData['company_name']) ? ' (' . $this->requestData['company_name'] . ')' : '';

        return [
            'type' => 'brochure_request',
            'title' => 'New brochure request: ' . $productName,
            'body' => $name . ($email ? ' (' . $email . ')' : '') . $company . ' requested a brochure for ' . $productName . '.',
            'product_id' => $this->requestData['product_id'] ?? null,
            'product_name' => $productName,
            'name' => $name,
            'email' => $email,
            'contact_no' => $this->requestData['contact_no'] ?? null,
            'company_name' => $this->requestData['company_name'] ?? null,
            'lang' => $this->requestData['lang'] ?? 'en',
            'message' => 'New brochure request for ' . $productName . ' from ' . $name,
            'action_url' => route('admin.brochure.requests'),
        ];
    }
}
