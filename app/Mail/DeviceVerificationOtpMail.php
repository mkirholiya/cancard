<?php

namespace App\Mail;

use App\Models\User;
use App\Models\UserDevice;
use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeviceVerificationOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $user;
    public $device;

    /**
     * Create a new message instance.
     *
     * @param string $otp
     * @param User $user
     * @param UserDevice $device
     * @return void
     */
    public function __construct(string $otp, User $user, UserDevice $device)
    {
        $this->otp = $otp;
        $this->user = $user;
        $this->device = $device;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Action Required: Verification Code for New Device - ' . $appName;

        $rendered = EmailTemplateService::render('device_verification_otp', [
            'customer_name' => $this->user->name ?? 'Customer',
            'user_name'     => $this->user->name ?? 'Customer',
            'otp'           => $this->otp,
            'device_name'   => $this->device->name ?? 'Unknown Device',
            'browser'       => $this->device->browser ?? 'Unknown Browser',
            'platform'      => $this->device->platform ?? 'Unknown OS',
            'ip_address'    => $this->device->last_ip ?? 'Unknown IP',
            'attempt_time'  => now()->toFormattedDateString() . ' ' . now()->format('h:i A T'),
            'valid_minutes' => '10',
            'app_name'      => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)
            ->markdown('emails.device-otp-verification', [
                'otp' => $this->otp,
                'user' => $this->user,
                'device' => $this->device,
            ]);
    }
}
