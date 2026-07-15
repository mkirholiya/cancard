<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\TestimonialRequest;
use App\Models\HomepageReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.testimonials.index')->only(['index']);
        $this->middleware('permission:admin.testimonials.show')->only(['show']);
        $this->middleware('permission:admin.testimonials.create')->only(['store']);
        $this->middleware('permission:admin.testimonials.edit')->only(['update']);
        $this->middleware('permission:admin.testimonials.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = HomepageReview::query();

            if ($request->filled('search.value')) {
                $search = trim($request->search['value']);
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('review_text', 'like', "%{$search}%");
                });
            }

            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->filled('rating_filter') && $request->rating_filter !== 'all') {
                $query->where('rating', $request->rating_filter);
            }

            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            $totalRecords = $query->count();

            $testimonials = $query->orderBy('order', 'asc')
                                  ->orderBy('id', 'desc')
                                  ->skip($request->start ?? 0)
                                  ->take($request->length ?? 10)
                                  ->get();

            $data = $testimonials->map(function ($t) {
                $stars = '';
                for ($i = 1; $i <= 5; $i++) {
                    $stars .= $i <= $t->rating
                        ? '<i class="icon-mdi-star text-warning"></i>'
                        : '<i class="icon-mdi-star-outline text-muted"></i>';
                }

                $image = $t->customer_image
                    ? '<img src="' . asset('storage/' . $t->customer_image) . '" width="40" height="40" class="rounded-circle" alt="avatar">'
                    : '<div class="avatar-circle"><span>' . strtoupper(substr($t->customer_name, 0, 1)) . '</span></div>';

                $statusClass  = $t->status ? 'badge-soft-success' : 'badge-soft-danger';
                $statusLabel  = $t->status ? 'Active' : 'Inactive';

                $actions = '<div class="d-flex gap-2">';

                if (auth()->user()->can('admin.testimonials.edit')) {
                    $actions .= '<a href="javascript:void(0)"
                        class="btn btn-primary btn-sm edit-testimonial"
                        data-id="'           . $t->id . '"
                        data-name="'         . e($t->customer_name) . '"
                        data-rating="'       . $t->rating . '"
                        data-review="'       . e($t->review_text) . '"
                        data-status="'       . $t->status . '"
                        data-order="'        . $t->order . '"
                        data-image="'        . ($t->customer_image ? asset('storage/' . $t->customer_image) : '') . '">
                        <i class="icon-mdi-pencil"></i>
                    </a>';
                }

                if (auth()->user()->can('admin.testimonials.delete')) {
                    $actions .= '<button type="button"
                        class="btn btn-danger btn-sm delete-testimonial"
                        data-id="' . $t->id . '">
                        <i class="icon-mdi-delete"></i>
                    </button>';
                }

                $actions .= '</div>';

                return [
                    'avatar'        => $image,
                    'customer_name' => e($t->customer_name),
                    'rating'        => $stars,
                    'review_text'   => '<div class="text-truncate" style="max-width:250px;" title="' . e(strip_tags($t->review_text)) . '">' . e(strip_tags($t->review_text)) . '</div>',
                    'order'         => $t->order,
                    'status'        => '<span class="badge ' . $statusClass . '">' . $statusLabel . '</span>',
                    'created_at'    => formatDate($t->created_at),
                    'actions'       => $actions,
                ];
            });

            return response()->json([
                'success'         => true,
                'recordsTotal'    => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data'            => $data,
            ]);
        }

        return view('admin.testimonials.index');
    }

    public function store(TestimonialRequest $request)
    {
        $data = $request->only(['customer_name', 'rating', 'review_text', 'status', 'order']);
        $data['status'] = (bool) $data['status'];
        $data['order']  = $data['order'] ?? 0;

        if ($request->hasFile('customer_image')) {
            $data['customer_image'] = $request->file('customer_image')->store('testimonials', config('filesystems.default', 'public'));
        }

        HomepageReview::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial created successfully.',
        ]);
    }

    public function show(HomepageReview $testimonial)
    {
        return response()->json([
            'success' => true,
            'data'    => $testimonial,
        ]);
    }

    public function update(TestimonialRequest $request, HomepageReview $testimonial)
    {
        $data = $request->only(['customer_name', 'rating', 'review_text', 'status', 'order']);
        $data['status'] = (bool) $data['status'];
        $data['order']  = $data['order'] ?? 0;

        if ($request->hasFile('customer_image')) {
            if ($testimonial->customer_image) {
                Storage::disk()->delete($testimonial->customer_image);
            }
            $data['customer_image'] = $request->file('customer_image')->store('testimonials', config('filesystems.default', 'public'));
        }

        $testimonial->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Testimonial updated successfully.',
        ]);
    }

    public function destroy(HomepageReview $testimonial)
    {
        if ($testimonial->customer_image) {
            Storage::disk()->delete($testimonial->customer_image);
        }

        $testimonial->delete();

        return response()->json([
            'success' => true,
            'message' => 'Testimonial deleted successfully.',
        ]);
    }
}
