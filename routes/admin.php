<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\{
    AdminController as BackendAdminController,
    AdminNotificationController,
    AdminProfileController,
    ApplicationController,
    BlogCategoryController,
    BrochureRequestController,
    CategoryController,
    CouponController,
    CurrencyController,
    CustomerController,
    CustomertypeController,
    DashboardController,
    EmailTemplateController,
    HomepageSliderController,
    NewsController,
    OrderController,
    OrderStatusController,
    PermissionController,
    ProductAdviceController as ProductAdviceControllerBackend,
    ProductController,
    RefundController,
    ReviewController,
    RoleController,
    SettingController,
    SubscriberController,
    TestimonialController,
    TwoFactorController,
    VendorController,
};
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['admin:admin'])->group(function () {
    Route::get('login', [AdminController::class, 'loginForm']);
    Route::post('login', [AdminController::class, 'store'])->name('admin.login');

    Route::get('forgot-password', [\App\Http\Controllers\Backend\AdminPasswordResetController::class, 'showForgotForm'])->name('admin.password.request');
    Route::post('forgot-password', [\App\Http\Controllers\Backend\AdminPasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('admin.password.email');
    Route::get('reset-password/{token}', [\App\Http\Controllers\Backend\AdminPasswordResetController::class, 'showResetForm'])->name('admin.password.reset');
    Route::post('reset-password', [\App\Http\Controllers\Backend\AdminPasswordResetController::class, 'reset'])->name('admin.password.update.reset');
});

Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    Route::get('2fa/setup', [TwoFactorController::class, 'show'])->name('admin.2fa.setup');
    Route::post('2fa/generate', [TwoFactorController::class, 'generate'])->name('admin.2fa.generate');
    Route::post('2fa/enable', [TwoFactorController::class, 'enable'])->name('admin.2fa.enable');
    Route::post('2fa/disable', [TwoFactorController::class, 'disable'])->name('admin.2fa.disable');
    Route::post('2fa/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->name('admin.2fa.recovery');

    Route::get('password/reset-required', [AdminProfileController::class, 'showResetRequiredPassword'])->name('admin.password.must_reset');
    Route::post('password/reset-required', [AdminProfileController::class, 'updateResetRequiredPassword'])->name('admin.password.must_reset.update');
});

Route::prefix('admin')->group(function () {
    Route::get('2fa/challenge', [TwoFactorController::class, 'challenge'])->name('admin.2fa.challenge');
    Route::post('2fa/verify', [TwoFactorController::class, 'verify'])->name('admin.2fa.verify');
    Route::post('2fa/resend', [TwoFactorController::class, 'resend'])->name('admin.2fa.resend');
});

Route::middleware(['auth:admin', 'admin.status'])->prefix('admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('logout', [AdminController::class, 'destroy'])->name('admin.logout');
    
    Route::middleware('can:admin.notifications.index')->group(function () {
        Route::get('notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
        Route::get('notifications/read/{id}', [AdminNotificationController::class, 'readAndRedirect'])->middleware('can:admin.notifications.read')->name('admin.notifications.read');
        Route::delete('notifications/{id}', [AdminNotificationController::class, 'destroy'])->middleware('can:admin.notifications.delete')->name('admin.notifications.destroy');
        Route::post('notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('admin.notifications.mark-all-read');
    });

    Route::get('customer/{id}/orders', [OrderController::class, 'customerOrders'])->name('admin.customer.orders');
    Route::get('customer/{email}/quotes', [OrderController::class, 'customerQuotes'])->name('admin.customer.quotes');

    Route::name('admin.')->group(function () {
        Route::resource('admins', BackendAdminController::class);
        Route::resource('roles', RoleController::class);
        // Permissions route disabled - only accessible via backend
        // Route::resource('permissions', PermissionController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('productadvice', ProductAdviceControllerBackend::class);
        Route::resource('reviews', ReviewController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('coupons', CouponController::class)->except(['create', 'show', 'edit']);
        Route::resource('subscribers', SubscriberController::class);
        Route::post('currencies/reorder', [CurrencyController::class, 'reorder'])->name('currencies.reorder');
        Route::resource('currencies', CurrencyController::class);
        Route::post('order-statuses/reorder', [OrderStatusController::class, 'reorder'])->name('order-statuses.reorder');
        Route::resource('order-statuses', OrderStatusController::class)->except(['show', 'create', 'edit']);
        Route::resource('settings', SettingController::class)->except(['show', 'create', 'edit']);
        Route::patch('email-templates/{id}/toggle-status', [EmailTemplateController::class, 'toggleStatus'])->name('email-templates.toggle-status');
        Route::post('email-templates/{id}/preview', [EmailTemplateController::class, 'preview'])->name('email-templates.preview');
        Route::post('email-templates/{id}/reset', [EmailTemplateController::class, 'reset'])->name('email-templates.reset');
        Route::post('email-templates/{id}/send-test', [EmailTemplateController::class, 'sendTest'])->name('email-templates.send-test');
        Route::resource('email-templates', EmailTemplateController::class)->only(['index', 'edit', 'update']);
    });

    Route::get('profile', [AdminProfileController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('profile', [AdminProfileController::class, 'AdminProfileUpdate'])->name('admin.profile.update');
    Route::post('profile/verify-email', [AdminProfileController::class, 'verifyPendingEmail'])->name('admin.profile.verify-email');
    Route::post('profile/resend-email-otp', [AdminProfileController::class, 'resendPendingEmailOtp'])->name('admin.profile.resend-email-otp');
    Route::get('profile/cancel-email', [AdminProfileController::class, 'cancelPendingEmail'])->name('admin.profile.cancel-email');
    Route::post('passwordupdate', [AdminProfileController::class, 'AdminPasswordUpdate'])->name('admin.password.update');

    Route::prefix('vendor')->group(function () {
        Route::get('lists', [VendorController::class, 'vendorlist'])->name('allvendors');
        Route::get('index', [VendorController::class, 'vendorlist'])->name('admin.vendors.index');
        Route::post('add', [VendorController::class, 'addvendor'])->name('addvendor');
        Route::any('edit/{id}', [VendorController::class, 'editvendor'])->name('editvendor');
        Route::any('update/{id}', [VendorController::class, 'updatevendor'])->name('updatevendor');
        Route::any('delete/{id}', [VendorController::class, 'deletevendor'])->name('deletevendor');
    });

    Route::prefix('category')->group(function () {
        Route::get('lists', [CategoryController::class, 'categorylist'])->name('allcategory');
        Route::get('index', [CategoryController::class, 'categorylist'])->name('admin.productcategories.index');
        Route::get('add', [CategoryController::class, 'addcategory'])->name('addcategory');
        Route::post('store', [CategoryController::class, 'insertcategory'])->name('insertcategory');
        Route::any('edit/{id}', [CategoryController::class, 'editcategory'])->name('editcategory');
        Route::any('update/{id}', [CategoryController::class, 'updatecategory'])->name('updatecategory');
        Route::any('delete/{id}', [CategoryController::class, 'deletecategory'])->name('deletecategory');
        Route::get('checkcategoryslug', [CategoryController::class, 'checkcategoryslug'])->name('checkcategoryslug');
        Route::get('subcategories/{category}', [CategoryController::class, 'getSubcategories'])->name('getsubcategories');
        Route::get('search', [CategoryController::class, 'search'])->name('categories.search');
    });

    Route::prefix('blogcategory')->group(function () {
        Route::get('lists', [BlogCategoryController::class, 'categorylist'])->name('allblogcategory');
        Route::get('add', [BlogCategoryController::class, 'addcategory'])->name('addblogcategory');
        Route::post('store', [BlogCategoryController::class, 'insertcategory'])->name('insertblogcategory');
        Route::any('edit/{id}', [BlogCategoryController::class, 'editcategory'])->name('editblogcategory');
        Route::any('update/{id}', [BlogCategoryController::class, 'updatecategory'])->name('updateblogcategory');
        Route::any('delete/{id}', [BlogCategoryController::class, 'deletecategory'])->name('deleteblogcategory');
        Route::get('checkcategoryslug', [BlogCategoryController::class, 'checkcategoryslug'])->name('checkblogcategoryslug');
    });

    Route::prefix('product')->group(function () {
        Route::get('lists', [ProductController::class, 'productlist'])->name('allproduct');
        Route::get('index', [ProductController::class, 'productlist'])->name('admin.products.index');
        Route::get('add', [ProductController::class, 'addproduct'])->name('addproduct');
        Route::post('store', [ProductController::class, 'storeproduct'])->name('storeproduct');
        Route::any('edit/{id}', [ProductController::class, 'editproduct'])->name('editproduct');
        Route::any('update/{id}', [ProductController::class, 'updateproduct'])->name('updateproduct');
        Route::any('delete/{id}', [ProductController::class, 'deleteproduct'])->name('deleteproduct');
        Route::any('option/delete/{id}', [ProductController::class, 'deleteproductoption'])->name('deleteproductoption');
        Route::get('checkproductslug', [ProductController::class, 'checkproductslug'])->name('checkproductslug');
        Route::get('exportproducts', [ProductController::class, 'exportproducts'])->name('exportproducts');
        Route::any('import-pricing/', [ProductController::class, 'productpricingimport'])->name('productpricingimport');
        Route::any('import-pricing-process/', [ProductController::class, 'productpricingimportprocess'])->name('productpricingimportprocess');
        Route::get('search', [ProductController::class, 'search'])->name('products.search');
    });

    Route::prefix('application')->group(function () {
        Route::get('lists', [ApplicationController::class, 'applicationlist'])->name('allapplications');
        Route::get('index', [ApplicationController::class, 'applicationlist'])->name('admin.applications.index');
        Route::post('add', [ApplicationController::class, 'addapplication'])->name('addapplication');
        Route::any('edit/{id}', [ApplicationController::class, 'editapplication'])->name('editapplication');
        Route::any('update/{id}', [ApplicationController::class, 'updateapplication'])->name('updateapplication');
        Route::any('delete/{id}', [ApplicationController::class, 'deleteapplication'])->name('deleteapplication');
        Route::get('checkapplicationslug', [ApplicationController::class, 'checkapplicationslug'])->name('checkapplicationslug');
    });

    Route::prefix('homepage-slider')->group(function () {
        Route::get('lists', [HomepageSliderController::class, 'sliderList'])->name('allhomepagesliders');
        Route::post('reorder', [HomepageSliderController::class, 'reorder'])->name('reorderhomepageslider');
        Route::post('add', [HomepageSliderController::class, 'addSlider'])->name('addhomepageslider');
        Route::any('edit/{id}', [HomepageSliderController::class, 'editSlider'])->name('edithomepageslider');
        Route::any('update/{id}', [HomepageSliderController::class, 'updateSlider'])->name('updatehomepageslider');
        Route::any('delete/{id}', [HomepageSliderController::class, 'deleteSlider'])->name('deletehomepageslider');
    });

    Route::prefix('customertype')->group(function () {
        Route::get('lists', [CustomertypeController::class, 'customertypelist'])->name('allcustomertypes');
        Route::post('add', [CustomertypeController::class, 'addcustomertype'])->name('addcustomertype');
        Route::any('edit/{id}', [CustomertypeController::class, 'editcustomertype'])->name('editcustomertype');
        Route::any('update/{id}', [CustomertypeController::class, 'updatecustomertype'])->name('updatecustomertype');
        Route::any('delete/{id}', [CustomertypeController::class, 'deletecustomertype'])->name('deletecustomertype');
    });

    Route::prefix('customer')->group(function () {
        Route::get('lists', [CustomerController::class, 'customerlist'])->name('allcustomers');
        Route::get('export', [CustomerController::class, 'exportcustomers'])->name('admin.customers.export');
        Route::get('add', [CustomerController::class, 'addcustomer'])->name('addcustomer');
        Route::post('store', [CustomerController::class, 'storecustomer'])->name('storecustomer');
        Route::any('edit/{id}', [CustomerController::class, 'editcustomer'])->name('editcustomer');
        Route::any('update/{id}', [CustomerController::class, 'updatecustomer'])->name('updatecustomer');
        Route::patch('{id}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customer.toggle.status');
        Route::patch('{id}/toggle-credit-approve', [CustomerController::class, 'toggleCreditApprove'])->name('customer.toggle.credit');
        Route::get('credit-approvals', [CustomerController::class, 'creditApprovalList'])->name('admin.credit-approvals.index');
        Route::post('credit-approvals/{id}/action', [CustomerController::class, 'creditApprovalAction'])->name('admin.credit-approvals.action');
        Route::get('{id}/profile', [CustomerController::class, 'customerProfileView'])->name('customer.profile.view');
        Route::get('{id}/login-as', [CustomerController::class, 'loginAsUser'])->name('admin.customer.login-as');
        Route::any('customer-import/', [CustomerController::class, 'customerimport'])->name('customerimport');
        Route::any('customer-import-process/', [CustomerController::class, 'customerimportprocess'])->name('customerimportprocess');
        Route::any('customerpricing/{id}', [CustomerController::class, 'customerpricing'])->name('customerpricing');
        Route::any('updatecustomerpricing/{id}', [CustomerController::class, 'updatecustomerpricing'])->name('updatecustomerpricing');
        Route::any('import-customerpricing/', [CustomerController::class, 'customerpricingimport'])->name('customerpricingimport');
        Route::any('import-customerpricing-process/', [CustomerController::class, 'customerpricingimportprocess'])->name('customerpricingimportprocess');
        Route::get('search', [CustomerController::class, 'search'])->name('customers.search');
        Route::post('sync-spire', [CustomerController::class, 'syncSpireCustomers'])->name('customers.sync.spire');
        Route::post('{id}/sync-spire-contacts', [CustomerController::class, 'syncSingleCustomerSpireContacts'])->name('admin.customer.sync.spire.contacts');
        Route::post('{id}/contacts', [CustomerController::class, 'storeCustomerContact'])->name('admin.customer.contacts.store');
        Route::put('{id}/contacts/{contactId}', [CustomerController::class, 'updateCustomerContact'])->name('admin.customer.contacts.update');
        Route::delete('{id}/contacts/{contactId}', [CustomerController::class, 'destroyCustomerContact'])->name('admin.customer.contacts.destroy');
        Route::post('{id}/addresses', [CustomerController::class, 'storeCustomerAddress'])->name('admin.customer.addresses.store');
        Route::put('{id}/addresses/{addressId}', [CustomerController::class, 'updateCustomerAddress'])->name('admin.customer.addresses.update');
        Route::delete('{id}/addresses/{addressId}', [CustomerController::class, 'destroyCustomerAddress'])->name('admin.customer.addresses.destroy');
        Route::patch('{id}/addresses/{addressId}/default', [CustomerController::class, 'setDefaultCustomerAddress'])->name('admin.customer.addresses.default');
        Route::post('{id}/sync-spire-communications', [CustomerController::class, 'syncSingleCustomerSpireCommunications'])->name('admin.customer.sync.spire.communications');
        Route::post('{id}/communications', [CustomerController::class, 'storeCustomerCommunication'])->name('admin.customer.communications.store');
        Route::put('{id}/communications/{communicationId}', [CustomerController::class, 'updateCustomerCommunication'])->name('admin.customer.communications.update');
        Route::delete('{id}/communications/{communicationId}', [CustomerController::class, 'destroyCustomerCommunication'])->name('admin.customer.communications.destroy');
    });

    Route::prefix('news')->group(function () {
        Route::get('lists', [NewsController::class, 'newslist'])->name('allnews');
        Route::get('add', [NewsController::class, 'addnews'])->name('addnews');
        Route::post('store', [NewsController::class, 'storenews'])->name('storenews');
        Route::any('edit/{id}', [NewsController::class, 'editnews'])->name('editnews');
        Route::any('update/{id}', [NewsController::class, 'updatenews'])->name('updatenews');
        Route::any('delete/{id}', [NewsController::class, 'deletenews'])->name('deletenews');
        Route::get('checknewsslug', [NewsController::class, 'checknewsslug'])->name('checknewsslug');
    });

    Route::get('orders/export', [OrderController::class, 'exportOrders'])->name('admin.orders.export');
    Route::get('orders', [OrderController::class, 'myorders'])->name('adminorders');
    Route::get('orderdetail/{id}', [OrderController::class, 'orderdetail'])->name('adminorderdetail');
    Route::get('order-invoice/{id}', [OrderController::class, 'orderInvoice'])->name('admin.invoice');
    Route::post('orderupdate/{id}', [OrderController::class, 'orderupdate'])->name('adminorderupdate');
    Route::post('order/{id}/send-payment-link', [OrderController::class, 'sendPaymentLink'])->name('admin.order.send-payment-link');
    Route::get('order/{id}/get-payment-link', [OrderController::class, 'getStripePaymentLink'])->name('admin.order.get-payment-link');

    Route::get('refunds', [RefundController::class, 'index'])->name('admin.refunds.index');
    Route::get('refund/{orderId}', [RefundController::class, 'show'])->name('admin.refund.show');
    Route::post('refund/{orderId}/process', [RefundController::class, 'process'])->name('admin.refund.process');

    Route::post('admin-order-invoice-type-update/{id}', [OrderController::class, 'adminOrderInvoiceTypeUpdate'])->name('adminOrderInvoiceTypeUpdate');
    Route::post('updatetrackingdetails/{id}', [OrderController::class, 'updatetrackingdetails'])->name('updatetrackingdetails');
    Route::get('myquotes/export', [OrderController::class, 'exportQuotes'])->name('admin.quotes.export');
    Route::get('myquotes', [OrderController::class, 'myquotes'])->name('adminmyquotes');
    Route::get('quotedetail/{id}', [OrderController::class, 'myquotedetail'])->name('adminmyquotedetail');
    Route::any('deletequote/{id}', [OrderController::class, 'deletequote'])->name('deletequote');
    Route::get('brochure-requests', [BrochureRequestController::class, 'index'])->name('admin.brochure.requests');
    Route::delete('brochure-requests/{id}', [BrochureRequestController::class, 'destroy'])->name('admin.brochure.requests.destroy');
    Route::get('brochure-requests/export', [BrochureRequestController::class, 'export'])->name('admin.brochure.requests.export');

    Route::post('quotes/upload', [OrderController::class, 'uploadQuote'])->name('admin.quotes.upload');

    Route::prefix('service-tickets')->name('admin.service-tickets.')->group(function () {
        Route::get('/export', [App\Http\Controllers\Admin\ServiceTicketController::class, 'export'])->name('export');
        Route::get('/', [App\Http\Controllers\Admin\ServiceTicketController::class, 'index'])->name('index');
        Route::post('/store', [App\Http\Controllers\Admin\ServiceTicketController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\ServiceTicketController::class, 'edit'])->name('edit');
        Route::post('/{id}/update', [App\Http\Controllers\Admin\ServiceTicketController::class, 'update'])->name('update');
        Route::get('/{id}', [App\Http\Controllers\Admin\ServiceTicketController::class, 'show'])->name('show');
        Route::post('/{id}/reply', [App\Http\Controllers\Admin\ServiceTicketController::class, 'reply'])->name('reply');
        Route::post('/{id}/status', [App\Http\Controllers\Admin\ServiceTicketController::class, 'updateStatus'])->name('status');
        Route::post('/{id}/assign', [App\Http\Controllers\Admin\ServiceTicketController::class, 'assignTicket'])->name('assign');
        Route::post('/upload-attachment', [App\Http\Controllers\Admin\ServiceTicketController::class, 'uploadAttachment'])->name('upload-attachment');
    });
});

Route::middleware(['auth:admin'])->prefix('laravel-filemanager-new')->group(function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});
