<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ProductAdviceRequest;
use App\Models\ProductAdvice;
use App\Services\OtpService;
use App\Mail\ProductAdviceMail;
use App\Mail\ProductAdviceAcknowledgmentMail;
use App\Notifications\ProductAdviceNotification;
use App\Notifications\ProductAdviceAcknowledgmentNotification;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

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
            $data['image'] = $request->file('image')->store('product_advice', config('filesystems.default', 'public'));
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

        // Send email notification to admin
        try {
            $details = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_number' => $data['phone_number'],
                'company_name' => $data['company_name'] ?? null,
                'business_name' => $data['business_name'] ?? null,
                'message' => $data['message'],
                'status' => $data['status'] ?? 'pending',
                'image' => $data['image'] ?? null,
            ];

            // Send email to admin
            Notification::route('mail', config('mail.admin_email'))->notify(new ProductAdviceNotification($details));

            // Send acknowledgment email to user
            Notification::route('mail', $data['email'])->notify(new ProductAdviceAcknowledgmentNotification($details));
        } catch (Exception $ex) {
            Log::error('Product advice email failed: ' . $ex->getMessage());
            // Continue with response even if email fails
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for submitting your new product request. Our team is reviewing the details now, and we\'ll reach out to you shortly with an update.',
            'data' => $advice,
        ]);
    }
}
