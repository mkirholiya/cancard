<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SettingRequest;
use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $admin = auth()->guard('admin')->user();
        if (! ($admin instanceof Admin) || ! $admin->can('admin.settings.index')) {
            abort(403);
        }

        if ($request->ajax()) {
            $rows = Setting::query()->orderBy('key')->get();
            $data = [];

            foreach ($rows as $setting) {
                $actions = '<div class="d-flex gap-2">';
                if ($admin->can('admin.settings.edit')) {
                    $editPayload = json_encode([
                        'id' => $setting->id,
                        'key' => $setting->key,
                        'value' => $setting->value,
                        'is_default' => (bool) $setting->is_default,
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
                    $actions .= '<button type="button" class="btn btn-sm btn-success setting-edit-btn me-1" data-bs-toggle="modal" data-bs-target="#settingModal" data-edit="' . htmlspecialchars($editPayload, ENT_QUOTES, 'UTF-8') . '"><i class="mdi mdi-pencil"></i></button>';
                }
                if ($admin->can('admin.settings.delete')) {
                    if ($setting->is_default) {
                        $actions .= '<button type="button" class="btn btn-sm btn-danger" disabled title="Built-in settings cannot be deleted"><i class="mdi mdi-delete"></i></button>';
                    } else {
                        $actions .= '<button type="button" class="btn btn-sm btn-danger setting-delete-btn" data-id="' . (int) $setting->id . '"><i class="mdi mdi-delete"></i></button>';
                    }
                }
                $actions .= '</div>';

                $val = $setting->value;
                $data[] = [
                    'id' => $setting->id,
                    'key' => e($setting->key),
                    'value' => $val === null || $val === '' ? '<span class="text-muted">—</span>' : e(Str::limit($val, 120)),
                    'is_default' => $setting->is_default
                        ? '<span class="badge badge-soft-success">Yes</span>'
                        : '<span class="badge badge-soft-secondary">No</span>',
                    'updated_at' => e(optional($setting->updated_at)->format('Y-m-d H:i') ?? ''),
                    'actions' => $actions,
                ];
            }

            return response()->json(['data' => $data]);
        }

        return view('backend.settings.index');
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.settings.index');
    }

    public function show(Setting $setting): RedirectResponse
    {
        return redirect()->route('admin.settings.index');
    }

    public function edit(Setting $setting): RedirectResponse
    {
        return redirect()->route('admin.settings.index');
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
            unset($data['key']);
        }
        $setting->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Setting updated successfully.',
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
