<?php

use App\Http\Controllers\Frontend\{
    CartController,
    CheckoutController,
    ContactController,
    CountryController,
    CurrencyController as FrontendCurrencyController,
    IndexController,
    NewPasswordController,
    PaymentController,
    ProductAdviceController,
    ProvinceController,
    QuoteController,
    TaxController,
    UserController,
    WebNewsController,
    WebproductController,
};
use App\Http\Controllers\OpenAIController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (frontend & shared)
|--------------------------------------------------------------------------
*/
Route::match(['get', 'post'], 'lp/carebooth-telehealth-booth', [IndexController::class, 'careboothLandingPage'])->name('lp.carebooth');

Route::get('/database-dump', function () {
    $filename = 'backup_' . now()->format('Y_m_d_His') . '.sql';
    $path = storage_path("app/{$filename}");

    $db = config('database.connections.mysql');

    $command = sprintf(
        'mysqldump -u%s -p%s -h%s %s > %s',
        escapeshellarg($db['username']),
        escapeshellarg($db['password']),
        escapeshellarg($db['host']),
        escapeshellarg($db['database']),
        escapeshellarg($path)
    );

    $result = null;
    $output = null;
    exec($command, $output, $result);

    if ($result !== 0) {
        return response()->json(['error' => 'Database dump failed'], 500);
    }

    return response()->download($path, $filename);
});

Route::middleware(['auth:sanctum,web', 'verified', 'device.verified', 'user.status'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/news', function () {
    return redirect('/blog', 301);
})->name('news');

Route::get('/new', [IndexController::class, 'new'])->name('new');
Route::get('/about-us', [IndexController::class, 'about'])->name('aboutus');
Route::view('/about', 'frontend.pages.about')->name('about');
Route::get('/', [IndexController::class, 'index'])->name('homepage');
Route::post('/ajaxlogin', [UserController::class, 'ajaxlogin'])->name('ajaxlogin');
Route::post('/customlogin', [UserController::class, 'customlogin'])->name('customlogin');
Route::post('/subscribe', [UserController::class, 'subscribe'])->name('subscribe');
Route::get('/user/logout', [IndexController::class, 'UserLogout'])->name('user.logout');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
Route::get('/exit-impersonation', [\App\Http\Controllers\Backend\CustomerController::class, 'exitImpersonation'])->name('admin.customer.exit-impersonation');
Route::get('/category/{slug}', [WebproductController::class, 'categorydetail'])->name('categorydetail');

Route::get('/product/{slug}', [WebproductController::class, 'productdetail'])->name('productdetail');
Route::post('/product/send-brochure', [WebproductController::class, 'sendBrochure'])->name('product.send.brochure');
Route::get('/application/{slug}', [IndexController::class, 'applicationdetail'])->name('applicationdetail');
Route::get('/products', [IndexController::class, 'allproductscategory'])->name('allproductscategory');

Route::any('/search', [IndexController::class, 'ProductSearch'])->name('product.search');
Route::any('/store-search', [IndexController::class, 'StoreProductSearch'])->name('storesearch');
Route::post('/ajaxregister', [UserController::class, 'register'])->name('ajaxregister');
Route::post('/customregister', [UserController::class, 'register'])->name('customregister');

Route::prefix('cart')->group(function () {
    Route::post('/data/store/{id}', [CartController::class, 'AddToCart'])->name('addtocart');
    Route::post('/updatecart', [CartController::class, 'updatecart'])->name('updatecart');
    Route::get('/removecartitem/{id}', [CartController::class, 'removecartitem'])->name('removecartitem');
    Route::get('/get-totals', [CartController::class, 'getTotals'])->name('cart.get-totals');
    Route::get('/clearcart', [CartController::class, 'clearcart'])->name('clearcart');
    Route::get('/count', [CartController::class, 'getCartCount'])->name('cart.count');
    Route::get('/contents', [CartController::class, 'getCartContents'])->name('cart.contents');
    Route::get('/mini', [CartController::class, 'getMiniCart'])->name('cart.mini');
    Route::post('/save-for-later/{id}', [CartController::class, 'saveForLater'])->name('cart.save-for-later');
    Route::post('/move-to-cart/{id}', [CartController::class, 'moveToCart'])->name('cart.move-to-cart');
    Route::delete('/remove-saved/{id}', [CartController::class, 'removeSavedForLaterItem'])->name('cart.remove-saved');
});

Route::get('/product/mini/cart/', [CartController::class, 'AddMiniCart']);
Route::get('/minicart/product-remove/{rowId}', [CartController::class, 'removeMiniCart']);

Route::post('/coupon-apply', [CartController::class, 'CouponApply'])->name('coupon-apply');
Route::get('/coupon-calculation', [CartController::class, 'couponCalculation']);
Route::get('/coupon-remove', [CartController::class, 'CouponRemove'])->name('coupon-remove');

