<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // successresponse
    public function successResponse ($message, $data = [], $status = 200)
    {
        $response = ['success' => true, 'message' => $message];
        if (!empty($data)) {
            $response['data'] = $data;
        }
        return response()->json($response, $status);

    }

    // errorresponse
    public function errorResponse ($message, $data = [], $status = 422)
    {
        $response = ['success' => false, 'message' => $message];
        if (!empty($data)) {
            $response['data'] = $data;
        }
        return response()->json($response, $status);
    }
}
