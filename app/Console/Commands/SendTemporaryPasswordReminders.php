<?php

namespace App\Console\Commands;

use App\Mail\TemporaryPasswordReminderMail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTemporaryPasswordReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:send-password-expiry-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails to users if temporary password expiry remaining time is 3 days or 2 days';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Checking for users with temporary password expiring in 3 or 2 days...');
        $users = User::whereNotNull('temporary_password_expires_at')
            ->where('temporary_password_expires_at', '>', now())
            ->where('status', 1)
            ->get();

        $sentCount = 0;

        foreach ($users as $user) {
            $daysRemaining = $user->getPasswordExpiryReminderDaysRemaining();

            if ($daysRemaining !== null) {
                try {
                    Mail::to($user->email)->send(new TemporaryPasswordReminderMail($user, $daysRemaining));
                    $sentCount++;
                    $this->info("Sent reminder to {$user->email} ({$daysRemaining} days remaining).");
                } catch (\Exception $e) {
                    $this->error("Failed sending reminder to {$user->email}: " . $e->getMessage());
                    Log::error("Failed sending temporary password reminder to {$user->email}: " . $e->getMessage());
                }
            }
        }

        $this->info("Finished sending reminders. Total sent: {$sentCount}");

        return 0;
    }
}
