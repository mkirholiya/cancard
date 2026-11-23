<?php

namespace App\Mail;

use App\Models\User;
use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerWelcomeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $temporaryPassword;
    public $loginUrl;
    public $expiryDays;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\User  $user
     * @param  string  $temporaryPassword
     * @param  int  $expiryDays
     * @return void
     */
    public function __construct(User $user, string $temporaryPassword, int $expiryDays = 30)
    {
        $this->user = $user;
        $this->temporaryPassword = $temporaryPassword;
        $this->loginUrl = route('login');
        $this->expiryDays = $expiryDays;
        $this->connection = 'database';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Cancard');
        $defaultSubject = "Welcome to {$appName} - Your Account Credentials";

        $rendered = EmailTemplateService::render('customer_welcome', [
            'customer_name'      => $this->user->name,
            'user_name'          => $this->user->name,
            'customer_email'     => $this->user->email,
            'user_email'         => $this->user->email,
            'temporary_password' => $this->temporaryPassword,
            'login_url'          => $this->loginUrl,
            'expiry_days'        => $this->expiryDays,
            'app_name'           => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)
                    ->markdown('emails.customer_welcome', [
                        'user'              => $this->user,
                        'temporaryPassword' => $this->temporaryPassword,
                        'loginUrl'          => $this->loginUrl,
                        'expiryDays'        => $this->expiryDays,
                    ]);
    }
}