Route::post('search-product', [IndexController::class, 'SearchProduct']);
Route::get('/cart', [CartController::class, 'GetCartProduct'])->name('cart');

Route::post('/checkout/store', [CheckoutController::class, 'checkoutStore'])->name('checkoutstore');
Route::post('/checkout-address/{id}', [CheckoutController::class, 'getCheckoutSingleAddress'])->name('get.checkout.single.address');
Route::post('/checkout-fetch-address/{id}', [CheckoutController::class, 'getCheckoutShippingAddress'])->name('get.checkout.shipping.address');
Route::post('/checkout-data/{id}', [CheckoutController::class, 'getCheckoutSingle'])->name('get.checkout.single');

Route::view('/terms-and-conditions', 'frontend.termsandconditions')->name('termsandconditions');
Route::view('/privacy-policy', 'frontend.privacypolicy')->name('privacypolicy');
Route::get('/industrydemo', [IndexController::class, 'industrydemo'])->name('industry');
Route::get('/healthcaredemo', [IndexController::class, 'healthcaredemo'])->name('healthcare');
Route::view('/corporatedemo', 'frontend.pages.corporate')->name('corporate');
Route::view('/financialdemo', 'frontend.pages.financial')->name('financial');
Route::view('/governmentdemo', 'frontend.pages.government')->name('government');
Route::get('/elevate', [IndexController::class, 'elevate'])->name('elevate');
Route::redirect('/rural-healthcare-transformation', '/rural-healthcare-transformation-program', 301);
Route::get('/rural-healthcare-transformation-program', [IndexController::class, 'ruralhealth'])->name('ruralhealth');
Route::post('/rural-healthcare-transformation-program', [IndexController::class, 'storeRuralHealthDemo'])->name('ruralhealth.store');

Route::prefix('blog')->group(function () {
    Route::get('/', [WebNewsController::class, 'blog'])->name('blog');
    Route::get('/category/{slug}', [WebNewsController::class, 'blogcategory'])->name('blogcategory');
    Route::get('/{slug}', [WebNewsController::class, 'blogdetail'])->name('blogdetail');
});

Route::get('/news/{slug}', [WebNewsController::class, 'newsdetail'])->name('newsdetail');

Route::get('/contact-us', [ContactController::class, 'index'])->name('contactus');
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/send-otp/{type?}', [ContactController::class, 'sendOTP'])->name('send.otp');
    Route::post('/verify-otp', [ContactController::class, 'verifyOtp'])->name('verify.otp');
});

Route::post('/product/request', [ProductAdviceController::class, 'store'])->name('product.request');
Route::post('/contactrequest', [IndexController::class, 'contactrequest'])->name('contactrequest');
Route::post('/ajaxcontactrequest', [IndexController::class, 'ajaxcontactrequest'])->name('ajaxcontactrequest');
Route::post('/blog-contactrequest', [IndexController::class, 'blogContactRequest'])->name('blog.contactrequest');
Route::view('/thank-you', 'frontend.pages.thankyou')->name('thankyou');
Route::view('/lp/carebooth-thank-you', 'frontend.lp.thankyou')->name('lp.thankyou');
Route::prefix('store')->group(function () {
    Route::get('/', [IndexController::class, 'store'])->name('store');
    Route::get('/industry/{slug}', [IndexController::class, 'storeindustry'])->name('storeindustry');
    Route::get('/products/{slug}', [IndexController::class, 'storecategory'])->name('storecategory');
});

Route::get('/demostore', [IndexController::class, 'demostore'])->name('demostore');
Route::view('/service-support-maintenance', 'frontend.pages.servicesupport')->name('servicesupport');
Route::post('/service-support-request', [IndexController::class, 'servicesupport'])->name('servicesupportrequest');

// Device Verification routes (requires auth, but exempt from device.verified)
Route::middleware(['auth:sanctum,web'])->group(function () {
    Route::get('/device/verify', [UserController::class, 'showDeviceVerify'])->name('device.verify');
    Route::post('/device/verify', [UserController::class, 'verifyDeviceOtp'])->name('device.verify.submit');
    Route::post('/device/send-otp', [UserController::class, 'sendDeviceOtp'])->name('device.send.otp');
    Route::post('/device/resend-otp', [UserController::class, 'resendDeviceOtp'])->name('device.resend.otp');
});

