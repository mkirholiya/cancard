<?php

namespace Tests\Feature\Frontend;

/**
 * Public storefront and marketing pages (no login).
 */
class FrontendPublicPagesTest extends FrontendFeatureTestCase
{
    /**
     * @return array<string, array{0: string, 1: string[]}>
     */
    public static function publicGetRoutesProvider(): array
    {
        $html = ['DOCTYPE html'];

        return [
            'homepage' => ['homepage', array_merge($html, ['hero-section'])],
            'new' => ['new', $html],
            'about_us' => ['aboutus', $html],
            'about' => ['about', $html],
            'terms' => ['termsandconditions', $html],
            'privacy' => ['privacypolicy', $html],
            'contact' => ['contactus', $html],
            'cart' => ['cart', $html],
            'products' => ['allproductscategory', $html],
            'store' => ['store', $html],
            'blog' => ['blog', $html],
            'demostore' => ['demostore', $html],
            'services' => ['servicesupport', $html],
            'thank_you' => ['thankyou', $html],
            '404_page' => ['page404', $html],
        ];
    }

    /**
     * @dataProvider publicGetRoutesProvider
     */
    public function test_public_page_is_valid_html(string $routeName, array $mustContain): void
    {
        $response = $this->get(route($routeName));
        $this->assertHtmlPage($response, $mustContain);
    }

    public function test_fortify_login_page_renders(): void
    {
        $this->assertHtmlPage($this->get('/login'), ['DOCTYPE html']);
    }

    public function test_fortify_register_page_renders(): void
    {
        $this->assertHtmlPage($this->get('/register'), ['DOCTYPE html']);
    }

    public function test_fortify_forgot_password_page_renders(): void
    {
        $this->assertHtmlPage($this->get('/forgot-password'), ['DOCTYPE html']);
    }

    public function test_named_news_route_redirects_to_blog(): void
    {
        $this->get(route('news'))
            ->assertStatus(301)
            ->assertRedirect('/blog');
    }

    public function test_unknown_product_slug_returns_404(): void
    {
        $this->get(route('productdetail', ['slug' => 'no-such-product-slug-'.uniqid()]))
            ->assertNotFound();
    }

    public function test_unknown_blog_category_returns_404(): void
    {
        $this->get(route('blogcategory', ['slug' => 'missing-category-'.uniqid()]))
            ->assertNotFound();
    }

    public function test_currency_current_endpoint_returns_json(): void
    {
        $this->get(route('currency.current'))
            ->assertOk()
            ->assertJsonStructure(['currency' => ['code', 'symbol', 'exchange_rate', 'decimal_numbers']]);
    }

    public function test_currency_switch_accepts_default_currency(): void
    {
        $this->postJson(route('currency.switch'), ['currency_code' => 'USD'])
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_currency_switch_rejects_unknown_code(): void
    {
        $this->postJson(route('currency.switch'), ['currency_code' => 'ZZZ'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['currency_code']);
    }

    public function test_cart_count_returns_json_count(): void
    {
        $this->assertJsonResponseOk(
            $this->getJson(route('cart.count')),
            ['count']
        );
    }

    public function test_cart_mini_returns_html_and_count(): void
    {
        $this->assertJsonResponseOk(
            $this->getJson(route('cart.mini')),
            ['html', 'count']
        );
    }

    public function test_quote_count_endpoint_returns_numeric(): void
    {
        $response = $this->get(route('myquotecount'));
        $response->assertOk();
        $this->assertIsNumeric($response->getContent());
    }

    public function test_sitemap_returns_xml(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('xml', strtolower((string) $response->headers->get('Content-Type')));
        $this->assertStringContainsString('<', $response->getContent());
    }
}
