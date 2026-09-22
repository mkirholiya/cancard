<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Order;
use App\Models\PickupOutlet;
use App\Models\Product;
use App\Models\Province;
use App\Models\SubCategory;
use App\Models\User;
use App\Services\ShippingService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class LocalPickupAndShippingMultiplierTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['session.driver' => 'file']);

        if (!\Illuminate\Support\Facades\Schema::hasTable('customerprice')) {
            \Illuminate\Support\Facades\Schema::create('customerprice', function ($table) {
                $table->id();
                $table->unsignedBigInteger('productid')->nullable();
                $table->unsignedBigInteger('customerid')->nullable();
                $table->string('price')->nullable();
                $table->string('discountprice')->nullable();
                $table->timestamps();
            });
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('cart')) {
            \Illuminate\Support\Facades\Schema::table('cart', function ($table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('cart', 'userid')) {
                    $table->unsignedBigInteger('userid')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('cart', 'qty')) {
                    $table->integer('qty')->default(1);
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('cart', 'sessionid')) {
                    $table->string('sessionid')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('cart', 'optionid')) {
                    $table->unsignedBigInteger('optionid')->nullable();
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('cart', 'accessories_json')) {
                    $table->text('accessories_json')->nullable();
                }
            });
        }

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
    }

    public function test_shipping_rate_multiplier_is_applied_to_shipengine_rates()
    {
        config([
            'shipping.rate_multiplier'      => 1.20,
            'services.shipengine.api_key'   => 'test-key',
            'services.shipengine.carrier_ids' => ['se-carrier-1'],
        ]);

        $service = app(ShippingService::class);
        $this->assertEquals(1.20, $service->getRateMultiplier());

        // Mock Guzzle client on ShippingService
        $mock = new MockHandler([
            new GuzzleResponse(200, [], json_encode([
                'rate_response' => [
                    'rates' => [
                        [
                            'rate_id' => 'se-12345',
                            'service_type' => ['name' => 'UPS Ground'],
                            'shipping_amount' => [
                                'currency' => 'usd',
                                'amount' => 50.00,
                            ],
                            'delivery_days' => 3,
                        ],
                    ],
                    'invalid_rates' => [],
                ],
            ])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $reflector = new \ReflectionProperty(ShippingService::class, 'client');
        $reflector->setAccessible(true);
        $reflector->setValue($service, $client);

        $result = $service->getShippingRates([
            'carrier_ids' => ['se-carrier-1'],
            'ship_from'   => ['postal_code' => 'L3R 5H6', 'country_code' => 'CA'],
            'ship_to'     => ['postal_code' => '10001', 'country_code' => 'US'],
            'packages'    => [['weight' => ['value' => 1.0, 'unit' => 'pound']]],
        ]);

        $rates = $result['rate_response']['rates'] ?? [];
        $this->assertNotEmpty($rates);
        $this->assertEquals('se-12345', $rates[0]['rate_id']);
        // 50.00 * 1.20 = 60.00
        $this->assertEquals(60.00, $rates[0]['shipping_amount']['amount']);
        $this->assertEquals(50.00, $rates[0]['original_shipping_amount']);
    }

    public function test_pickup_outlet_model_and_active_scope()
    {
        $outlet = PickupOutlet::create([
            'name'            => 'Test Outlet Toronto',
            'address'         => '456 Queen St W',
            'city'            => 'Toronto',
            'state'           => 'ON',
            'postcode'        => 'M5V 2A8',
            'country'         => 'Canada',
            'phone'           => '416-555-0199',
            'operating_hours' => 'Mon-Fri 9am-5pm',
            'status'          => 1,
            'is_default'      => false,
        ]);

        $this->assertStringContainsString('456 Queen St W', $outlet->full_address);
        $this->assertStringContainsString('Toronto', $outlet->full_address);

        $activeOutlets = PickupOutlet::active()->pluck('id')->toArray();
        $this->assertContains($outlet->id, $activeOutlets);

        // Test inactive scope filtering
        $outlet->update(['status' => 0]);
        $activeOutletsAfter = PickupOutlet::active()->pluck('id')->toArray();
        $this->assertNotContains($outlet->id, $activeOutletsAfter);
    }

    public function test_checkout_shipping_rates_endpoint_returns_free_for_pickup()
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'customer_id'       => 'CUST-TEST-' . rand(1000, 9999),
        ]);

        $category = Category::create([
            'name'   => 'Card Printers',
            'slug'   => 'card-printers-' . uniqid(),
            'status' => 1,
        ]);

        $product = Product::create([
            'productname' => 'Test Ribbon',
            'slug'        => 'test-ribbon-' . uniqid(),
            'productsku'  => 'SKU-' . rand(1000, 9999),
            'catids'      => (string) $category->id,
            'price'       => '30.00',
            'weight'      => 1.0,
            'status'      => 1,
        ]);

        Cart::create([
            'userid'    => $user->id,
            'productid' => $product->id,
            'qty'       => 1,
            'price'     => 30.00,
        ]);

        $response = $this->actingAs($user)->postJson(route('checkout.shipping-rates'), [
            'delivery_method' => 'pickup',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success'       => true,
            'free_shipping' => true,
            'is_pickup'     => true,
        ]);
    }

    public function test_checkout_order_creation_stores_pickup_delivery_method_and_zero_shipping()
    {
        $outlet = PickupOutlet::create([
            'name'            => 'Markham Test Branch',
            'address'         => '100 Technology Dr',
            'city'            => 'Markham',
            'state'           => 'ON',
            'postcode'        => 'L3R 5H6',
            'country'         => 'Canada',
            'phone'           => '905-555-1234',
            'operating_hours' => 'Mon-Fri 8:30am-5pm',
            'status'          => 1,
            'is_default'      => true,
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'customer_id'       => 'CUST-TEST-' . rand(1000, 9999),
        ]);

        $country = Country::create([
            'title'    => 'Canada',
            'iso_code' => 'CA',
            'status'   => 'active',
        ]);
        $province = Province::create([
            'country_id' => $country->id,
            'title'      => 'Ontario',
            'iso_code'   => 'CA-ON',
            'status'     => 'active',
        ]);

        $category = Category::create([
            'name'   => 'Card Printers',
            'slug'   => 'card-printers-' . uniqid(),
            'status' => 1,
        ]);

        $product = Product::create([
            'productname' => 'Test Card Ribbon',
            'slug'        => 'test-card-ribbon-' . uniqid(),
            'productsku'  => 'RIBBON-' . rand(1000, 9999),
            'catids'      => (string) $category->id,
            'price'       => '25.00',
            'weight'      => 1.0,
            'status'      => 1,
        ]);

        Cart::create([
            'userid'    => $user->id,
            'productid' => $product->id,
            'qty'       => 2,
            'price'     => $product->price,
        ]);

        $checkoutData = [
            'delivery_method'  => 'pickup',
            'pickup_outlet_id' => $outlet->id,
            'email'            => 'alex.smith@example.com',
            'payment_type'     => 'ONLINE',
            'acceptance'       => '1',
            'bfirstname'       => 'Alex',
            'blastname'        => 'Smith',
            'bphoneno'         => '416-555-4321',
            'bcountry_id'      => $country->id,
            'bprovince_id'     => $province->id,
            'bstreetaddress1'  => '789 King St W',
            'bcity'            => 'Toronto',
            'bpostcode'        => 'M5V 1J5',
            'ordernotes'       => 'Will pick up on Wednesday',
        ];

        $response = $this->actingAs($user)
            ->postJson(route('checkoutstore'), $checkoutData);

        if ($response->status() !== 200) {
            dump($response->getContent());
        }

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $orderId = $response->json('order_id');
        $this->assertNotEmpty($orderId);

        $order = Order::find($orderId);
        $this->assertNotNull($order);

        // Assert order delivery fields
        $this->assertEquals('pickup', $order->delivery_method);
        $this->assertEquals($outlet->id, $order->pickup_outlet_id);
        $this->assertEquals(0.00, (float) $order->shipping);
        $this->assertStringContainsString('Store Pickup', $order->ship_via);
        $this->assertEquals($outlet->name, $order->pickupOutlet->name);

        // Assert shipping details JSON structure
        $this->assertIsArray($order->shipping_details);
        $this->assertEquals('pickup', $order->shipping_details['delivery_method'] ?? null);
        $this->assertEquals($outlet->id, $order->shipping_details['pickup_outlet_id'] ?? null);
    }

    public function test_admin_order_detail_view_renders_correctly_for_pickup_order()
    {
        $outlet = PickupOutlet::create([
            'name'            => 'Markham Test Branch',
            'address'         => '100 Technology Dr',
            'city'            => 'Markham',
            'state'           => 'ON',
            'postcode'        => 'L3R 5H6',
            'country'         => 'Canada',
            'phone'           => '905-555-1234',
            'status'          => 1,
            'is_default'      => true,
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'customer_id'       => 'CUST-TEST-' . rand(1000, 9999),
        ]);

        $order = Order::create([
            'user_id'          => $user->id,
            'email'            => $user->email,
            'phone'            => '1234567890',
            'orderno'          => '#100099999',
            'delivery_method'  => 'pickup',
            'pickup_outlet_id' => $outlet->id,
            'currency'         => 'USD',
            'subtotal'         => 100.00,
            'totalamount'      => 100.00,
            'shipping'         => 0.00,
            'payment_type'     => 'ONLINE',
            'invoice_no'       => 'CC12345678',
            'order_date'       => '22 September 2026',
            'order_month'      => 'September',
            'order_year'       => '2026',
            'status'           => 'pending',
        ]);

        // Test rendering view with Eloquent Order
        $viewEloquent = view('backend.order.orderdetail', [
            'order'              => $order,
            'orderitems'         => collect(),
            'orderpaymentdetail' => null,
            'refunds'            => collect(),
            'totalRefunded'      => 0,
            'isRefundable'       => false,
            'refundInitiated'    => false,
            'statusMeta'         => ['color' => 'secondary', 'icon' => 'bx-circle'],
            'errors'             => new \Illuminate\Support\ViewErrorBag(),
        ])->render();

        $this->assertStringContainsString('Markham Test Branch', $viewEloquent);

        // Test with stdClass (as previously returned by DB::table('orders')->first())
        $stdOrder = \Illuminate\Support\Facades\DB::table('orders')->where('id', $order->id)->first();
        $viewStd = view('backend.order.orderdetail', [
            'order'              => $stdOrder,
            'orderitems'         => collect(),
            'orderpaymentdetail' => null,
            'refunds'            => collect(),
            'totalRefunded'      => 0,
            'isRefundable'       => false,
            'refundInitiated'    => false,
            'statusMeta'         => ['color' => 'secondary', 'icon' => 'bx-circle'],
            'errors'             => new \Illuminate\Support\ViewErrorBag(),
        ])->render();

        $this->assertStringContainsString('Markham Test Branch', $viewStd);
    }
}
