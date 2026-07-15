<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\OrderStatusRequest;
use App\Models\Admin;
use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderStatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.order-statuses.index')->only(['index']);
        $this->middleware('permission:admin.order-statuses.create')->only(['store']);
        $this->middleware('permission:admin.order-statuses.edit')->only(['update', 'reorder']);
        $this->middleware('permission:admin.order-statuses.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource (HTML or DataTables JSON).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $rows = OrderStatus::query()
                ->orderBy('sort_order')
                ->orderBy('label')
                ->get();

            $data = [];

            $admin = auth()->guard('admin')->user();

            foreach ($rows as $status) {
                $actions = '<div class="d-flex gap-2">';

                if ($admin instanceof Admin && $admin->can('admin.order-statuses.edit')) {
                    $editPayload = json_encode([
                        'id' => $status->id,
                        'label' => $status->label,
                        'badge_color' => $status->badge_color ?: 'secondary',
                        'icon' => $status->icon ?: null,
                        'sort_order' => (int) $status->sort_order,
                        'is_active' => $status->is_active ? 1 : 0,
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);

                    $actions .= '<button type="button" class="btn btn-sm btn-success order-status-edit-btn me-1" data-bs-toggle="modal" data-bs-target="#orderStatusModal" data-edit="' . htmlspecialchars($editPayload, ENT_QUOTES, 'UTF-8') . '"><i class="icon-mdi-pencil"></i></button>';
                }

                if ($admin instanceof Admin && $admin->can('admin.order-statuses.delete')) {
                    $actions .= '<button type="button" class="btn btn-sm btn-danger order-status-delete-btn" data-id="' . (int) $status->id . '"><i class="icon-mdi-delete"></i></button>';
                }

                $actions .= '</div>';

                $color = $status->badge_color ?: 'secondary';
                $iconClass = $status->icon;
                $iconCell = $iconClass
                    ? '<i class="bx ' . e($iconClass) . ' font-size-18 text-primary"></i> <span class="text-muted small">' . e($iconClass) . '</span>'
                    : '<span class="text-muted">—</span>';
                $data[] = [
                    'id' => $status->id,
                    'label' => e($status->label),
                    'icon' => $iconCell,
                    'badge_color' => '<span class="badge bg-' . e($color) . '">' . e($color) . '</span>',
                    'is_active' => $status->is_active
                        ? '<span class="badge badge-soft-success">Active</span>'
                        : '<span class="badge badge-soft-danger">Inactive</span>',
                    'actions' => $actions,
                ];
            }

            return response()->json(['data' => $data]);
        }

        return view('backend.order_statuses.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function reorder(Request $request): JsonResponse
    {
        $admin = auth()->guard('admin')->user();
        if (! ($admin instanceof Admin) || ! $admin->can('admin.order-statuses.edit')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:order_statuses,id',
        ]);

        $sort = 10;
        foreach ($validated['order'] as $id) {
            OrderStatus::whereKey($id)->update(['sort_order' => $sort]);
            $sort += 10;
        }

        return response()->json([
            'success' => true,
            'message' => 'Display order updated.',
        ]);
    }

    public function store(OrderStatusRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['code'] = $this->makeUniqueCodeFromLabel($data['label']);

        $sortOrder = $data['sort_order'] ?? null;
        if ($sortOrder === null || (int) $sortOrder === 0) {
            $data['sort_order'] = (int) (OrderStatus::query()->max('sort_order') ?? 0) + 10;
        } else {
            $data['sort_order'] = (int) $sortOrder;
        }

        if (! isset($data['icon']) || $data['icon'] === '') {
            $data['icon'] = null;
        }

        OrderStatus::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Order status created successfully.',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrderStatusRequest $request, OrderStatus $orderStatus): JsonResponse
    {
        $data = $request->validated();
        if (array_key_exists('sort_order', $data) && $data['sort_order'] === null) {
            unset($data['sort_order']);
        }
        if (array_key_exists('icon', $data) && ($data['icon'] === '' || $data['icon'] === null)) {
            $data['icon'] = null;
        }
        $orderStatus->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrderStatus $orderStatus): JsonResponse
    {
        if (Order::where('status', $orderStatus->code)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this status while orders are using it.',
            ]);
        }

        $orderStatus->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order status deleted successfully.',
        ]);
    }

    /**
     * Derive a unique storage code from the display label (lowercase, underscores).
     */
    private function makeUniqueCodeFromLabel(string $label): string
    {
        $base = Str::slug($label, '_');
        if ($base === '') {
            $base = 'status';
        }

        $code = $base;
        $n = 2;
        while (OrderStatus::where('code', $code)->exists()) {
            $code = $base.'_'.$n;
            $n++;
        }

        return $code;
    }
}
