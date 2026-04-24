<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class ProductBrochureUserNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;
    protected $name;
    protected $lang;
    protected $filePath;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($product, $name, $lang, $filePath)
    {
        $this->product = $product;
        $this->name = $name;
        $this->lang = $lang;
        $this->filePath = $filePath;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $subject = ($this->lang == 'en') ? 'Your requested brochure for ' . $this->product->productname : 'Votre brochure demandée pour ' . $this->product->productname;
        
        $mail = (new MailMessage)
                    ->subject($subject)
                    ->greeting(($this->lang == 'en') ? 'Hello ' . $this->name . ',' : 'Bonjour ' . $this->name . ',')
                    ->line(($this->lang == 'en') 
                        ? 'Thank you for your interest in ' . $this->product->productname . '. Please find the brochure attached to this email.'
                        : 'Merci de votre intérêt pour ' . $this->product->productname . '. Veuillez trouver la brochure jointe à cet e-mail.')
                    ->attach(Storage::disk()->path($this->filePath), [
                        'as' => basename($this->filePath),
                        'mime' => 'application/pdf',
                    ]);

        if ($this->lang == 'en') {
            $mail->line('If you have any questions, feel free to contact us.');
        } else {
            $mail->line('Si vous avez des questions, n\'hésitez pas à nous contacter.');
        }

        return $mail;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
