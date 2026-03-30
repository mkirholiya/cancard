<?php

namespace Tests\Feature\Admin;

use App\Models\OrderStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * STANDARD PATTERN: admin resource routes (permission middleware + Form Request + JSON/HTML).
 *
 * Copy this file for another resource by replacing:
 * - ROUTE_PREFIX / ROUTE_NAMES (e.g. admin.coupons.*)
 * - Permission keys (e.g. admin.coupons.index)
 * - Model + factory or minimal create payload
 * - Validation cases to match your *Request rules
 * - Drop or swap sections that do not apply (e.g. no AJAX index, redirect instead of JSON)
 *
 * This example uses OrderStatusController: resource except show/create/edit, JSON store/update/destroy,
 * HTML index + DataTables JSON when ajax().
 */
class StandardAdminResourceRouteTest extends AdminFeatureTestCase
{
    /** @var string Route name prefix without trailing dot */
    private const ROUTE_PREFIX = 'admin.order-statuses';

    /*
     * Map permissions in your controller to Spatie names, e.g.:
     * admin.order-statuses.index, .create, .edit, .delete
     * Use makeLimitedAdmin() vs makeSuperAdmin() to assert 403 vs 200.
     */

    // -------------------------------------------------------------------------
    // Access control
    // -------------------------------------------------------------------------

