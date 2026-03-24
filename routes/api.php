<?php

use App\Http\Controllers\WebhookController;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/provinces', function (Request $request) {
        return Province::where('country_id', $request->country_id)->orderBy('title')->get();
    });
});

/*
 * Stripe Webhook – no CSRF (api middleware group excludes it), no auth.
 * Signature verification is handled inside WebhookController.
 */
Route::post('/webhook', [WebhookController::class, 'handleStripeWebhook'])
    ->name('stripe.webhook');
