<?php

namespace App\Mail;

use App\Models\User;
use App\Services\EmailTemplateService;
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
        $appName = config('app.name', 'Cancard');
        $timeText = $this->daysRemaining === 1 ? 'Tomorrow' : "in {$this->daysRemaining} Days";
        $defaultSubject = "Reminder: Your Temporary Password Expires {$timeText} - {$appName}";

        $rendered = EmailTemplateService::render('temporary_password_reminder', [
            'customer_name'       => $this->user->name,
            'user_name'           => $this->user->name,
            'days_remaining_text' => $timeText,
            'days_remaining'      => $this->daysRemaining,
            'expiry_date'         => $this->expiryDate,
            'login_url'           => $this->loginUrl,
            'contact_email'       => $this->contactEmail,
            'app_name'            => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)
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