    public function test_guest_is_redirected_from_index_to_admin_login(): void
    {
        $this->get(route(self::ROUTE_PREFIX.'.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_limited_admin_is_forbidden_on_index(): void
    {
        $admin = $this->makeLimitedAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route(self::ROUTE_PREFIX.'.index'))
            ->assertForbidden();
    }

    public function test_super_admin_can_view_index_html(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->assertHtmlPage(
            $this->actingAs($admin, 'admin')->get(route(self::ROUTE_PREFIX.'.index')),
            ['DOCTYPE html', 'pcoded-main-container']
        );
    }

    public function test_super_admin_index_ajax_returns_json_data_shape(): void
    {
        $admin = $this->makeSuperAdmin();
        OrderStatus::query()->delete();

        OrderStatus::create([
            'code' => 'tpl_pending',
            'label' => 'Template Pending',
            'badge_color' => 'secondary',
            'icon' => null,
            'sort_order' => 10,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->getJson(route(self::ROUTE_PREFIX.'.index'), [
                'X-Requested-With' => 'XMLHttpRequest',
            ]);

        $response->assertOk();
        $response->assertJsonStructure(['data' => [['id', 'label', 'actions']]]);
    }

    public function test_limited_admin_cannot_post_store(): void
    {
        $admin = $this->makeLimitedAdmin();

        $this->actingAs($admin, 'admin')
            ->postJson(route(self::ROUTE_PREFIX.'.store'), $this->validStorePayload())
            ->assertForbidden();
    }

    // -------------------------------------------------------------------------
    // store: validation + success
    // -------------------------------------------------------------------------

    public function test_store_rejects_invalid_payload(): void
    {
        $admin = $this->makeSuperAdmin();

        $cases = [
            'missing_label' => [
                'body' => array_merge($this->validStorePayload(), ['label' => '']),
                'errors' => ['label'],
            ],
            'invalid_badge_color' => [
                'body' => array_merge($this->validStorePayload(), ['badge_color' => 'not-a-bootstrap-color']),
                'errors' => ['badge_color'],
            ],
        ];

        foreach ($cases as $label => $case) {
            $response = $this->actingAs($admin, 'admin')
                ->postJson(route(self::ROUTE_PREFIX.'.store'), $case['body']);

            $response->assertStatus(422, "Case [{$label}]");
            $response->assertJsonValidationErrors($case['errors']);
        }
    }

    public function test_store_accepts_valid_payload_and_persists(): void
    {
        $admin = $this->makeSuperAdmin();
        $uniqueLabel = 'Standard Test Status '.substr(str_shuffle('abcdefghijklmnopqrstuvwxyz'), 0, 6);

        $response = $this->actingAs($admin, 'admin')
            ->postJson(route(self::ROUTE_PREFIX.'.store'), array_merge($this->validStorePayload(), [
                'label' => $uniqueLabel,
            ]));

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('order_statuses', [
            'label' => $uniqueLabel,
            'badge_color' => 'primary',
        ]);
    }

    public function test_store_rejects_duplicate_label(): void
    {
        $admin = $this->makeSuperAdmin();
        $label = 'Dup Label '.substr(str_shuffle('abcdefghijklmnopqrstuvwxyz'), 0, 6);

        OrderStatus::create([
            'code' => 'dup_code_'.uniqid(),
            'label' => $label,
            'badge_color' => 'secondary',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->postJson(route(self::ROUTE_PREFIX.'.store'), array_merge($this->validStorePayload(), [
                'label' => $label,
            ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['label']);
    }

    // -------------------------------------------------------------------------
    // update: validation + success
    // -------------------------------------------------------------------------

    public function test_update_rejects_invalid_payload(): void
    {
        $admin = $this->makeSuperAdmin();
        $status = $this->makeOrderStatus(['label' => 'Upd Invalid Base '.uniqid()]);

        $response = $this->actingAs($admin, 'admin')
            ->putJson(route(self::ROUTE_PREFIX.'.update', $status), [
                'label' => '',
                'badge_color' => 'primary',
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['label']);
    }

    public function test_update_accepts_valid_payload(): void
    {
        $admin = $this->makeSuperAdmin();
        $status = $this->makeOrderStatus(['label' => 'Upd Ok Base '.uniqid()]);
        $newLabel = 'Upd Ok New '.substr(str_shuffle('abcdefghijklmnopqrstuvwxyz'), 0, 8);

        $response = $this->actingAs($admin, 'admin')
            ->putJson(route(self::ROUTE_PREFIX.'.update', $status), [
                'label' => $newLabel,
                'badge_color' => 'success',
                'is_active' => true,
                'sort_order' => 20,
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('order_statuses', [
            'id' => $status->id,
            'label' => $newLabel,
            'badge_color' => 'success',
        ]);
    }

    // -------------------------------------------------------------------------
    // destroy: business rule + success
    // -------------------------------------------------------------------------

    public function test_destroy_blocked_when_orders_reference_status_code(): void
    {
        $admin = $this->makeSuperAdmin();
        $status = $this->makeOrderStatus([
            'code' => 'blocked_del_'.uniqid(),
            'label' => 'Blocked Del '.uniqid(),
        ]);

        $this->insertMinimalOrderWithStatus($status->code);

        $response = $this->actingAs($admin, 'admin')
            ->deleteJson(route(self::ROUTE_PREFIX.'.destroy', $status));

        $response->assertOk();
        $response->assertJson(['success' => false]);
        $this->assertDatabaseHas('order_statuses', ['id' => $status->id]);
    }

    public function test_destroy_succeeds_when_unused(): void
    {
        $admin = $this->makeSuperAdmin();
        $status = $this->makeOrderStatus([
            'code' => 'free_del_'.uniqid(),
            'label' => 'Free Del '.uniqid(),
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->deleteJson(route(self::ROUTE_PREFIX.'.destroy', $status));

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $this->assertDatabaseMissing('order_statuses', ['id' => $status->id]);
    }

    // -------------------------------------------------------------------------
    // Extra route on same resource (reorder) — optional pattern for custom actions
    // -------------------------------------------------------------------------

    public function test_reorder_validation_and_success(): void
    {
        $admin = $this->makeSuperAdmin();
        $a = $this->makeOrderStatus(['code' => 're_a_'.uniqid(), 'label' => 'Re A '.uniqid(), 'sort_order' => 10]);
        $b = $this->makeOrderStatus(['code' => 're_b_'.uniqid(), 'label' => 'Re B '.uniqid(), 'sort_order' => 20]);

        $bad = $this->actingAs($admin, 'admin')
            ->postJson(route('admin.order-statuses.reorder'), ['order' => [999999999]]);
        $bad->assertStatus(422);

        $ok = $this->actingAs($admin, 'admin')
            ->postJson(route('admin.order-statuses.reorder'), [
                'order' => [$b->id, $a->id],
            ]);
        $ok->assertOk();
        $ok->assertJson(['success' => true]);

        $this->assertSame(10, (int) $b->fresh()->sort_order);
        $this->assertSame(20, (int) $a->fresh()->sort_order);
    }

    // -------------------------------------------------------------------------
    // Helpers — copy and adapt per resource
    // -------------------------------------------------------------------------

    protected function validStorePayload(): array
    {
        return [
            'label' => 'Placeholder',
            'badge_color' => 'primary',
            'icon' => null,
            'sort_order' => 100,
            'is_active' => true,
        ];
    }

    protected function makeOrderStatus(array $overrides = []): OrderStatus
    {
        return OrderStatus::create(array_merge([
            'code' => 'code_'.str_replace('.', '_', uniqid('', true)),
            'label' => 'Label '.substr(str_shuffle('abcdefghijklmnopqrstuvwxyz'), 0, 8),
            'badge_color' => 'secondary',
            'icon' => null,
            'sort_order' => 50,
            'is_active' => true,
        ], $overrides));
    }

    protected function insertMinimalOrderWithStatus(string $statusCode): void
    {
        $user = User::factory()->create();

        DB::table('orders')->insert([
            'user_id' => $user->id,
            'division_id' => 1,
            'district_id' => 1,
            'state_id' => 1,
            'name' => 'Test Customer',
            'email' => 'order-test@example.test',
            'phone' => '5550100',
            'payment_type' => 'test',
            'amount' => 1.00,
            'invoice_no' => 'INV-'.uniqid(),
            'order_date' => '1',
            'order_month' => '1',
            'order_year' => '2025',
            'status' => $statusCode,
            'currency' => 'USD',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
