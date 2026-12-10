<?php

namespace App\Notifications;

use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactRequestNotification extends Notification
{
    use Queueable;

    protected array $details;

    public function __construct(array $details)
    {
        $this->details = $details;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $name = trim($this->details['fullname'] ?? ($this->details['name'] ?? 'Website Visitor'));
        if (empty($name)) {
            $name = 'Website Visitor';
        }
        $email = $this->details['email'] ?? '';
        $company = trim((string) ($this->details['company'] ?? ''));
        $phone = $this->details['phoneno'] ?? ($this->details['phone'] ?? 'N/A');
        $message = $this->details['comment'] ?? ($this->details['message'] ?? '');
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'New lead from ' . $name;

        $rendered = EmailTemplateService::render('contact_request', [
            'customer_name'  => $name,
            'user_name'      => $name,
            'company'        => $company !== '' ? $company : 'N/A',
            'customer_email' => $email,
            'phone'          => $phone,
            'message'        => nl2br(e($message)),
            'app_name'       => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return (new MailMessage)
                ->subject($rendered['subject'])
                ->view('emails.dynamic', [
                    'subject'   => $rendered['subject'],
                    'content'   => $rendered['content'],
                    'preheader' => 'New lead from ' . $name,
                ]);
        }

        return (new MailMessage)
            ->subject($defaultSubject)
            ->view('emails.contactrequest', ['data' => $this->details]);
    }

    public function toArray($notifiable)
    {
        return [
            'fullname' => $this->details['fullname'] ?? null,
            'company' => $this->details['company'] ?? null,
            'email' => $this->details['email'] ?? null,
            'phoneno' => $this->details['phoneno'] ?? null,
            'message' => $this->details['comment'] ?? null,
        ];
    }
}
