<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\TaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaxController extends Controller
{
    protected $taxService;

    public function __construct(TaxService $taxService)
    {
        $this->taxService = $taxService;
    }

    /**
     * Calculate tax for checkout.
     * Always returns 200 with a tax_amount (0 when unsupported / API unavailable).
     */
    public function calculateTax(Request $request)
    {
        // Lenient validation – missing fields just produce 0 tax, not a 422
        $request->validate([
            'amount'     => 'required|numeric|min:0',
            'shipping'   => 'nullable|numeric|min:0',
            'to_country' => 'nullable|string|max:3',
            'to_zip'     => 'nullable|string|max:20',
            'to_state'   => 'nullable|string|max:10',
            'to_city'    => 'nullable|string|max:100',
            'to_street'  => 'nullable|string|max:255',
            'address_id' => 'nullable|integer|exists:addresses,id',
        ]);

        // Must have either address_id OR (to_country + to_zip)
        if (!$request->address_id && (!$request->to_country || !$request->to_zip)) {
            Log::warning('TaxJar Controller: incomplete address – returning 0 tax.', $request->only([
                'amount', 'address_id', 'to_country', 'to_zip',
            ]));
            return response()->json(['tax_amount' => 0, 'tax_rate' => 0, 'message' => 'Incomplete address']);
        }

        try {
            $data = $request->only([
                'amount', 'shipping', 'to_country', 'to_zip', 'to_state',
                'to_city', 'to_street', 'address_id',
            ]);

            Log::info('TaxJar Controller: calculateTax called.', ['data' => $data]);

            $taxData = $this->taxService->calculateTax($data);

            $taxResponse = [
                'tax_amount'    => $taxData ? (float) ($taxData['amount_to_collect'] ?? 0) : 0,
                'tax_rate'      => $taxData ? (float) ($taxData['rate'] ?? 0) : 0,
                'taxable_amount'=> (float) $data['amount'],
                'source'        => $taxData ? ($taxData['tax_source'] ?? 'api') : 'unavailable',
            ];

            Log::info('TaxJar Controller: tax response built.', ['response' => $taxResponse]);

            return response()->json($taxResponse);

        } catch (\Exception $e) {
            Log::warning('TaxJar Controller: calculateTax failed – ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['tax_amount' => 0, 'tax_rate' => 0, 'message' => 'Tax service unavailable']);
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
