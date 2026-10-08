<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CreditApprovalRequestNotification extends Notification
{
    use Queueable;

    public array $details;

    /**
     * Create a new notification instance.
     *
     * @param array $details
     */
    public function __construct(array $details)
    {
        $this->details = $details;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        if ($notifiable instanceof AnonymousNotifiable) {
            return ['mail'];
        }

        if ($notifiable instanceof Admin) {
            return ['database'];
        }

        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        $companyName = $this->details['company_name'] ?? 'N/A';
        $contactName = $this->details['contact_name'] ?? 'N/A';
        $orderno     = $this->details['orderno'] ?? null;
        $isRevoked   = !empty($this->details['has_revoke_flag']);

        // Resolve customer's real registered account name and email
        $realName  = $this->details['real_name'] ?? null;
        $realEmail = $this->details['real_email'] ?? null;
        if ((empty($realName) || empty($realEmail)) && !empty($this->details['user_id'])) {
            $u = User::find($this->details['user_id']);
            if ($u) {
                $realName  = $realName ?: $u->name;
                $realEmail = $realEmail ?: $u->email;
            }
        }
        $realName  = $realName ?: $contactName;
        $realEmail = $realEmail ?: ($this->details['email'] ?? 'N/A');

        $this->details['real_name']  = $realName;
        $this->details['real_email'] = $realEmail;

        $title          = !empty($this->details['title']) ? $this->details['title'] : 'N/A';
        $enteredEmail   = $this->details['email'] ?? 'N/A';
        $phone          = $this->details['phone'] ?? 'N/A';
        $role           = !empty($this->details['role']) ? $this->details['role'] : 'N/A';
        $billingAddress = $this->details['billing_address'] ?? ($this->details['address'] ?? 'N/A');
        $customerId     = $this->details['customerno'] ?? ($this->details['customer_id'] ?? 'N/A');

        $formattedOrderno = $orderno ? (str_starts_with($orderno, '#') ? $orderno : '#' . $orderno) : null;

        $subject = 'Credit Approval Request: ' . $companyName;
        if ($formattedOrderno) {
            $subject .= ' (Order ' . $formattedOrderno . ')';
        }
        if ($isRevoked) {
            $subject = '[FLAG: PREVIOUSLY REVOKED] ' . $subject;
        }

        $defaultSubject = $subject;

        $rendered = \App\Services\EmailTemplateService::render('credit_approval_request', [
            'real_email'              => $realEmail,
            'real_name'               => $realName,
            'company_name'            => $companyName,
            'company_name_entered'    => $companyName,
            'title'                   => $title,
            'title_entered'           => $title,
            'email'                   => $enteredEmail,
            'email_entered'           => $enteredEmail,
            'phone'                   => $phone,
            'phone_entered'           => $phone,
            'role'                    => $role,
            'role_entered'            => $role,
            'billing_address'         => $billingAddress,
            'billing_address_entered' => $billingAddress,
            'customer_name'           => $realName,
            'user_name'               => $realName,
            'customer_email'          => $realEmail,
            'customer_id'             => $customerId,
            'order_number'            => $formattedOrderno ?: 'N/A',
            'admin_review_url'        => url('/admin/customer/credit-approvals'),
            'app_name'                => config('app.name'),
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return (new MailMessage)
                ->subject($rendered['subject'])
                ->view('emails.dynamic', [
                    'subject' => $rendered['subject'],
                    'content' => $rendered['content'],
                ]);
        }

        return (new MailMessage)
            ->subject($subject)
            ->markdown('emails.credit_approval_request', ['data' => $this->details]);
    }

    /**
     * Get the array representation of the notification (saved to database).
     *
     * @param mixed $notifiable
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        $companyName  = $this->details['company_name'] ?? 'Customer';
        $realName     = $this->details['real_name'] ?? ($this->details['contact_name'] ?? '');
        $realEmail    = $this->details['real_email'] ?? '';
        $enteredEmail = $this->details['email'] ?? '';
        $orderno      = $this->details['orderno'] ?? '';
        $isRevoked    = !empty($this->details['has_revoke_flag']);

        $flagText = $isRevoked ? ' [FLAG: Previously Revoked]' : '';

        return [
            'type'            => 'credit_approval_request',
            'title'           => 'Credit approval request: ' . $companyName . $flagText,
            'body'            => $realName . ' (' . ($realEmail ?: $enteredEmail) . ') requested credit approval for ' . $companyName . '.' . ($orderno ? ' Order #' . $orderno . '.' : '') . ($isRevoked ? ' WARNING: This customer was previously revoked.' : ''),
            'action_url'      => route('admin.credit-approvals.index'),
            'user_id'         => $this->details['user_id'] ?? null,
            'order_id'        => $this->details['order_id'] ?? null,
            'is_revoked'      => $isRevoked,
            'real_name'       => $realName,
            'real_email'      => $realEmail,
            'company_name'    => $this->details['company_name'] ?? null,
            'title'           => $this->details['title'] ?? null,
            'email'           => $enteredEmail,
            'phone'           => $this->details['phone'] ?? null,
            'role'            => $this->details['role'] ?? null,
            'billing_address' => $this->details['billing_address'] ?? null,
        ];
    }
}
