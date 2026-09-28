<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SettingRequest;
use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->guard('admin')->user();
        if (! ($user instanceof Admin) || ! $user->can('admin.settings.index')) {
            abort(403);
        }

        $allSettings = Setting::query()->orderBy('key')->get();

        $preferredOrder = ['general', 'security', 'tax_shipping', 'orders', 'shop_messages'];
        $dbGroups = Setting::distinctGroupNames()->all();
        $sectionIds = array_values(array_unique(array_merge(
            array_intersect($preferredOrder, $dbGroups),
            $dbGroups
        )));

        $settingsBySection = [];
        foreach ($sectionIds as $sectionId) {
            $settingsBySection[$sectionId] = $allSettings->where('group_name', $sectionId)->values();
        }

        $sectionMeta = [
            'general' => [
                'title' => 'General Settings',
                'icon' => 'icon-mdi-cog-outline',
                'badge' => 'primary',
                'description' => 'System-wide preferences, download behaviors, and lead capture controls.',
            ],
            'security' => [
                'title' => 'Security & Verification',
                'icon' => 'icon-mdi-shield-check-outline',
                'badge' => 'danger',
                'description' => 'Device verification, multi-device sessions, and customer login authentication controls.',
            ],
            'tax_shipping' => [
                'title' => 'Tax & Shipping',
                'icon' => 'icon-mdi-truck-fast-outline',
                'badge' => 'info',
                'description' => 'Fallback flat rates, rate multipliers, and tax calculations for fulfillment.',
            ],
            'orders' => [
                'title' => 'Order Configuration',
                'icon' => 'icon-mdi-cart-outline',
                'badge' => 'warning',
                'description' => 'Default status assignments for online store orders and offline purchase orders.',
            ],
            'shop_messages' => [
                'title' => 'Shop Messages & Notices',
                'icon' => 'icon-mdi-message-text-outline',
                'badge' => 'success',
                'description' => 'Storefront messages for in-stock delivery, out of stock notices, and backorders.',
            ],
        ];

        $settingsSections = [];
        foreach ($sectionIds as $id) {
            $settingsSections[$id] = [
                'title' => $sectionMeta[$id]['title'] ?? Setting::groupLabel($id),
                'icon' => $sectionMeta[$id]['icon'] ?? 'icon-mdi-tune',
                'badge' => $sectionMeta[$id]['badge'] ?? 'secondary',
                'description' => $sectionMeta[$id]['description'] ?? 'Manage application configuration for this section.',
            ];
        }

        $orderStatuses = \App\Models\OrderStatus::query()
            ->orderBy('sort_order')
            ->select('id', 'code', 'label')
            ->get();

        $baseCurrency = \App\Models\Currency::getDefault();

        return view('backend.settings.index', [
            'settingsSections' => $settingsSections,
            'settingsBySection' => $settingsBySection,
            'formGroupNames' => Setting::formGroupNames(),
            'orderStatuses' => $orderStatuses,
            'baseCurrency' => $baseCurrency,
        ]);
    }

    public function store(SettingRequest $request): JsonResponse
    {
        $admin = auth()->guard('admin')->user();
        if (! ($admin instanceof Admin) || ! $admin->can('admin.settings.create')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        Setting::create(array_merge($request->validated(), [
            'is_default' => false,
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Setting created successfully.',
        ], 201);
    }

    public function update(SettingRequest $request, Setting $setting): JsonResponse
    {
        $admin = auth()->guard('admin')->user();
        if (! ($admin instanceof Admin) || ! $admin->can('admin.settings.edit')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $data = $request->validated();
        if ($setting->is_default) {
            unset($data['key'], $data['group_name']);
        }
        $setting->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Setting updated successfully.',
            'data' => $setting,
        ]);
    }

    public function destroy(Setting $setting): JsonResponse
    {
        $admin = auth()->guard('admin')->user();
        if (! ($admin instanceof Admin) || ! $admin->can('admin.settings.delete')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if ($setting->is_default) {
            return response()->json([
                'success' => false,
                'message' => 'Built-in settings cannot be deleted.',
            ], 422);
        }

        $setting->delete();

        return response()->json([
            'success' => true,
            'message' => 'Setting deleted successfully.',
        ]);
    }
}
