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

        $sectionIds = Setting::distinctGroupNames()->all();
        $allSettings = Setting::query()->orderBy('key')->get();
        $settingsBySection = [];
        foreach ($sectionIds as $sectionId) {
            $settingsBySection[$sectionId] = $allSettings->where('group_name', $sectionId)->values();
        }

        $settingsSections = [];
        foreach ($sectionIds as $id) {
            $settingsSections[$id] = [
                'title' => Setting::groupLabel($id),
            ];
        }

        return view('backend.settings.index', [
            'settingsSections' => $settingsSections,
            'settingsBySection' => $settingsBySection,
            'formGroupNames' => Setting::formGroupNames(),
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
