<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class CurrencyController extends Controller
{
    /**
     * Switch currency via AJAX
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function switch(Request $request)
    {
        $request->validate([
            'currency_code' => 'required|string|exists:currencies,code'
        ]);

        $currency = Currency::where('code', $request->currency_code)
            ->where('status', 'active')
            ->first();

        if (!$currency) {
            return response()->json([
                'success' => false,
                'message' => 'Currency not found or inactive'
            ], 404);
        }

        if (auth()->check()) {
            $user = auth()->user();
            $user->currency = $currency->code;
            $user->save();

            // Debug: Log saved currency
            \Log::info('Currency saved for user ' . $user->id . ': ' . $currency->code);
        } else {
            // Store in cache for guests
            $cacheKey = 'currency_preference_' . request()->ip();
            Cache::put($cacheKey, $currency->code, 60 * 24 * 30); // 30 days

            \Log::info('Currency saved in cache for guest IP ' . request()->ip() . ': ' . $currency->code);
        }

        // Also store in session as backup
        Session::put('user_currency', $currency->code);

        return response()->json([
            'success' => true,
            'message' => 'Currency switched successfully',
            'currency' => [
                'code' => $currency->code,
                'symbol' => $currency->currency_symbol,
                'exchange_rate' => $currency->exchange_rate,
                'decimal_numbers' => $currency->decimal_numbers
            ]
        ]);
    }

    /**
     * Get current currency information
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCurrent()
    {
        $currency = $this->getCurrentCurrency();

        return response()->json([
            'currency' => [
                'code' => $currency->code,
                'symbol' => $currency->currency_symbol,
                'exchange_rate' => $currency->exchange_rate,
                'decimal_numbers' => $currency->decimal_numbers
            ]
        ]);
    }

    /**
     * Get current currency for user
     *
     * @return Currency
     */
    public static function getCurrentCurrency()
    {
        // Try to get from authenticated user preference
        if (auth()->check()) {
            $userCurrency = auth()->user()->currency;

            if ($userCurrency) {
                $currency = Currency::where('code', $userCurrency)
                    ->where('status', 'active')
                    ->first();
                if ($currency) {
                    return $currency;
                }
            }
        } else {
            // For guests, try cache first
            $cacheKey = 'currency_preference_' . request()->ip();
            if ($cachedCurrency = Cache::get($cacheKey)) {
                $currency = Currency::where('code', $cachedCurrency)
                    ->where('status', 'active')
                    ->first();
                if ($currency) {
                    return $currency;
                }
            }
        }

        // Try to get from session (fallback)
        if (Session::has('user_currency')) {
            $sessionCurrency = Session::get('user_currency');

            $currency = Currency::where('code', $sessionCurrency)
                ->where('status', 'active')
                ->first();
            if ($currency) {
                return $currency;
            }
        }

        // Return default currency (USD) for non-logged-in users
        $defaultCurrency = Currency::getDefault();
        if ($defaultCurrency) {
            return $defaultCurrency;
        }

        // Fallback: explicitly return USD if no default is set
        $fallbackCurrency = Currency::where('code', 'USD')->where('status', 'active')->first();
        return $fallbackCurrency;
    }
}
