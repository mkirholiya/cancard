<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerWelcomeMail extends Mailable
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
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Can-Card');
        $subject = "Welcome to {$appName} - Your Account Credentials";

        return $this->subject($subject)
                    ->markdown('emails.customer_welcome', [
                        'user'              => $this->user,
                        'temporaryPassword' => $this->temporaryPassword,
                        'loginUrl'          => $this->loginUrl,
                        'expiryDays'        => $this->expiryDays,
                    ]);
    }
}
