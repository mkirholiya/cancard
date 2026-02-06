<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ProductAdviceRequest;
use App\Models\ProductAdvice;
use App\Services\OtpService;
use Exception;
use Illuminate\Support\Facades\Storage;

class ProductAdviceController extends Controller
{

    protected $otpService;
    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function store(ProductAdviceRequest $request)
    {
        $data = $request->only(['name', 'phone_number', 'company_name', 'business_name', 'message', 'email', 'status']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product_advice', 'public');
        }

        if (!auth('web')->check()) {
            try {
                $this->otpService->verify($request->email, $request->otp, 'email');
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 400);
            }
        } else {
            $data['email'] = auth('web')->user()->email;
        }

        $advice = ProductAdvice::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for submitting your new product request. Our team is reviewing the details now, and we\'ll reach out to you shortly with an update.',
            'data' => $advice,
        ]);
    }
}
