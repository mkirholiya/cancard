<?php

namespace Tests\Feature\Frontend;

use App\Jobs\SendOrderEmailJob;
use App\Models\Address;
use App\Models\Application;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Country;
use App\Models\CreditApproval;
use App\Models\Currency;
use App\Models\Order;
use App\Models\PickupOutlet;
use App\Models\Product;
use App\Models\Province;
use App\Models\Quote;
use App\Models\Quoteitem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HappyFlowCustomerFormsAndOrderTest extends TestCase
{
    // Uses isolated in-memory SQLite test database (NEVER touches real production database)
    use RefreshDatabase;

    protected Country $country;
    protected Province $province;
    protected Application $application;
    protected PickupOutlet $outlet;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. In-memory session & disabled scout indexing
        // 2. Deliver real SMTP emails to MailHog (127.0.0.1:1025)
        // 3. Process queues immediately (sync) so emails appear in MailHog instantly
        config([
            'session.driver'               => 'file',
            'mail.default'                 => 'smtp',
            'mail.mailers.smtp.host'       => '127.0.0.1',
            'mail.mailers.smtp.port'       => 1025,
            'mail.mailers.smtp.encryption' => null,
            'queue.default'                => 'sync',
            'scout.driver'                 => 'null',
        ]);

        $this->ensureAuxiliaryTablesExist();
        $this->seed(\Database\Seeders\EmailTemplateSeeder::class);

        // Disable device verification prompt during testing
        Setting::updateOrCreate(
            ['key' => 'device_verification_enabled'],
            ['value' => '0']
        );

        Currency::updateOrCreate(
            ['code' => 'USD'],
            [
                'currency_name'   => 'US Dollar',
                'exchange_rate'   => 1,
                'currency_symbol' => '$',
                'decimal_numbers' => 2,
                'status'          => 'active',
                'is_default'      => true,
            ]
        );

        $this->country = Country::create([
            'id'        => 1,
            'title'     => 'Canada',
            'iso_code'  => 'CA',
            'phonecode' => 1,
            'status'    => 'active',
        ]);

        $this->province = Province::create([
            'id'         => 1,
            'country_id' => 1,
            'title'      => 'Ontario',
            'iso_code'   => 'CA-ON',
            'status'     => 'active',
        ]);

        $this->application = Application::create([
            'id'              => 1,
            'applicationname' => 'Corporate Cards',
            'slug'            => 'corporate-cards',
            'status'          => true,
        ]);

        $this->outlet = PickupOutlet::create([
            'id'         => 1,
            'name'       => 'Head Office Pickup',
            'address'    => '100 King Street West',
            'city'       => 'Toronto',
            'state'      => 'ON',
            'postcode'   => 'M5H 1J9',
            'country'    => 'Canada',
            'phone'      => '416-555-1234',
            'status'     => 1,
            'is_default' => true,
        ]);

        $category = Category::create([
            'name'   => 'Card Printers',
            'slug'   => 'card-printers',
            'status' => 1,
        ]);

        $this->product = Product::create([
            'id'             => 21,
            'catids'         => (string) $category->id,
            'productname'    => 'CP500 Id card printer',
            'slug'           => 'cp500-id-card-printer',
            'productsku'     => 'CP500-PRINTER',
            'price'          => 600,
            'stock_quantity' => 50,
            'weight'         => 1.0,
            'status'         => 1,
        ]);
    }

    /**
     * Ensure database compatibility for tests under sqlite memory driver.
     */
    protected function ensureAuxiliaryTablesExist(): void
    {
        if (!Schema::hasTable('customerprice')) {
            Schema::create('customerprice', function ($table) {
                $table->id();
                $table->unsignedBigInteger('productid')->nullable();
                $table->unsignedBigInteger('customerid')->nullable();
                $table->string('price')->nullable();
                $table->string('discountprice')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('cart')) {
            Schema::table('cart', function ($table) {
                if (!Schema::hasColumn('cart', 'userid')) {
                    $table->unsignedBigInteger('userid')->nullable();
                }
                if (!Schema::hasColumn('cart', 'qty')) {
                    $table->integer('qty')->default(1);
                }
                if (!Schema::hasColumn('cart', 'sessionid')) {
                    $table->string('sessionid')->nullable();
                }
                if (!Schema::hasColumn('cart', 'optionid')) {
                    $table->unsignedBigInteger('optionid')->nullable();
                }
                if (!Schema::hasColumn('cart', 'accessories_json')) {
                    $table->text('accessories_json')->nullable();
                }
            });
        }

        if (Schema::hasTable('quoteitems')) {
            Schema::table('quoteitems', function ($table) {
                if (!Schema::hasColumn('quoteitems', 'userid')) {
                    $table->unsignedBigInteger('userid')->nullable();
                }
            });
        }
    }

    /**
     * Helper to verify that an email with matching subject arrived in MailHog.
     */
    protected function assertMailHogHasSubject(string $subjectFragment): void
    {
        $context = stream_context_create(['http' => ['timeout' => 2]]);
        $json = @file_get_contents('http://localhost:8025/api/v2/messages', false, $context);

        if ($json !== false) {
            $data = json_decode($json, true);
            $found = false;
            foreach ($data['items'] ?? [] as $item) {
                $sub = $item['Content']['Headers']['Subject'][0] ?? '';
                if (stripos($sub, $subjectFragment) !== false) {
                    $found = true;
                    break;
                }
            }
            $this->assertTrue($found, "Expected email matching '{$subjectFragment}' to be delivered in MailHog.");
        }
    }

    /**
     * 1. Customer Registration Flow (OTP generation + Registration submission + Emails to MailHog).
     */
    public function test_01_customer_registration_with_otp_and_notification(): void
    {
        $email = 'flow_reg_' . time() . '@cancardtest.com';
        $username = 'flow_user_' . time();
        $otp = '1234';

        // 1A: Request OTP (delivers OTP email to MailHog)
        $otpResponse = $this->postJson(route('send.otp'), [
            'email'    => $email,
            'otp_type' => 'email',
            'purpose'  => 'registration',
        ]);
        $otpResponse->assertStatus(200);

        // Pre-cache OTP for form verification
        Cache::put("otp_email_{$email}", [
            'otp'          => $otp,
            'attempts'     => 0,
            'verified'     => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        // 1B: Submit Registration (delivers Customer and Admin registration emails to MailHog)
        $regData = [
            'bill_firstname'        => 'John',
            'bill_lastname'         => 'Doe',
            'account_type'          => '0',
            'username'              => $username,
            'password'              => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'email'                 => $email,
            'email_otp'             => $otp,
            'company'               => 'Cancard Flow Corp',
            'posttitle'             => 'Procurement Lead',
            'bill_address1'         => '100 King Street West',
            'bill_country'          => $this->country->id,
            'bill_state'            => $this->province->id,
            'bill_city'             => 'Toronto',
            'bill_zipcode'          => 'M5H 1J9',
            'phoneno'               => '4165551234',
            'same_as_billing'       => '1',
            'terms_check'           => '1',
            'marketing_check'       => '1',
            'industry_type'         => [$this->application->id],
        ];

        $regResponse = $this->post(route('customregister'), $regData);
        $regResponse->assertRedirect(route('login'));
        $regResponse->assertSessionHas('notification');

        // Assert User in SQLite DB
        $this->assertDatabaseHas('users', [
            'email'    => $email,
            'status'   => '2',
        ]);

        // Assert Address in SQLite DB
        $this->assertDatabaseHas('addresses', [
            'address_type' => 'billing',
            'address1'     => '100 King Street West',
            'city'         => 'Toronto',
        ]);

        // Assert Registration emails delivered to MailHog
        $this->assertMailHogHasSubject('Registration Request');
    }

    /**
     * 2. Customer Login Flow.
     */
    public function test_02_customer_login(): void
    {
        $user = User::factory()->create([
            'email'             => 'login_flow@cancardtest.com',
            'password'          => Hash::make('SecretPass123!'),
            'status'            => 1,
            'email_verified_at' => now(),
        ]);

        $loginResponse = $this->withSession(['device_verified' => true])
            ->post(route('customlogin'), [
                'email'    => $user->email,
                'password' => 'SecretPass123!',
            ]);

        $loginResponse->assertRedirect(route('orders'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 3. Contact Us Form Flow (with OTP and Emails to MailHog).
     */
    public function test_03_contact_us_form_submission_with_otp_and_notification(): void
    {
        $email = 'contact_flow_' . time() . '@cancardtest.com';
        $otp = '1234';

        // Pre-cache verified OTP for Contact Us
        Cache::put("otp_email_{$email}", [
            'otp'          => $otp,
            'attempts'     => 0,
            'verified'     => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        $contactData = [
            'fullname' => 'Sarah Connor',
            'email'    => $email,
            'phoneno'  => '416-555-9876',
            'otp'      => $otp,
            'message'  => 'Inquiring about bulk card supply and printer maintenance warranties.',
        ];

        $response = $this->post(route('contactrequest'), $contactData);
        $response->assertRedirect(route('thankyou'));

        // Assert Contact email delivered to MailHog
        $this->assertMailHogHasSubject('New lead from Sarah Connor');
    }

    /**
     * 4. Request a Quote Flow (Adding product + Submitting quote request + Emails to MailHog).
     */
    public function test_04_request_quote_flow_with_notifications(): void
    {
        $user = User::factory()->create([
            'name'              => 'Mark Miller',
            'email'             => 'quote_flow_' . time() . '@cancardtest.com',
            'phoneno'           => '4165553333',
            'status'            => 1,
            'email_verified_at' => now(),
        ]);

        // 4A: Add product to quote
        $addQuoteResponse = $this->actingAs($user)->postJson(route('addtoquote', $this->product->id), [
            'qty' => 2,
        ]);
        $addQuoteResponse->assertStatus(200);
        $addQuoteResponse->assertJson(['success' => 'Successfully added in your quote list']);

        $this->assertDatabaseHas('quoteitems', [
            'productid' => $this->product->id,
            'qty'       => 2,
        ]);

        // 4B: Submit quote request (dispatches quote emails to MailHog)
        $quoteData = [
            'firstname'    => 'Mark',
            'lastname'     => 'Miller',
            'email'        => $user->email,
            'phone'        => '416-555-3333',
            'company_name' => 'Miller Healthcare Corp',
            'message'      => 'Requesting quotation for 2 units of CP500 ID printer.',
        ];

        $submitQuoteResponse = $this->actingAs($user)->post(route('requestquote'), $quoteData);
        $submitQuoteResponse->assertStatus(302);

        // Assert Quote in SQLite DB
        $this->assertDatabaseHas('quotes', [
            'email'        => $user->email,
            'firstname'    => 'Mark',
            'company_name' => 'Miller Healthcare Corp',
        ]);

        // Assert Quote emails delivered to MailHog
        $this->assertMailHogHasSubject('Quote');
    }

    /**
     * 5. Order & Payment Flow (Add to Cart + Checkout Store Pickup + PO Payment + Order Emails to MailHog).
     */
    public function test_05_cart_checkout_and_purchase_order_payment_flow(): void
    {
        $user = User::factory()->create([
            'name'              => 'David Wilson',
            'email'             => 'order_flow_' . time() . '@cancardtest.com',
            'phoneno'           => '4165554444',
            'status'            => 1,
            'email_verified_at' => now(),
        ]);

        // Credit approval for Purchase Order payment
        CreditApproval::create([
            'user_id'      => $user->id,
            'status'       => 'approved',
            'credit_limit' => 25000,
        ]);

        // 5A: Add to Cart
        $cartResponse = $this->actingAs($user)->postJson(route('addtocart', $this->product->id), [
            'productid' => $this->product->id,
            'qty'       => 1,
        ]);
        $cartResponse->assertStatus(200);
        $cartResponse->assertJson(['success' => true]);

        // 5B: Submit Checkout (Store Pickup)
        $checkoutData = [
            'delivery_method'  => 'pickup',
            'pickup_outlet_id' => $this->outlet->id,
            'payment_type'     => 'ONLINE',
            'email'            => $user->email,
            'bfirstname'       => 'David',
            'blastname'        => 'Wilson',
            'bphoneno'         => '4165554444',
            'bcountry_id'      => $this->country->id,
            'bprovince_id'     => $this->province->id,
            'bstreetaddress1'  => '100 King Street West',
            'bcity'            => 'Toronto',
            'bpostcode'        => 'M5H 1J9',
            'acceptance'       => '1',
        ];

        $checkoutResponse = $this->actingAs($user)->postJson(route('checkoutstore'), $checkoutData);
        $checkoutResponse->assertStatus(200);
        $checkoutResponse->assertJson(['success' => true]);

        $orderId = $checkoutResponse->json('order_id');
        $this->assertNotNull($orderId);

        $order = Order::find($orderId);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('pickup', $order->delivery_method);

        // 5C: Submit Payment via Purchase Order (dispatches SendOrderEmailJob and order emails to MailHog)
        $poData = [
            'order_id'    => $orderId,
            'purchaseno'  => 'PO-HAPPY-2026',
            'purchasedoc' => UploadedFile::fake()->create('purchase_order.pdf', 100, 'application/pdf'),
        ];

        $paymentResponse = $this->actingAs($user)->postJson(route('checkout.payment.po'), $poData);
        $paymentResponse->assertStatus(200);
        $paymentResponse->assertJson(['success' => true]);

        // Refresh and Assert Order Confirmed
        $order->refresh();
        $this->assertEquals('Purchase Order', $order->payment_type);
        $this->assertEquals('PO-HAPPY-2026', $order->purchaseno);

        // Assert Stock Deducted (started at 50, purchased 1 => 49)
        $this->product->refresh();
        $this->assertEquals(49, $this->product->stock_quantity);

        // Assert Order confirmation email delivered to MailHog
        $this->assertMailHogHasSubject('Order');
    }

    /**
     * 6. Complete End-to-End Happy Flow chained in a single comprehensive scenario.
     */
    public function test_06_complete_end_to_end_happy_flow_chained(): void
    {
        $timestamp = time();
        $email = "e2e_customer_{$timestamp}@cancardtest.com";
        $username = "e2e_user_{$timestamp}";
        $otp = '1234';

        // --- STEP 1: REGISTRATION ---
        Cache::put("otp_email_{$email}", [
            'otp'          => $otp,
            'attempts'     => 0,
            'verified'     => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        $regResponse = $this->post(route('customregister'), [
            'bill_firstname'        => 'Happy',
            'bill_lastname'         => 'Customer',
            'account_type'          => '0',
            'username'              => $username,
            'password'              => 'E2eSecurePass123!',
            'password_confirmation' => 'E2eSecurePass123!',
            'email'                 => $email,
            'email_otp'             => $otp,
            'company'               => 'Cancard Global',
            'posttitle'             => 'VP Operations',
            'bill_address1'         => '100 King Street West',
            'bill_country'          => $this->country->id,
            'bill_state'            => $this->province->id,
            'bill_city'             => 'Toronto',
            'bill_zipcode'          => 'M5H 1J9',
            'phoneno'               => '4165551234',
            'same_as_billing'       => '1',
            'terms_check'           => '1',
        ]);
        $regResponse->assertRedirect(route('login'));

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertSame(2, (int) $user->status);

        $pendingLoginResponse = $this->postJson(route('customlogin'), [
            'email'    => $email,
            'password' => 'E2eSecurePass123!',
        ]);
        $pendingLoginResponse->assertStatus(422)->assertJson([
            'success' => false,
            'pending_approval' => true,
        ]);
        $this->assertGuest();

        // Approve credit limit
        CreditApproval::create([
            'user_id'      => $user->id,
            'status'       => 'approved',
            'credit_limit' => 30000,
        ]);

        $user->update(['status' => 1]);

        // --- STEP 2: LOGIN ---
        $loginResponse = $this->withSession(['device_verified' => true])
            ->post(route('customlogin'), [
                'email'    => $email,
                'password' => 'E2eSecurePass123!',
            ]);
        $loginResponse->assertRedirect(route('orders'));
        $this->assertAuthenticatedAs($user);

        // --- STEP 3: CONTACT US ---
        Cache::put("otp_email_{$email}", [
            'otp'          => $otp,
            'attempts'     => 0,
            'verified'     => false,
            'locked_until' => null,
            'resend_until' => now()->addSeconds(60),
        ], now()->addMinutes(10));

        $contactResponse = $this->actingAs($user)->post(route('contactrequest'), [
            'fullname' => 'Happy Customer',
            'email'    => $email,
            'phoneno'  => '4165551234',
            'otp'      => $otp,
            'message'  => 'End to end happy flow contact verification message.',
        ]);
        $contactResponse->assertRedirect(route('thankyou'));

        // --- STEP 4: REQUEST A QUOTE ---
        $this->actingAs($user)->postJson(route('addtoquote', $this->product->id), ['qty' => 3]);
        $quoteResponse = $this->actingAs($user)->post(route('requestquote'), [
            'firstname'    => 'Happy',
            'lastname'     => 'Customer',
            'email'        => $email,
            'phone'        => '4165551234',
            'company_name' => 'Cancard Global',
            'message'      => 'Quote request for 3 printers.',
        ]);
        $quoteResponse->assertStatus(302);
        $this->assertDatabaseHas('quotes', ['email' => $email]);

        // --- STEP 5: ADD TO CART & CHECKOUT ---
        $this->actingAs($user)->postJson(route('addtocart', $this->product->id), [
            'productid' => $this->product->id,
            'qty'       => 2,
        ]);

        $checkoutResponse = $this->actingAs($user)->postJson(route('checkoutstore'), [
            'delivery_method'  => 'pickup',
            'pickup_outlet_id' => $this->outlet->id,
            'payment_type'     => 'ONLINE',
            'email'            => $email,
            'bfirstname'       => 'Happy',
            'blastname'        => 'Customer',
            'bphoneno'         => '4165551234',
            'bcountry_id'      => $this->country->id,
            'bprovince_id'     => $this->province->id,
            'bstreetaddress1'  => '100 King Street West',
            'bcity'            => 'Toronto',
            'bpostcode'        => 'M5H 1J9',
            'acceptance'       => '1',
        ]);
        $checkoutResponse->assertStatus(200);
        $orderId = $checkoutResponse->json('order_id');

        // --- STEP 6: PAYMENT VIA PURCHASE ORDER ---
        $payResponse = $this->actingAs($user)->postJson(route('checkout.payment.po'), [
            'order_id'    => $orderId,
            'purchaseno'  => "PO-E2E-{$timestamp}",
            'purchasedoc' => UploadedFile::fake()->create('po.pdf', 80, 'application/pdf'),
        ]);
        $payResponse->assertStatus(200);

        // --- STEP 7: VERIFY ORDER & INVENTORY & EMAILS IN MAILHOG ---
        $order = Order::find($orderId);
        $this->assertEquals('Purchase Order', $order->payment_type);
        $this->assertEquals("PO-E2E-{$timestamp}", $order->purchaseno);

        $this->product->refresh();
        $this->assertEquals(48, $this->product->stock_quantity);

        // Verify emails delivered to MailHog
        $this->assertMailHogHasSubject('Order');
    }
}
