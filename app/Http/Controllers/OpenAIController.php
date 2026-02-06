<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class OpenAIController extends Controller
{
    /**
     * Recognize product from image using OpenAI Vision API
     */
    public function imageRecognition(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image file. Please upload a valid image (JPEG, PNG, JPG, GIF) under 10MB.'
            ], 422);
        }

        try {
            $image = $request->file('image');
            $imageData = base64_encode(file_get_contents($image->getPathname()));
            $mimeType = $image->getMimeType();

            $apiKey = config('services.openai.api_key');

            if (!$apiKey) {
                return response()->json([
                    'success' => false,
                    'product_name' => 'API Key Missing'
                ]);
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'Analyze this product image and respond ONLY with valid JSON in this exact format: {"product_name": "specific product name"}. Be specific about the product type.'
                            ],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => "data:{$mimeType};base64,{$imageData}"
                                ]
                            ]
                        ]
                    ]
                ],
                'max_tokens' => 200
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $content = $result['choices'][0]['message']['content'] ?? '';
                $productData = null;

                $decoded = json_decode($content, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($decoded['product_url'])) {
                    $productData = $decoded;
                } else {
                    preg_match('/\{[^}]*"product_name"[^}]*"product_url"[^}]*\}/', $content, $matches);
                    if (isset($matches[0])) {
                        $extractedJson = $matches[0];
                        $productData = json_decode($extractedJson, true);
                    }
                }

                if ($productData && isset($productData['product_url'])) {
                    return response()->json([
                        'success' => true,
                        'product_name' => $productData['product_name'] ?? 'Unknown Product'
                    ]);
                } else {
                    $productName = 'Unknown Product';
                    if (preg_match('/"product_name"\s*:\s*"([^"]+)"/', $content, $nameMatch)) {
                        $productName = $nameMatch[1];
                    } elseif (preg_match('/product name[:\s]+([^\n,]+)/i', $content, $nameMatch)) {
                        $productName = trim($nameMatch[1]);
                    }

                    return response()->json([
                        'success' => true,
                        'product_name' => $productName
                    ]);
                }
            } else {
                $errorBody = $response->body();

                return response()->json([
                    'success' => false,
                    'message' => 'OpenAI API Error: ' . substr($errorBody, 0, 200) . '...'
                ], 500);
            }
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the image. Please try again.'
            ], 500);
        }
    }
}