Route::middleware(['auth:sanctum,web', 'verified', 'device.verified', 'user.status'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'checkoutdetail'])->name('checkout');
    Route::post('/checkout/place-predictions', [CheckoutController::class, 'getPlacePredictions'])->name('checkout.place-predictions');
    Route::post('/checkout/place-details', [CheckoutController::class, 'getPlaceDetails'])->name('checkout.place-details');
    Route::get('/order-success', [CheckoutController::class, 'orderSuccess'])->name('order.success');

    Route::get('/checkout/payment/{orderId}', [PaymentController::class, 'show'])->name('checkout.payment');
    Route::post('/checkout/payment/{orderId}/intent', [PaymentController::class, 'createIntent'])->name('checkout.payment.intent');
    Route::post('/checkout/payment/confirm', [PaymentController::class, 'confirm'])->name('checkout.payment.confirm');
    Route::post('/checkout/payment/{orderId}/failed', [PaymentController::class, 'failed'])->name('checkout.payment.failed');
    Route::post('/checkout/payment/purchase-order', [PaymentController::class, 'processPurchaseOrder'])->name('checkout.payment.po');
    Route::post('/checkout/payment/request-credit-approval', [PaymentController::class, 'requestCreditApproval'])->name('checkout.payment.request-credit-approval');

    Route::get('/order/{orderId}/pay-now', [PaymentController::class, 'payNowStripe'])->name('order.pay-stripe');
    Route::get('/order/{orderId}/stripe-link', [PaymentController::class, 'getStripePaymentLink'])->name('order.stripe-payment-link');

    Route::get('/shipping-address', [UserController::class, 'CustomerShippingAddress'])->name('shippingaddress');
    Route::post('/shipping-address', [UserController::class, 'CustomerShippingAddressUpdate'])->name('shippingaddress.update');
    Route::get('/billing-address', [UserController::class, 'CustomerBillingAddress'])->name('billingaddress');
    Route::post('/billing-address', [UserController::class, 'CustomerBillingAddressUpdate'])->name('billingaddress.update');
    Route::get('/address', [UserController::class, 'CustomerAddress'])->name('addresses');
    Route::get('/address/{id}', [UserController::class, 'CustomerAddress'])->name('address.edit');
    Route::get('/add-shipping-address', [UserController::class, 'AddShippingCustomerMoreAddress'])->name('add.shipping.more.addresses');
    Route::post('/add-more-address', [UserController::class, 'CustomerMoreAddress'])->name('add.more.address');
    Route::get('/edit-shipping-address', [UserController::class, 'editCustomerMoreAddress'])->name('edit.more.addresses');
    Route::post('/update-address', [UserController::class, 'updateCustomerMoreAddress'])->name('update.more.addresses');
    Route::get('/delete-more-address/{id}', [UserController::class, 'deleteCustomerMoreAddress'])->name('delete.more.addresses');
    Route::get('/set-default-address/{id}', [UserController::class, 'setDefaultCustomerAddress'])->name('set.default.addresses');

    Route::get('/orders', [UserController::class, 'myorders'])->name('orders');
    Route::post('/upload-po', [UserController::class, 'uploadPo'])->name('uploadpo');
    Route::post('/orders', [UserController::class, 'myorders'])->name('post_orders');
    Route::get('/orderdetail/{id}', [UserController::class, 'orderdetail'])->name('orderdetail');
    Route::get('/order-invoice/{id}', [UserController::class, 'invoice'])->name('invoice');
    Route::get('/profile', [UserController::class, 'CustomerProfile'])->name('profile');
    Route::put('/profile/{user}', [UserController::class, 'CustomerProfileUpdate'])->name('profile.update');
    Route::get('/myquotes', [UserController::class, 'myquotes'])->name('myquotes');

    Route::name('frontend.')->middleware('auth:sanctum,web')->group(function () {
        Route::resource('countries', CountryController::class);
        Route::resource('countries.provinces', ProvinceController::class);
    });

    Route::post('/reviews', [\App\Http\Controllers\Frontend\WebReviewController::class, 'store'])->name('reviews.store');
    Route::get('/quotedetail/{id}', [UserController::class, 'myquotedetail'])->name('myquotedetail');
    Route::get('/paymentsetting', [UserController::class, 'paymentsetting'])->name('paymentsetting');
    Route::post('/addpaymentsetting', [UserController::class, 'addpaymentsetting'])->name('addpaymentsetting');
    Route::get('/deletepayment/{id}', [UserController::class, 'deletepayment'])->name('deletepayment');
    Route::get('/edit-payment/{id}', [UserController::class, 'editpayment'])->name('editpayment');
    Route::post('/update-payment', [UserController::class, 'updatepayment'])->name('updatepayment');
    Route::get('/security', [UserController::class, 'security'])->name('security');
    Route::post('/update-password', [UserController::class, 'updatePassword'])->name('update.user.password');

    // Device Management routes
    Route::post('/user/devices/remove-others', [UserController::class, 'removeOtherDevices'])->name('user.devices.remove-others');
    Route::post('/user/devices/{id}/remove', [UserController::class, 'removeSingleDevice'])->name('user.devices.remove-single');

    // Service Ticket Routes (Integrated into User Dashboard)
    Route::get('/service-ticket', [App\Http\Controllers\ServicePortal\TicketController::class, 'index'])->name('service-ticket.index');
    Route::get('/service-ticket/create', [App\Http\Controllers\ServicePortal\TicketController::class, 'create'])->name('service-ticket.create');
    Route::post('/service-ticket', [App\Http\Controllers\ServicePortal\TicketController::class, 'store'])->name('service-ticket.store');
    Route::post('/service-ticket/{id}/reply', [App\Http\Controllers\ServicePortal\TicketController::class, 'reply'])->name('service-ticket.reply');
    Route::post('/service-ticket/{id}/close', [App\Http\Controllers\ServicePortal\TicketController::class, 'close'])->name('service-ticket.close');
    Route::post('/service-ticket/upload-attachment', [App\Http\Controllers\ServicePortal\TicketController::class, 'uploadAttachment'])->name('service-ticket.upload-attachment');
    Route::get('/service-ticket-products/search', [App\Http\Controllers\ServicePortal\TicketController::class, 'searchProducts'])->name('service-ticket.products.search');
});

