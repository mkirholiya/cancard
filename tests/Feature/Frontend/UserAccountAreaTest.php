<?php

namespace Tests\Feature\Frontend;

use Illuminate\Support\Facades\Schema;

/**
 * Authenticated customer area: profile, orders, quotes, addresses, checkout guard.
 */
class UserAccountAreaTest extends FrontendFeatureTestCase
{
    /**
     * @return array<string, array{0: string, 1: array<string, mixed>}>
     */
    public static function guestRedirectRoutesProvider(): array
    {
        return [
            'profile' => ['profile', []],
            'orders' => ['orders', []],
            'myquotes' => ['myquotes', []],
            'addresses' => ['addresses', []],
            'shippingaddress' => ['shippingaddress', []],
            'billingaddress' => ['billingaddress', []],
            'security' => ['security', []],
            'checkout' => ['checkout', []],
            'order_success' => ['order.success', []],
            'orderdetail' => ['orderdetail', ['id' => 999999]],
            'invoice' => ['invoice', ['id' => 999999]],
            'myquotedetail' => ['myquotedetail', ['id' => 999999]],
            'add_shipping_more' => ['add.shipping.more.addresses', []],
        ];
    }

    /**
     * @dataProvider guestRedirectRoutesProvider
     */
    public function test_guest_is_redirected_to_login_for_protected_route(string $routeName, array $parameters): void
    {
        $this->get(route($routeName, $parameters))
            ->assertRedirect(route('login'));
    }

    public function test_verified_user_can_view_profile(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('profile')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_verified_user_can_view_orders(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('orders')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_verified_user_can_view_my_quotes(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('myquotes')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_verified_user_can_view_addresses(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('addresses')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_verified_user_can_view_shipping_address_form(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('shippingaddress')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_verified_user_can_view_billing_address_form(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('billingaddress')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_verified_user_can_view_security_page(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('security')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_verified_user_can_view_payment_settings(): void
    {
        if (! Schema::hasTable('payment_setting')) {
            $this->markTestSkipped('payment_setting table is not present in migrated schema.');
        }

        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('paymentsetting')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }

    public function test_checkout_redirects_to_cart_when_empty(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->actingAs($user)
            ->get(route('checkout'))
            ->assertRedirect(route('cart'));
    }

    public function test_verified_user_can_view_favorites(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('favorites')),
            ['DOCTYPE html', 'myaccount-wrap']
        );
    }
}
