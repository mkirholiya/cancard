<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ReviewRequest;
use Illuminate\Http\Request;

class WebReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(ReviewRequest $request)
    {
        // Check if the order belongs to the authenticated user
        $order = \App\Models\Order::where('id', $request->order_id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['shipped', 'delivered'])
            ->firstOrFail();

        // Check if the product is in the order
        $orderItem = \App\Models\OrderItem::where('order_id', $order->id)
            ->where('productid', $request->product_id)
            ->firstOrFail();

        // Check if review already exists for this product and order
        $existingReview = \App\Models\Review::where('product_id', $request->product_id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this product from this order.'
            ], 422);
        }

        $review = new \App\Models\Review();
        $review->product_id = $request->product_id;
        $review->user_id = auth()->id();
        $review->star_rating = $request->star_rating;
        $review->comments = $request->comments;
        $review->status = 'inactive';
        $review->save();

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your review.'
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
