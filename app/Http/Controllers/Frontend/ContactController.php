<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OtpService;

class ContactController extends Controller
{
    private OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function index()
    {
        return view('frontend.pages.contactus');
    }

    public function sendOtp(Request $request, $type='email')
    {
        try {
            $response = $this->otpService->sendOTP($request, $type);
            $data = [];
            if (config('app.env') === 'local' || config('app.debug')) {
                $data['token'] = $response['token'] ?? null;
            }
            return $this->successResponse($response['message'] ?? 'OTP sent successfully!', $data);
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 400);
        }
    }

    public function verifyOtp(Request $request)
    {
        try {
            $response = $this->otpService->verifyOTP($request, 'email');
            if ($response) {
                return $this->successResponse('OTP verified successfully');
            }
            return $this->errorResponse('Invalid OTP', 400);
        } catch (\Exception $ex) {
            return $this->errorResponse($ex->getMessage(), 400);
        }
    }
}