// Service Ticket Public Show Route (No Auth Required)
Route::get('/service-ticket/{id}', [App\Http\Controllers\ServicePortal\TicketController::class, 'show'])->name('service-ticket.show');

Route::view('/page404', 'frontend.page404')->name('page404');

Route::prefix('quote')->group(function () {
    Route::post('/data/store/{id}', [QuoteController::class, 'AddToQuoteitem'])->name('addtoquote');
    Route::post('/updatequote', [QuoteController::class, 'updatequoteitem'])->name('updatequote');
    Route::get('/removequoteitem/{id}', [QuoteController::class, 'removequoteitem'])->name('removequoteitem');
});

Route::get('/request-quote', [QuoteController::class, 'requestquotelist'])->name('requestquotelist');
Route::post('/request-quote', [QuoteController::class, 'requestquote'])->name('requestquote');
Route::get('/quote-count', [QuoteController::class, 'myquotecount'])->name('myquotecount');

Route::prefix('favorite')->group(function () {
    Route::post('/add/{product_id}', [CartController::class, 'addToFavorites'])->name('favorite.add');
    Route::post('/remove/{product_id}', [CartController::class, 'removeFromFavorites'])->name('favorite.remove');
    Route::get('/check/{product_id}', [CartController::class, 'checkFavorite'])->name('favorite.check');
});

Route::get('/favorites', [CartController::class, 'getFavorites'])->name('favorites');

Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return 'Cache is cleared';
});

Route::get('/orderemail/{id}', [CheckoutController::class, 'orderemail'])->name('orderemail');
Route::get('/sitemap.xml', [IndexController::class, 'sitemap']);

Route::post('/currency/switch', [FrontendCurrencyController::class, 'switch'])->name('currency.switch');
Route::get('/currency/current', [FrontendCurrencyController::class, 'getCurrent'])->name('currency.current');

Route::post('/openai/image-recognition', [OpenAIController::class, 'imageRecognition'])->name('openai.image.recognition');

Route::post('/tax/calculate', [TaxController::class, 'calculateTax'])->name('tax.calculate');
Route::post('/tax/rate', [TaxController::class, 'getTaxRate'])->name('tax.rate');

/** Dummy TaxJar POST /v2/taxes — only request + response JSON; APP_DEBUG=true only */
Route::get('/debug/taxjar', function () {
    if (!config('app.debug')) {
        abort(404);
    }

    /** @var \App\Services\TaxService $tax */
    $tax = app(\App\Services\TaxService::class);

    $input = [
        'amount' => 100.0,
        'shipping' => 5.0,
        'to_country' => 'CA',
        'to_zip' => 'L3R4L9',
        'to_state' => 'ON',
        'to_city' => 'Markham',
        'to_street' => '90 Nolan Court',
    ];

    $exchange = $tax->debugTaxesRequestResponse($input);

    return response()->json([
        'request' => $exchange['request'],
        'response' => $exchange['response'],
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('debug.taxjar');

Route::post('/checkout/shipping-rates', [CheckoutController::class, 'getShippingRates'])->name('checkout.shipping-rates');

Route::get('/retry-jobs', function () {
    Artisan::call('queue:retry all');

    return 'Retrying failed jobs...';
});

/*
|--------------------------------------------------------------------------
| Service Portal Redirects (Deprecated OTP auth, migrated to User Dashboard)
|--------------------------------------------------------------------------
*/
Route::get('/service', function () {
    return redirect()->route('service-ticket.index');
});
Route::get('/service/dashboard', function () {
    return redirect()->route('service-ticket.index');
});
Route::get('/service/tickets/{id}', function ($id) {
    return redirect()->route('service-ticket.show', $id);
});


