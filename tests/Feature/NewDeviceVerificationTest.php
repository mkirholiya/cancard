<?php

namespace Tests\Feature;

use App\Mail\DeviceVerificationOtpMail;
use App\Notifications\DeviceVerificationOtpNotification;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\DeviceService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewDeviceVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $password = 'Secret123!@#';

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'device-test-' . Str::random(6) . '@example.com',
            'status' => 1,
            'password' => Hash::make($this->password),
            'email_verified_at' => now(),
        ]);
    }

    protected function tearDown(): void
    {
        if ($this->user) {
            DB::table('sessions')->where('user_id', $this->user->id)->delete();
            UserDevice::where('user_id', $this->user->id)->delete();
            $this->user->delete();
        }

        parent::tearDown();
    }

    public function test_customlogin_from_new_device_redirects_to_verify_screen_without_auto_sending_otp()
    {
        Notification::fake();

        // Create an existing verified device so the login device is treated as a new (second) device
        $existingDevice = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => (string) Str::uuid(),
            'name' => 'Existing Trusted Desktop',
            'is_verified' => true,
            'trusted_at' => now(),
        ]);

        $response = $this->post(route('customlogin'), [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        $response->assertRedirect(route('device.verify'));
        $response->assertCookie(DeviceService::COOKIE_NAME);

        // Assert new UserDevice record was created as unverified
        $device = UserDevice::where('user_id', $this->user->id)
            ->where('id', '!=', $existingDevice->id)
            ->first();
        $this->assertNotNull($device);
        $this->assertFalse((bool) $device->is_verified);

        // OTP is NOT sent automatically on login
        Notification::assertNothingSent();
    }

    public function test_user_can_request_otp_manually_from_verify_screen()
    {
        Notification::fake();

        $deviceUuid = (string) Str::uuid();
        $device = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => $deviceUuid,
            'name' => 'Chrome on Windows',
            'is_verified' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)
            ->post(route('device.send.otp'));

        $response->assertSessionHas('status');

        // Email OTP notification is sent on user manual action
        Notification::assertSentTo($this->user, DeviceVerificationOtpNotification::class, function ($notification) {
            return $notification->user->id === $this->user->id && strlen($notification->otp) === 6;
        });
    }

    public function test_ajaxlogin_from_new_device_returns_redirecturl_to_verify_screen()
    {
        Notification::fake();

        // Create an existing verified device so the login device is treated as a new (second) device
        $existingDevice = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => (string) Str::uuid(),
            'name' => 'Existing Trusted Desktop',
            'is_verified' => true,
            'trusted_at' => now(),
        ]);

        $response = $this->postJson(route('ajaxlogin'), [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'device_verification_required' => true,
            'redirecturl' => route('device.verify'),
        ]);

        $device = UserDevice::where('user_id', $this->user->id)
            ->where('id', '!=', $existingDevice->id)
            ->first();
        $this->assertNotNull($device);
        $this->assertFalse((bool) $device->is_verified);
    }

    public function test_unverified_device_is_redirected_to_verify_screen_when_accessing_protected_routes()
    {
        $device = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => (string) Str::uuid(),
            'name' => 'Chrome on Windows',
            'is_verified' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->withCookie(DeviceService::COOKIE_NAME, $device->device_uuid)
            ->withSession(['device_verified' => false])
            ->get(route('orders'));

        $response->assertRedirect(route('device.verify'));
    }

    public function test_correct_otp_verifies_device_and_grants_access()
    {
        $deviceUuid = (string) Str::uuid();
        $device = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => $deviceUuid,
            'name' => 'Chrome on Windows',
            'is_verified' => false,
        ]);

        $otp = '654321';
        Cache::put("device_otp_{$this->user->id}_{$device->id}", [
            'otp' => $otp,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        // Submit correct OTP
        $response = $this->actingAs($this->user)
            ->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)
            ->post(route('device.verify.submit'), [
                'otp' => $otp,
            ]);

        $response->assertRedirect(route('orders'));

        // Assert device is marked verified in DB
        $device->refresh();
        $this->assertTrue((bool) $device->is_verified);
        $this->assertNotNull($device->trusted_at);

        // Now accessing security should succeed without redirecting to verify
        $securityResponse = $this->actingAs($this->user)
            ->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)
            ->withSession(['device_verified' => true])
            ->get(route('security'));

        $securityResponse->assertStatus(200);
    }

    public function test_verified_device_bypasses_otp_on_subsequent_login()
    {
        Notification::fake();

        $deviceUuid = (string) Str::uuid();
        UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => $deviceUuid,
            'name' => 'Chrome on Windows',
            'is_verified' => true,
            'trusted_at' => now(),
        ]);

        // Login with existing verified device cookie
        $response = $this->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)
            ->post(route('customlogin'), [
                'email' => $this->user->email,
                'password' => $this->password,
            ]);

        // Should go directly to orders
        $response->assertRedirect(route('orders'));

        // No OTP email sent
        Notification::assertNothingSent();
    }

    public function test_user_can_remove_other_devices_and_logout_all_other_sessions()
    {
        $currentUuid = (string) Str::uuid();
        $otherUuid1 = (string) Str::uuid();
        $otherUuid2 = (string) Str::uuid();

        $currentDevice = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => $currentUuid,
            'name' => 'Current Laptop',
            'is_verified' => true,
            'session_id' => 'current_session_123',
        ]);

        $otherDevice1 = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => $otherUuid1,
            'name' => 'Work Desktop',
            'is_verified' => true,
            'session_id' => 'other_session_456',
        ]);

        $otherDevice2 = UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => $otherUuid2,
            'name' => 'Old Phone',
            'is_verified' => true,
            'session_id' => 'other_session_789',
        ]);

        // Insert fake session records in sessions table
        DB::table('sessions')->insert([
            ['id' => 'current_session_123', 'user_id' => $this->user->id, 'payload' => 'abc', 'last_activity' => time()],
            ['id' => 'other_session_456', 'user_id' => $this->user->id, 'payload' => 'def', 'last_activity' => time()],
            ['id' => 'other_session_789', 'user_id' => $this->user->id, 'payload' => 'ghi', 'last_activity' => time()],
        ]);

        // Act as user from current device and post to remove-others
        $response = $this->actingAs($this->user)
            ->withCookie(DeviceService::COOKIE_NAME, $currentUuid)
            ->withSession([
                'device_verified' => true,
                'current_device_id' => $currentDevice->id,
                'current_device_uuid' => $currentUuid,
            ])
            ->post(route('user.devices.remove-others'));

        $response->assertSessionHas('success');

        // Check user_devices: only current device remains
        $this->assertEquals(1, UserDevice::where('user_id', $this->user->id)->count());
        $this->assertNotNull(UserDevice::where('device_uuid', $currentUuid)->first());
        $this->assertNull(UserDevice::where('device_uuid', $otherUuid1)->first());
        $this->assertNull(UserDevice::where('device_uuid', $otherUuid2)->first());

        // Check sessions table: other sessions were deleted!
        $this->assertEquals(0, DB::table('sessions')->where('id', 'other_session_456')->count());
        $this->assertEquals(0, DB::table('sessions')->where('id', 'other_session_789')->count());
    }

    public function test_when_device_verification_is_disabled_login_bypasses_otp_and_redirects_to_orders()
    {
        Notification::fake();

        // Disable device verification via setting
        Setting::updateOrCreate(
            ['key' => 'device_verification_enabled'],
            ['value' => '0', 'group_name' => 'security', 'is_default' => true]
        );

        $response = $this->post(route('customlogin'), [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        $response->assertRedirect(route('orders'));
        $this->assertTrue(session('device_verified'));

        // No OTP should be sent
        Notification::assertNothingSent();
    }

    public function test_when_device_verification_is_disabled_ajaxlogin_bypasses_verification()
    {
        // Disable device verification
        Setting::updateOrCreate(
            ['key' => 'device_verification_enabled'],
            ['value' => '0', 'group_name' => 'security', 'is_default' => true]
        );

        $response = $this->postJson(route('ajaxlogin'), [
            'email' => $this->user->email,
            'password' => $this->password,
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => 'Login successful',
            'redirecturl' => route('orders'),
        ]);
        $response->assertJsonMissing(['device_verification_required' => true]);
    }

    public function test_when_device_verification_is_disabled_protected_route_is_accessible_without_verification()
    {
        // Disable device verification
        Setting::updateOrCreate(
            ['key' => 'device_verification_enabled'],
            ['value' => '0', 'group_name' => 'security', 'is_default' => true]
        );

        $deviceUuid = (string) Str::uuid();
        UserDevice::create([
            'user_id' => $this->user->id,
            'device_uuid' => $deviceUuid,
            'name' => 'Safari on iPhone',
            'is_verified' => false,
        ]);

        // Access protected route: should NOT redirect to device.verify
        $response = $this->actingAs($this->user)
            ->withCookie(DeviceService::COOKIE_NAME, $deviceUuid)
            ->withSession(['device_verified' => false])
            ->get(route('orders'));

        $this->assertFalse($response->isRedirect(route('device.verify')));
    }

    public function test_when_device_verification_is_disabled_verify_screen_redirects_to_orders()
    {
        Setting::updateOrCreate(
            ['key' => 'device_verification_enabled'],
            ['value' => '0', 'group_name' => 'security', 'is_default' => true]
        );

        $response = $this->actingAs($this->user)
            ->get(route('device.verify'));

        $response->assertRedirect(route('orders'));
    }
}
