<?php

namespace Tests\Feature\Frontend;

use App\Models\Address;
use App\Models\Application;
use App\Models\Country;
use App\Models\Province;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $country;
    protected $province;
    protected $application;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        $this->country = Country::query()->create([
            'id' => 1,
            'title' => 'Canada',
            'iso_code' => 'CA',
            'phonecode' => 1,
            'status' => 'active',
        ]);

        $this->province = Province::query()->create([
            'id' => 1,
            'country_id' => 1,
            'title' => 'Ontario',
            'iso_code' => 'CA-ON',
            'status' => 'active',
        ]);

        $this->application = Application::query()->create([
            'id' => 1,
            'applicationname' => 'Healthcare',
            'slug' => 'healthcare',
            'status' => true,
        ]);
    }

    public function test_registration_screen_renders()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('name="bill_firstname"', false);
        $response->assertSee('name="bill_lastname"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="email_otp"', false);
        $response->assertSee('name="company"', false);
        $response->assertSee('name="same_as_billing"', false);
    }

    public function test_send_otp_success_for_registration()
    {
        $email = 'unit_otp@cancardtest.com';

        $response = $this->postJson(route('send.otp'), [
            'email' => $email,
            'otp_type' => 'email',
            'purpose' => 'registration',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $key = 'otp_email_' . $email;
        $data = Cache::get($key);
        $this->assertNotEmpty($data);
        $this->assertEquals(4, strlen($data['otp']));
    }

    public function test_successful_user_registration_same_as_billing()
    {
        $email = 'unit_reg_' . time() . '@cancardtest.com';
        $username = 'unit_user_' . time();
        $otp = '1234';

        Cache::put("otp_email_{$email}", [
            'otp' => $otp,
            'attempts' => 0,
            'verified' => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        $payload = [
            'bill_firstname' => 'John',
            'bill_lastname' => 'Doe',
            'account_type' => '0',
            'username' => $username,
            'password' => 'Password@2026',
            'password_confirmation' => 'Password@2026',
            'email' => $email,
            'email_otp' => $otp,
            'company' => 'Cancard Test Inc',
            'posttitle' => 'Purchasing Manager',
            'bill_address1' => '100 Enterprise Way',
            'bill_country' => 1,
            'bill_state' => 1,
            'bill_city' => 'Toronto',
            'bill_zipcode' => 'M5V2T6',
            'phoneno' => '4165551234',
            'same_as_billing' => '1',
            'terms_check' => '1',
            'marketing_check' => '1',
            'industry_type' => [1],
        ];

        $response = $this->post(route('customregister'), $payload);
        if ($response->isRedirect('http://localhost:8000')) {
            dump($response->getSession()->get('errors')->all());
        }
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('notification');

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'name' => 'John Doe',
            'status' => '2',
        ]);
        $this->assertGuest();

        $loginResponse = $this->postJson(route('customlogin'), [
            'email' => $email,
            'password' => 'Password@2026',
        ]);
        $loginResponse->assertStatus(422)->assertJson([
            'success' => false,
            'pending_approval' => true,
            'message' => 'Your account is pending approval. Our team will review your registration and contact you once it is approved.',
        ]);
        $this->assertGuest();

        $this->assertDatabaseHas('addresses', [
            'address_type' => 'billing',
            'address1' => '100 Enterprise Way',
            'city' => 'Toronto',
        ]);
    }

    public function test_successful_user_registration_with_separate_shipping()
    {
        $email = 'unit_ship_' . time() . '@cancardtest.com';
        $username = 'unit_ship_user_' . time();
        $otp = '4321';

        Cache::put("otp_email_{$email}", [
            'otp' => $otp,
            'attempts' => 0,
            'verified' => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        $payload = [
            'bill_firstname' => 'Alice',
            'bill_lastname' => 'Smith',
            'account_type' => '2',
            'username' => $username,
            'password' => 'Password@2026',
            'password_confirmation' => 'Password@2026',
            'email' => $email,
            'email_otp' => $otp,
            'company' => 'Shipping Corp',
            'posttitle' => 'Logistics Manager',
            'bill_address1' => '100 Bill St',
            'bill_country' => 1,
            'bill_state' => 1,
            'bill_city' => 'Toronto',
            'bill_zipcode' => 'M5V2T6',
            'phoneno' => '4165559876',
            'same_as_billing' => '0',
            'ship_firstname' => 'Bob',
            'ship_lastname' => 'Smith',
            'ship_address1' => '200 Ship Ave',
            'ship_country' => 1,
            'ship_state' => 1,
            'ship_city' => 'Toronto',
            'ship_zipcode' => 'M5V2T6',
            'terms_check' => '1',
            'marketing_check' => '1',
            'industry_type' => [1],
        ];

        $response = $this->post(route('customregister'), $payload);
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('notification');

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'name' => 'Alice Smith',
            'status' => '2',
        ]);

        $this->assertDatabaseHas('addresses', [
            'address_type' => 'billing',
            'address1' => '100 Bill St',
        ]);

        $this->assertDatabaseHas('addresses', [
            'address_type' => 'shipping',
            'address1' => '200 Ship Ave',
        ]);
    }

    public function test_successful_user_registration_ajax()
    {
        $email = 'unit_ajax_' . time() . '@cancardtest.com';
        $username = 'unit_ajax_user_' . time();
        $otp = '7788';

        Cache::put("otp_email_{$email}", [
            'otp' => $otp,
            'attempts' => 0,
            'verified' => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        $payload = [
            'bill_firstname' => 'Ajax',
            'bill_lastname' => 'User',
            'account_type' => '0',
            'username' => $username,
            'password' => 'Password@2026',
            'password_confirmation' => 'Password@2026',
            'email' => $email,
            'email_otp' => $otp,
            'company' => 'Ajax Testing Ltd',
            'posttitle' => 'QA Engineer',
            'bill_address1' => '500 Ajax Way',
            'bill_country' => 1,
            'bill_state' => 1,
            'bill_city' => 'Toronto',
            'bill_zipcode' => 'M5V2T6',
            'phoneno' => '4165553344',
            'same_as_billing' => '1',
            'terms_check' => '1',
            'marketing_check' => '1',
            'industry_type' => [1],
        ];

        $response = $this->postJson(route('customregister'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => 'Registration received. Our team will review your account and contact you once it is approved.',
            'redirect' => route('login'),
        ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'status' => '2',
        ]);
        $this->assertGuest();
    }
}
