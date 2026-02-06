<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\TaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class TaxController extends Controller
{
    protected $taxService;

    public function __construct(TaxService $taxService)
    {
        $this->taxService = $taxService;
    }

    /**
     * Calculate tax for checkout
     */
    public function calculateTax(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'to_country' => 'required_without:address_id|string',
            'to_zip' => 'required_without:address_id|string',
            'to_state' => 'nullable|string',
            'to_city' => 'nullable|string',
            'to_street' => 'nullable|string',
            'address_id' => 'nullable|integer|exists:addresses,id',
        ]);

        try {
            $data = $request->only([
                'amount', 'shipping', 'to_country', 'to_zip', 'to_state',
                'to_city', 'to_street', 'address_id'
            ]);

            // Add line items if provided
            if ($request->has('line_items')) {
                $data['line_items'] = $request->line_items;
            }

            // Create cache key based on tax parameters
            $cacheKey = 'tax_calculation_' . md5(json_encode($data) . session()->getId());

            // Check if tax calculation is already cached
            if (Cache::has($cacheKey)) {
                $cachedTaxData = Cache::get($cacheKey);
                return response()->json([
                    'tax_amount' => $cachedTaxData['tax_amount'],
                    'tax_rate' => $cachedTaxData['tax_rate'],
                    'order_total' => $cachedTaxData['order_total'],
                    'taxable_amount' => $cachedTaxData['taxable_amount'],
                    'breakdown' => $cachedTaxData['breakdown'],
                    'cached' => true
                ]);
            }

            $taxData = $this->taxService->calculateTax($data);

            if (!$taxData) {
                $taxResponse = [
                    'tax_amount' => 0,
                    'tax_rate' => 0,
                    'order_total' => $data['amount'] + ($data['shipping'] ?? 0),
                    'taxable_amount' => $data['amount'],
                    'breakdown' => [],
                    'message' => 'Tax calculation not available'
                ];
            } else {
                $taxResponse = [
                    'tax_amount' => $taxData['amount_to_collect'] ?? 0,
                    'tax_rate' => $taxData['rate'] ?? 0,
                    'order_total' => $taxData['order_total_amount'] ?? 0,
                    'taxable_amount' => $taxData['taxable_amount'] ?? 0,
                    'breakdown' => $taxData['breakdown'] ?? [],
                ];
            }

            // Cache the tax calculation result for 10 hours
            Cache::put($cacheKey, $taxResponse, 36000); // 10 hours = 36000 seconds

            return response()->json($taxResponse);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Tax calculation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tax rate only
     */
    public function getTaxRate(Request $request)
    {
        $request->validate([
            'to_country' => 'required_without:address_id|string',
            'to_zip' => 'required_without:address_id|string',
            'to_state' => 'nullable|string',
            'address_id' => 'nullable|integer|exists:addresses,id',
        ]);

        try {
            $data = $request->only([
                'to_country', 'to_zip', 'to_state', 'address_id'
            ]);

            $rate = $this->taxService->getTaxRate($data);


            return response()->json([
                'tax_rate' => $rate ?? 0,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'error' => 'Tax rate calculation failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
