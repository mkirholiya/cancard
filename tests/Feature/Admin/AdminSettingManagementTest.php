<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Services\DeviceService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminSettingManagementTest extends AdminFeatureTestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_view_restructured_settings_index_page(): void
    {
        $admin = $this->makeSuperAdmin();

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.settings.index'));

        $response->assertOk();
        $response->assertSee('Application settings');
        $response->assertSee('Security & Verification');
        $response->assertSee('device_verification_enabled');
        $response->assertSee('setting-quick-toggle');
    }

    public function test_super_admin_can_toggle_device_verification_setting(): void
    {
        $admin = $this->makeSuperAdmin();

        $setting = Setting::updateOrCreate(
            ['key' => 'device_verification_enabled'],
            [
                'title' => 'Device Verification (Email OTP)',
                'group_name' => 'security',
                'value' => '1',
                'is_default' => true,
            ]
        );

        $this->assertTrue(DeviceService::isDeviceVerificationEnabled());

        // Toggle to disabled (0)
        $response = $this->actingAs($admin, 'admin')
            ->putJson(route('admin.settings.update', $setting->id), [
                'value' => '0',
            ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertEquals('0', $setting->fresh()->value);
        $this->assertFalse(DeviceService::isDeviceVerificationEnabled());

        // Toggle back to enabled (1)
        $response2 = $this->actingAs($admin, 'admin')
            ->putJson(route('admin.settings.update', $setting->id), [
                'value' => '1',
            ]);

        $response2->assertOk();
        $this->assertEquals('1', $setting->fresh()->value);
        $this->assertTrue(DeviceService::isDeviceVerificationEnabled());
    }

    public function test_built_in_settings_cannot_be_deleted(): void
    {
        $admin = $this->makeSuperAdmin();

        $setting = Setting::updateOrCreate(
            ['key' => 'device_verification_enabled'],
            [
                'title' => 'Device Verification (Email OTP)',
                'group_name' => 'security',
                'value' => '1',
                'is_default' => true,
            ]
        );

        $response = $this->actingAs($admin, 'admin')
            ->deleteJson(route('admin.settings.destroy', $setting->id));

        $response->assertStatus(422);
        $this->assertNotNull(Setting::find($setting->id));
    }

    public function test_super_admin_can_create_and_delete_custom_setting(): void
    {
        $admin = $this->makeSuperAdmin();

        $storeResponse = $this->actingAs($admin, 'admin')
            ->postJson(route('admin.settings.store'), [
                'key' => 'custom_security_notice',
                'title' => 'Custom Security Notice',
                'group_name' => 'security',
                'value' => 'Always protect your account.',
            ]);

        $storeResponse->assertCreated();
        $storeResponse->assertJson(['success' => true]);

        $setting = Setting::where('key', 'custom_security_notice')->first();
        $this->assertNotNull($setting);
        $this->assertFalse($setting->is_default);

        $deleteResponse = $this->actingAs($admin, 'admin')
            ->deleteJson(route('admin.settings.destroy', $setting->id));

        $deleteResponse->assertOk();
        $this->assertNull(Setting::find($setting->id));
    }
}
