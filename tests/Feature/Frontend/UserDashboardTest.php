<?php

namespace Tests\Feature\Frontend;

/**
 * Jetstream / Fortify user dashboard and "verified" gate.
 */
class UserDashboardTest extends FrontendFeatureTestCase
{
    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_verified_user_can_view_dashboard(): void
    {
        $user = $this->makeVerifiedCustomer();

        $this->assertHtmlPage(
            $this->actingAs($user)->get(route('dashboard')),
            ['DOCTYPE html', 'My Dashboard', 'myaccount-wrap']
        );
    }
}
