<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class TemporaryPasswordReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $daysRemaining;
    public $loginUrl;
    public $expiryDate;
    public $daysRemainingText;
    public $contactEmail;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\User  $user
     * @param  int  $daysRemaining
     * @return void
     */
    public function __construct(User $user, int $daysRemaining)
    {
        $this->user = $user;
        $this->daysRemaining = $daysRemaining;
        $this->loginUrl = route('login');
        $this->contactEmail = 'sales@cancard.com';

        if ($user->temporary_password_expires_at) {
            $this->expiryDate = $user->temporary_password_expires_at->format('F d, Y \a\t h:i A');
        } else {
            $this->expiryDate = now()->addDays($daysRemaining)->format('F d, Y');
        }

        if ($daysRemaining === 1) {
            $this->daysRemainingText = 'tomorrow (in 1 day)';
        } else {
            $this->daysRemainingText = "in {$daysRemaining} days";
        }
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Can-Card');
        $timeText = $this->daysRemaining === 1 ? 'Tomorrow' : "in {$this->daysRemaining} Days";
        $subject = "Reminder: Your Temporary Password Expires {$timeText} - {$appName}";

        return $this->subject($subject)
                    ->markdown('emails.temporary_password_reminder', [
                        'user'              => $this->user,
                        'daysRemaining'     => $this->daysRemaining,
                        'daysRemainingText' => $this->daysRemainingText,
                        'expiryDate'        => $this->expiryDate,
                        'loginUrl'          => $this->loginUrl,
                        'contactEmail'      => $this->contactEmail,
                    ]);
    }
}
