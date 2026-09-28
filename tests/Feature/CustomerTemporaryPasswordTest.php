<?php

namespace Tests\Feature;

use App\Actions\Fortify\ResetUserPassword;
use App\Mail\CustomerWelcomeMail;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\DeviceService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\Feature\Admin\AdminFeatureTestCase;

class CustomerTemporaryPasswordTest extends AdminFeatureTestCase
{
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = $this->makeSuperAdmin();
    }

    protected function createVerifiedDevice(User $user): string
    {
        $deviceUuid = (string) Str::uuid();
        UserDevice::create([
            'user_id' => $user->id,
            'device_uuid' => $deviceUuid,
            'name' => 'Test Verified Device',
            'is_verified' => true,
            'trusted_at' => now(),
        ]);
        return $deviceUuid;
    }

    public function test_customer_creation_generates_temporary_password_and_sends_welcome_email_when_checked()
    {
        Mail::fake();

        $response = $this->actingAs($this->admin, 'admin')->post(route('storecustomer'), [
            'name'               => 'Jane Doe',
            'email'              => 'jane@example.com',
            'status'             => '1',
            'customerno'         => 'CUST-2001',
            'phoneno'            => '555-123-4567',
            'company'            => 'Acme Labs',
            'send_welcome_email' => '1',
        ]);

        $response->assertSessionHasNoErrors();

        $user = User::where('email', 'jane@example.com')->first();
        $this->assertNotNull($user);

        // Verify password is NOT default 'customer123$'
        $this->assertFalse(Hash::check('customer123$', $user->password));

        // Verify temporary_password_expires_at is set to 30 days in future
        $this->assertNotNull($user->temporary_password_expires_at);
        $this->assertTrue($user->temporary_password_expires_at->isFuture());
        $this->assertEquals(30, $user->created_at->diffInDays($user->temporary_password_expires_at));

        // Verify welcome email was sent with temporary password
        Mail::assertSent(CustomerWelcomeMail::class, function ($mail) use ($user) {
            $this->assertEquals($user->email, $mail->user->email);
            $this->assertNotEmpty($mail->temporaryPassword);
            $this->assertGreaterThanOrEqual(10, strlen($mail->temporaryPassword));
            $this->assertTrue(Hash::check($mail->temporaryPassword, $user->password));
            return true;
        });

        // Verify admin never receives the plain password in response
        $responseContent = $response->getContent();
        $this->assertStringNotContainsString('password', strtolower($responseContent));
    }

    public function test_customer_creation_does_not_send_welcome_email_when_unchecked()
    {
        Mail::fake();

        $response = $this->actingAs($this->admin, 'admin')->post(route('storecustomer'), [
            'name'               => 'John Smith',
            'email'              => 'john@example.com',
            'status'             => '1',
            'customerno'         => 'CUST-2002',
            'send_welcome_email' => '0',
        ]);

        $response->assertSessionHasNoErrors();

        $user = User::where('email', 'john@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->temporary_password_expires_at);

        // Verify NO email was sent
        Mail::assertNothingSent();
    }

    public function test_customer_can_login_with_valid_temporary_password_within_30_days()
    {
        $temporaryPassword = 'TempPassword123!';
        $user = User::factory()->create([
            'email'                         => 'active-temp@example.com',
            'password'                      => Hash::make($temporaryPassword),
            'status'                        => 1,
            'temporary_password_expires_at' => now()->addDays(20),
        ]);

        $this->assertFalse($user->hasExpiredTemporaryPassword());
        $this->assertTrue($user->hasActiveTemporaryPassword());

        // Custom login
        $deviceUuid = $this->createVerifiedDevice($user);
        $response = $this->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)->post(route('customlogin'), [
            'email'    => $user->email,
            'password' => $temporaryPassword,
        ]);

        $response->assertRedirect('orders');
        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_login_is_rejected_after_30_days_forcing_password_reset_flow()
    {
        $temporaryPassword = 'ExpiredPassword123!';
        $user = User::factory()->create([
            'email'                         => 'expired-temp@example.com',
            'password'                      => Hash::make($temporaryPassword),
            'status'                        => 1,
            'temporary_password_expires_at' => now()->subDay(), // Expired!
        ]);

        $this->assertTrue($user->hasExpiredTemporaryPassword());
        $this->assertFalse($user->hasActiveTemporaryPassword());

        // Standard customlogin form submission
        $response = $this->post(route('customlogin'), [
            'email'    => $user->email,
            'password' => $temporaryPassword,
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors('email');

        // AJAX customlogin request
        $ajaxResponse = $this->postJson(route('customlogin'), [
            'email'    => $user->email,
            'password' => $temporaryPassword,
        ]);

        $ajaxResponse->assertStatus(422);
        $ajaxResponse->assertJson([
            'success'           => false,
            'password_expired'  => true,
            'reset_url'         => route('password.request'),
        ]);

        // ajaxlogin endpoint
        $ajaxLoginResponse = $this->postJson(route('ajaxlogin'), [
            'email'    => $user->email,
            'password' => $temporaryPassword,
        ]);

        $this->assertGuest();
        $ajaxLoginResponse->assertJson([
            'password_expired' => true,
            'reset_url'        => route('password.request'),
        ]);
    }

    public function test_password_reset_flow_removes_temporary_password_restriction()
    {
        $user = User::factory()->create([
            'email'                         => 'reset-me@example.com',
            'password'                      => Hash::make('OldTempPass123!'),
            'status'                        => 1,
            'temporary_password_expires_at' => now()->subDays(5),
        ]);

        $this->assertTrue($user->hasExpiredTemporaryPassword());

        // Reset user password via existing Fortify ResetUserPassword action
        app(ResetUserPassword::class)->reset($user, [
            'password'              => 'NewPermanent123!',
            'password_confirmation' => 'NewPermanent123!',
        ]);

        $user->refresh();

        // Restriction is removed (temporary_password_expires_at is null)
        $this->assertNull($user->temporary_password_expires_at);
        $this->assertFalse($user->hasExpiredTemporaryPassword());
        $this->assertFalse($user->hasActiveTemporaryPassword());
        $this->assertTrue(Hash::check('NewPermanent123!', $user->password));

        // User can now log in successfully
        $deviceUuid = $this->createVerifiedDevice($user);
        $response = $this->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)->post(route('customlogin'), [
            'email'    => $user->email,
            'password' => 'NewPermanent123!',
        ]);

        $response->assertRedirect('orders');
        $this->assertAuthenticatedAs($user);
    }

    public function test_account_security_password_update_removes_temporary_restriction()
    {
        $currentPassword = 'InitialTemp123!';
        $user = User::factory()->create([
            'email'                         => 'change-me@example.com',
            'password'                      => Hash::make($currentPassword),
            'status'                        => 1,
            'temporary_password_expires_at' => now()->addDays(15),
        ]);

        $deviceUuid = $this->createVerifiedDevice($user);
        $this->actingAs($user)
            ->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)
            ->withSession(['device_verified' => true])
            ->post(route('update.user.password'), [
            'user_id'               => $user->id,
            'current_password'      => $currentPassword,
            'new_password'          => 'PermanentPass987!',
            'confirm_password'      => 'PermanentPass987!',
        ]);

        $user->refresh();

        $this->assertNull($user->temporary_password_expires_at);
        $this->assertFalse($user->hasExpiredTemporaryPassword());
        $this->assertTrue(Hash::check('PermanentPass987!', $user->password));
    }

    public function test_scheduled_job_sends_reminder_when_expiry_is_3_or_2_days_remaining()
    {
        Mail::fake();

        // Eligible user: 3 days remaining
        $user3Days = User::factory()->create([
            'email'                         => 'user-3days@example.com',
            'status'                        => 1,
            'temporary_password_expires_at' => now()->addDays(3),
        ]);

        // Eligible user: 2 days remaining
        $user2Days = User::factory()->create([
            'email'                         => 'user-2days@example.com',
            'status'                        => 1,
            'temporary_password_expires_at' => now()->addDays(2),
        ]);

        // Not eligible: 10 days remaining
        $user10Days = User::factory()->create([
            'email'                         => 'user-10days@example.com',
            'status'                        => 1,
            'temporary_password_expires_at' => now()->addDays(10),
        ]);

        // Not eligible: permanent password (null)
        $userPermanent = User::factory()->create([
            'email'                         => 'user-permanent@example.com',
            'status'                        => 1,
            'temporary_password_expires_at' => null,
        ]);

        // Not eligible: already expired
        $userExpired = User::factory()->create([
            'email'                         => 'user-expired@example.com',
            'status'                        => 1,
            'temporary_password_expires_at' => now()->subDay(),
        ]);

        // Run artisan scheduled command
        $this->artisan('auth:send-password-expiry-reminders')
            ->expectsOutput('Checking for users with temporary password expiring in 3 or 2 days...')
            ->assertExitCode(0);

        // Assert reminders were sent to user3Days and user2Days
        Mail::assertSent(\App\Mail\TemporaryPasswordReminderMail::class, function ($mail) use ($user3Days) {
            return $mail->hasTo('user-3days@example.com') && $mail->daysRemaining === 3;
        });

        Mail::assertSent(\App\Mail\TemporaryPasswordReminderMail::class, function ($mail) use ($user2Days) {
            return $mail->hasTo('user-2days@example.com') && $mail->daysRemaining === 2;
        });

        // Assert reminders were NOT sent to others
        Mail::assertNotSent(\App\Mail\TemporaryPasswordReminderMail::class, function ($mail) use ($user10Days) {
            return $mail->hasTo('user-10days@example.com');
        });

        Mail::assertNotSent(\App\Mail\TemporaryPasswordReminderMail::class, function ($mail) use ($userPermanent) {
            return $mail->hasTo('user-permanent@example.com');
        });

        Mail::assertNotSent(\App\Mail\TemporaryPasswordReminderMail::class, function ($mail) use ($userExpired) {
            return $mail->hasTo('user-expired@example.com');
        });
    }

    public function test_reminder_email_renders_content_correctly()
    {
        $user = User::factory()->make([
            'name'                          => 'John Doe',
            'email'                         => 'john@example.com',
            'temporary_password_expires_at' => now()->addDays(3),
        ]);

        $mailable = new \App\Mail\TemporaryPasswordReminderMail($user, 3);
        $mailable->build();

        $appName = config('app.name', 'Can-Card');
        $this->assertEquals("Reminder: Your Temporary Password Expires in 3 Days - {$appName}", $mailable->subject);
        $this->assertEquals('sales@cancard.com', $mailable->contactEmail);
    }
}
