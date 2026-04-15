<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CalculateTaxRequest;
use App\Http\Requests\Frontend\GetTaxRateRequest;
use App\Models\Country;
use App\Models\Province;
use App\Services\TaxService;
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
    public function calculateTax(CalculateTaxRequest $request)
    {
        try {
            $data = $request->only([
                'amount', 'shipping', 'to_country', 'to_zip', 'to_state',
                'to_city', 'to_street', 'address_id',
            ]);

            $toCountry = $data['to_country'] ?? '';
            if ($toCountry !== '' && ctype_digit((string) $toCountry)) {
                $country = Country::find((int) $toCountry);
                if ($country && !empty($country->iso_code)) {
                    $data['to_country'] = strtoupper((string) $country->iso_code);
                }
            }

            if (empty($data['to_state']) && $request->filled('province_id')) {
                $province = Province::find((int) $request->province_id);
                if ($province && !empty($province->iso_code)) {
                    $data['to_state'] = $this->provinceIsoToStateCode((string) $province->iso_code);
                }
            }

            // Must have either address_id OR (to_country + to_zip) after normalization
            if (empty($data['address_id']) && (empty($data['to_country']) || empty($data['to_zip']))) {
                Log::warning('TaxJar Controller: incomplete address – returning 0 tax.', [
                    'amount' => $data['amount'] ?? null,
                    'address_id' => $data['address_id'] ?? null,
                    'to_country' => $data['to_country'] ?? null,
                    'to_zip' => $data['to_zip'] ?? null,
                ]);

                return response()->json([
                    'tax_amount' => 0,
                    'tax_rate' => 0,
                    'message' => 'Incomplete address',
                    'source' => 'unavailable',
                ]);
            }

            Log::info('TaxJar Controller: calculateTax called.', ['data' => $data]);

            $taxData = $this->taxService->calculateTax($data);

            $amountIn = (float) ($data['amount'] ?? 0);
            $shippingIn = (float) ($data['shipping'] ?? 0);

            $taxableForResponse = $amountIn;
            if ($taxData && isset($taxData['taxable_amount'])) {
                $taxableForResponse = (float) $taxData['taxable_amount'];
            } elseif ($taxData) {
                $taxableForResponse = $amountIn + $shippingIn;
            }

            // Checkout UI: unavailable | fallback (PHP estimate) | taxjar (TaxJar API, incl. origin/destination)
            $source = 'unavailable';
            if ($taxData) {
                $source = (($taxData['tax_source'] ?? '') === 'fallback') ? 'fallback' : 'taxjar';
            }

            $taxResponse = [
                'tax_amount'       => $taxData ? (float) ($taxData['amount_to_collect'] ?? 0) : 0,
                'tax_rate'         => $taxData ? (float) ($taxData['rate'] ?? 0) : 0,
                'taxable_amount'   => $taxableForResponse,
                'source'           => $source,
                'taxjar_tax_source' => $taxData && isset($taxData['tax_source']) && ($taxData['tax_source'] !== 'fallback')
                    ? (string) $taxData['tax_source']
                    : null,
            ];

            Log::info('TaxJar Controller: tax response built.', ['response' => $taxResponse]);

            return response()->json($taxResponse);

        } catch (\Exception $e) {
            Log::warning('TaxJar Controller: calculateTax failed – ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'tax_amount' => 0,
                'tax_rate' => 0,
                'message' => 'Tax service unavailable',
                'source' => 'unavailable',
            ]);
        }
    }

    /**
     * Get tax rate only
     */
    public function getTaxRate(GetTaxRateRequest $request)
    {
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

    /**
     * Province iso_code values are stored like CA-ON; TaxJar expects ON.
     */
    private function provinceIsoToStateCode(string $iso): string
    {
        $pos = strpos($iso, '-');

        return $pos === false ? $iso : substr($iso, $pos + 1);
    }
}
