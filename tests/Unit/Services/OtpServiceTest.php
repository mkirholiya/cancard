<?php

namespace Tests\Unit\Services;

use App\Notifications\OtpVerificationNotification;
use App\Notifications\RegistrationOtpNotification;
use App\Services\OtpService;
use App\Services\PlivoService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Mockery;
use Tests\TestCase;

class OtpServiceTest extends TestCase
{
    use RefreshDatabase;

    protected OtpService $otpService;
    protected $plivoMock;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Cache::flush();

        $this->plivoMock = Mockery::mock(PlivoService::class);
        $this->otpService = new OtpService($this->plivoMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_send_otp_email_success()
    {
        $request = Request::create('/send-otp', 'POST', [
            'email' => 'User@CancardTest.com',
            'otp_type' => 'email',
            'purpose' => 'registration',
        ]);

        $result = $this->otpService->sendOTP($request, 'email');

        $this->assertArrayHasKey('token', $result);
        $this->assertEquals(4, strlen($result['token']));
        $this->assertEquals('Email OTP sent successfully', $result['message']);

        // Check cache with normalized lowercase email
        $cached = Cache::get('otp_email_user@cancardtest.com');
        $this->assertNotNull($cached);
        $this->assertEquals($result['token'], $cached['otp']);

        Notification::assertSentOnDemand(RegistrationOtpNotification::class);
    }

    public function test_send_otp_mobile_success()
    {
        $this->plivoMock->shouldReceive('message')
            ->once()
            ->with('14165551234', Mockery::type('string'))
            ->andReturn(true);

        $request = Request::create('/send-otp', 'POST', [
            'phone_number' => '+1 (416) 555-1234',
            'otp_type' => 'mobile',
        ]);

        $result = $this->otpService->sendOTP($request, 'mobile');

        $this->assertArrayHasKey('token', $result);
        $this->assertEquals('Mobile OTP sent successfully', $result['message']);

        // Check cache with normalized digits-only phone
        $cached = Cache::get('otp_mobile_14165551234');
        $this->assertNotNull($cached);
        $this->assertEquals($result['token'], $cached['otp']);
    }

    public function test_send_otp_enforces_resend_cooldown()
    {
        $request = Request::create('/send-otp', 'POST', [
            'email' => 'cooldown@cancardtest.com',
            'otp_type' => 'email',
        ]);

        $this->otpService->sendOTP($request, 'email');

        $this->expectException(Exception::class);
        $this->expectExceptionMessageMatches('/Resend OTP allowed after/');

        $this->otpService->sendOTP($request, 'email');
    }

    public function test_verify_success_and_is_verified()
    {
        $email = 'verify@cancardtest.com';
        $otp = '5678';

        Cache::put("otp_email_{$email}", [
            'otp' => $otp,
            'attempts' => 0,
            'verified' => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        $msg = $this->otpService->verify($email, $otp, 'email');
        $this->assertEquals('Email OTP verified successfully', $msg);

        $this->assertTrue($this->otpService->isVerified($email, 'email'));

        $this->otpService->clear($email, 'email');
        $this->assertFalse($this->otpService->isVerified($email, 'email'));
    }

    public function test_verify_fails_with_invalid_otp_and_decrements_attempts()
    {
        $email = 'attempts@cancardtest.com';
        $correctOtp = '1111';

        Cache::put("otp_email_{$email}", [
            'otp' => $correctOtp,
            'attempts' => 0,
            'verified' => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        try {
            $this->otpService->verify($email, '9999', 'email');
            $this->fail('Expected Exception was not thrown');
        } catch (Exception $e) {
            $this->assertStringContainsString('2 attempts left', $e->getMessage());
        }

        try {
            $this->otpService->verify($email, '9999', 'email');
            $this->fail('Expected Exception was not thrown');
        } catch (Exception $e) {
            $this->assertStringContainsString('1 attempt left', $e->getMessage());
        }

        try {
            $this->otpService->verify($email, '9999', 'email');
            $this->fail('Expected Exception was not thrown');
        } catch (Exception $e) {
            $this->assertStringContainsString('Too many attempts', $e->getMessage());
        }

        // Subsequent attempts should be locked
        $this->expectException(Exception::class);
        $this->expectExceptionMessageMatches('/Too many attempts/');
        $this->otpService->verify($email, '9999', 'email');
    }

    public function test_verify_handles_expired_vs_invalid_otp()
    {
        $email = 'expired@cancardtest.com';
        $key = 'otp_email_' . $email;

        // OTP cache cleared, but timestamp within expiry window
        Cache::put($key . '_timestamp', now()->subMinutes(2), now()->addMinutes(10));

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('OTP has expired. Please request a new one.');

        $this->otpService->verify($email, '1234', 'email');
    }
}
