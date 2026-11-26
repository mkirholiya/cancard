<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:admin.coupons.index', ['only' => ['index']]);
        $this->middleware('permission:admin.coupons.create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin.coupons.edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin.coupons.delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Coupon::select([
                'id',
                'coupon_name',
                'discount_type',
                'coupon_discount',
                'maximum_discount_amount',
                'minimum_spend',
                'usage_limit',
                'coupon_count',
                'used_count',
                'start_date',
                'coupon_validity',
                'allow_free_shipping',
                'status',
                'products',
                'categories',
                'users',
            ]);

            // Global search
            $search = $request->input('search.value');
            if (!empty($search)) {
                $query->where('coupon_name', 'like', '%' . $search . '%');
            }

            // Filters
            if ($request->filled('discount_type')) {
                $query->where('discount_type', $request->discount_type);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('minimum_spend')) {
                $query->where('minimum_spend', $request->minimum_spend);
            }

            if ($request->filled('usage_limit')) {
                $query->where('usage_limit', $request->usage_limit);
            }

            if ($request->filled('coupon_count')) {
                $query->where('coupon_count', $request->coupon_count);
            }

            if ($request->filled('coupon_name')) {
                $query->where('coupon_name', $request->coupon_name);
            }

            $recordsTotal = Coupon::count();
            $recordsFiltered = $query->count();

            // Ordering
            $columns = [
                0 => 'coupon_name',
                1 => 'discount_type',
                2 => 'coupon_discount',
                3 => 'status',
            ];

            $orderColumnIndex = $request->input('order.0.column');
            $orderColumn = isset($columns[$orderColumnIndex])
                ? $columns[$orderColumnIndex]
                : 'id';

            $orderDir = $request->input('order.0.dir', 'desc');

            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 10);

            $data = $query
                ->orderBy($orderColumn, $orderDir)
                ->offset($start)
                ->limit($length)
                ->get()
                ->map(function ($item) {
                    $item->start_date_formatted = $item->start_date_formatted;
                    $item->coupon_validity_formatted = $item->coupon_validity_formatted;
                    $item->actions = '
                        <div class="d-flex gap-2 justify-content-center">
                            <button
                                data-id="' . $item->id . '"
                                data-coupon_name="' . e($item->coupon_name) . '"
                                data-discount_type="' . e($item->discount_type) . '"
                                data-coupon_discount="' . e($item->coupon_discount) . '"
                                data-maximum_discount_amount="' . e($item->maximum_discount_amount) . '"
                                data-minimum_spend="' . e($item->minimum_spend) . '"
                                data-usage_limit="' . e($item->usage_limit) . '"
                                data-coupon_count="' . e($item->coupon_count) . '"
                                data-used_count="' . e($item->used_count) . '"
                                data-start_date="' . e($item->start_date ? $item->start_date->format('Y-m-d') : null) . '"
                                data-coupon_validity="' . e($item->coupon_validity ? $item->coupon_validity->format('Y-m-d') : null) . '"
                                data-allow_free_shipping="' . e($item->allow_free_shipping) . '"
                                data-status="' . e($item->status) . '"
                                data-products="' . e(json_encode($item->products ?: []), false) . '"
                                data-categories="' . e(json_encode($item->categories ?: []), false) . '"
                                data-users="' . e(json_encode($item->users ?: []), false) . '"
                                class="btn btn-sm btn-primary btn-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#promoCodeModal">
                                <i class="icon-mdi-pencil"></i>
                            </button>
                            <button
                                data-id="' . $item->id . '"
                                class="btn btn-sm btn-danger btn-delete">
                                <i class="icon-mdi-delete"></i>
                            </button>
                        </div>
                    ';

                    return $item;
                });

            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        }

        return view('backend.coupons.index');
    }

    public function store(CouponRequest $request)
    {
        Coupon::create([
            'coupon_name' => $request->coupon_name,
            'discount_type' => $request->discount_type,
            'coupon_discount' => $request->coupon_discount,
            'maximum_discount_amount' => $request->maximum_discount_amount,
            'allow_free_shipping' => $request->boolean('allow_free_shipping'),
            'start_date' => $request->start_date ?: null,
            'coupon_validity' => $request->coupon_validity ?: null,
            'status' => $request->boolean('status'),
            'products' => $request->products ?: [],
            'categories' => $request->categories ?: [],
            'users' => $request->users ?: [],
            'minimum_spend' => $request->minimum_spend,
            'usage_limit' => $request->usage_limit,
            'coupon_count' => $request->has('coupon_count') ? $request->coupon_count : null,
            'used_count' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promo code created successfully.',
        ]);
    }

    public function update(CouponRequest $request, Coupon $coupon)
    {
        $coupon->update([
            'coupon_name' => $request->coupon_name,
            'discount_type' => $request->discount_type,
            'coupon_discount' => $request->coupon_discount,
            'maximum_discount_amount' => $request->maximum_discount_amount,
            'allow_free_shipping' => $request->boolean('allow_free_shipping'),
            'start_date' => $request->start_date ?: null,
            'coupon_validity' => $request->coupon_validity ?: null,
            'status' => $request->boolean('status'),
            'products' => $request->products ?: [],
            'categories' => $request->categories ?: [],
            'users' => $request->users ?: [],
            'minimum_spend' => $request->minimum_spend,
            'usage_limit' => $request->usage_limit,
            'coupon_count' => $request->has('coupon_count') ? $request->coupon_count : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promo code updated successfully.',
        ]);
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Promo code deleted successfully.',
        ]);
    }
}
