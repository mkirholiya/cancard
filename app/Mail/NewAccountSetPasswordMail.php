<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAccountSetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $resetUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $token)
    {
        $this->user = $user;
        $this->resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $appName = config('app.name', 'Cancard');
        $defaultSubject = "Welcome to {$appName} - Set Your Password";

        return $this->subject($defaultSubject)
                    ->markdown('emails.new_account_set_password', [
                        'user' => $this->user,
                        'resetUrl' => $this->resetUrl,
                        'app_name' => $appName,
                    ]);
    }
}
