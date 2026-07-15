<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ReviewRequest;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.reviews.index')->only(['index']);
        $this->middleware('permission:admin.reviews.create')->only(['store']);
        $this->middleware('permission:admin.reviews.edit')->only(['update']);
        $this->middleware('permission:admin.reviews.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Review::with(['product', 'user']);

            if ($request->filled('search.value')) {
                $search = trim($request->search['value']);

                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                        })
                    ->orWhereHas('product', function ($pq) use ($search) {
                            $pq->where('productname', 'like', "%{$search}%");
                        })
                    ->orWhere('comments', 'like', "%{$search}%");
                });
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

            $reviews = $query->orderBy('id', 'DESC')
                            ->skip($request->start ?? 0)
                            ->take($request->length ?? 10)
                            ->get();

            $data = $reviews->map(function ($review) {
                return [
                    'product' => isset($review->product) ? $review->product->productname : '',
                    'user' => isset($review->user) ? $review->user->email : '',
                    'star_rating' => $review->star_rating,
                    'comments' => $review->comments,
                    'status' => $review->status,
                    'created_at' => formatDate($review->created_at),
                    'actions' => '<div class="d-flex gap-2">' .
                        (auth()->user()->can('admin.reviews.update') ?
                        '<a href="javascript:void(0)"
                        class="btn btn-primary btn-sm editreview"
                        data-id="' . $review->id . '"
                        data-rating="' . e($review->star_rating) . '"
                        data-comments="' . e($review->comments) . '"
                        data-status="' . e($review->status) . '"
                        data-product="' . e(optional($review->product)->productname) . '"
                        data-user="' . e(optional($review->user)->email) . '"
                        data-created="' . $review->created_at->format('d M Y') . '">
                        <i class="icon-mdi-pencil"></i>
                        </a>' : '') .

                        (auth()->user()->can('admin.reviews.delete') ?
                            '<button type="button"
                                    class="btn btn-danger btn-sm deletereview"
                                    data-id="' . $review->id . '">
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

        return view('admin.reviews.index');
    }

    public function store(ReviewRequest $request)
    {
        $data = $request->only(['comments', 'star_rating', 'status']);

        $review = Review::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Product request created successfully',
            'data' => $review,
        ]);
    }

    public function show(Review $review)
    {
        $review->image = $review->image ? asset('storage/' . $review->image) : null;

        return response()->json([
            'success' => true,
            'data' => $review,
        ]);
    }


    public function update(ReviewRequest $request, Review $review)
    {
        $data = $request->only(['comments', 'status']);

        if ($request->hasFile('image')) {
            if ($review->image) {
                Storage::disk()->delete($review->image);
            }
            $data['image'] = $request->file('image')->store('review', config('filesystems.default', 'public'));
        }

        $review->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product request updated successfully',
            'data' => $review,
        ]);
    }


    public function destroy(Review $review)
    {
        if ($review->image) {
            Storage::disk()->delete($review->image);
        }
        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product request deleted successfully',
        ]);
    }
}
