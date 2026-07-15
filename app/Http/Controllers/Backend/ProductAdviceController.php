<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ProductAdviceRequest;
use App\Models\ProductAdvice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductAdviceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.productadvice.index')->only(['index']);
        $this->middleware('permission:admin.productadvice.show')->only(['show']);
        $this->middleware('permission:admin.productadvice.create')->only(['store']);
        $this->middleware('permission:admin.productadvice.edit')->only(['update']);
        $this->middleware('permission:admin.productadvice.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ProductAdvice::query();

            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where('name', 'like', "%$search%")
                    ->orWhere('phone_number', 'like', "%$search%")
                    ->orWhere('company_name', 'like', "%$search%")
                    ->orWhere('business_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('message', 'like', "%$search%");
            }

            if ($request->has('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }


            if ($request->has('start_date') && !empty($request->start_date)) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->has('end_date') && !empty($request->end_date)) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            $totalRecords = $query->count();

            $advices = $query->orderBy('id', 'DESC')
                            ->skip($request->start ?? 0)
                            ->take($request->length ?? 10)
                            ->get();

            $data = $advices->map(function ($advice) {
                return [
                    'id' => $advice->id,
                    'name' => $advice->name,
                    'phone_number' => $advice->phone_number,
                    'company_name' => $advice->company_name,
                    'business_name' => $advice->business_name,
                    'email' => $advice->email,
                    'message' => $advice->message,
                    'image' => $advice->image ? asset('storage/' . $advice->image) : asset('assets/images/default.jpg'),
                    'product_url' => $advice->product_url,
                    'status' => $advice->status,
                    'created_at' => formatDate($advice->created_at),
                    'actions' =>
                        '<div class="d-flex gap-2">' .
                        (auth()->user()->can('admin.productadvice.update') ?
                            '<a href="#"
                            class="btn btn-primary btn-sm editproductadvice"
                            data-id="' . $advice->id . '"
                            data-name="' . e($advice->name) . '"
                            data-phone_number="' . e($advice->phone_number) . '"
                            data-company_name="' . e($advice->company_name) . '"
                            data-business_name="' . e($advice->business_name) . '"
                            data-email="' . e($advice->email) . '"
                            data-message="' . e($advice->message) . '"
                            data-image="' . e($advice->image ? asset('storage/' . $advice->image) : null) . '"
                            data-status="' . e($advice->status) . '">
                            <i class="icon-mdi-pencil"></i>
                            </a>' : '') .

                        (auth()->user()->can('admin.productadvice.delete') ?
                            '<button type="button"
                                    class="btn btn-danger btn-sm deleteproductadvice"
                                    data-id="' . $advice->id . '">
                                <i class="icon-mdi-delete"></i>
                            </button>' : '') .
                        '</div>',
                ];
            });

            return response()->json([
                'success' => true,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data,
            ]);
        }

        return view('admin.product_advice.index');
    }

    public function store(ProductAdviceRequest $request)
    {
        $data = $request->only(['name', 'phone_number','company_name','business_name', 'message', 'email', 'product_url', 'status']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product_advice', config('filesystems.default', 'public'));
        }

        $advice = ProductAdvice::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Product request created successfully',
            'data' => $advice,
        ]);
    }

    public function show(ProductAdvice $productadvice)
    {
        $productadvice->image = $productadvice->image ? asset('storage/' . $productadvice->image) : null;

        return response()->json([
            'success' => true,
            'data' => $productadvice,
        ]);
    }

    public function update(ProductAdviceRequest $request, ProductAdvice $productadvice)
    {
        $data = $request->only(['name', 'phone_number','company_name','business_name', 'message', 'email', 'product_url', 'status']);

        if ($request->hasFile('image')) {
            if ($productadvice->image) {
                Storage::disk()->delete($productadvice->image);
            }
            $data['image'] = $request->file('image')->store('product_advice', config('filesystems.default', 'public'));
        }

        $productadvice->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product request updated successfully',
            'data' => $productadvice,
        ]);
    }

    public function destroy(ProductAdvice $productadvice)
    {
        if ($productadvice->image) {
            Storage::disk()->delete($productadvice->image);
        }
        $productadvice->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product request deleted successfully',
        ]);
    }
}
