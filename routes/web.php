<?php

use App\Http\Controllers\Backend\{
    BlogCategoryController,
    RoleController,
    AdminController as BackendAdminController,
    AdminProfileController,
    VendorController,
    ApplicationController,
    CustomerController,
    CustomertypeController,
    CategoryController, DashboardController,
    NewsController,
    OrderController,
    ProductController,
    PermissionController,
    ReviewController,
    TestimonialController,
    CouponController,
    SubscriberController,
    CurrencyController,
    OrderStatusController,
    SettingController,
    TwoFactorController,
};
use App\Http\Controllers\Frontend\{
    IndexController,
    WebproductController,
    UserController,
    CheckoutController,
    PaymentController,
    CartController, ContactController, CountryController, ProvinceController,
    QuoteController,
    WebNewsController,
    CurrencyController as FrontendCurrencyController,
    TaxController,
};
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\RefundController;
use App\Http\Controllers\Frontend\ProductAdviceController;
use App\Http\Controllers\Backend\ProductAdviceController as ProductAdviceControllerBackend;
use App\Http\Controllers\OpenAIController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 *
 * Route::get('/', function () {
    return view('welcome');
});
*/

// create and download database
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

// Route::get('/assign-role', function () {
//     // Assign Admin role
//     $admin = \App\Models\Admin::where('email', 'admin@cancard.com')->first();
//     $superAdminRole = \Spatie\Permission\Models\Role::where('name', 'superadmin')->first();
//     $admin->assignRole($superAdminRole, 'admin');
// });

// Route::get('/dummy-login', function () {
//     // $user = \App\Models\Admin::find(3);
//     // Auth::guard('admin')->login($user);

//     $user = \App\Models\User::where('email', 'gmodak@cancard.com')->first();
//     \Illuminate\Support\Facades\Auth::login($user);
//     // return redirect()->route('admin.dashboard');
// });

// Route::get('test-mail', function () {
//     $emailData = [
//         'customer_id' => 'test',
//         'name' => 'test',
//         'email' => 'test',
//         'phoneno' => 'test',
//         'company' => 'test',
//         'posttitle' => 'test',
//         'corporateaddress' => 'test',
//     ];
//     Mail::to('mkirholiya@cancard.com')->send(new App\Mail\RegisterMail(array_merge($emailData, ['sendtocustomer' => 0])));

//     return "Email sent!";
// });

Route::group(['prefix' => 'admin', 'middleware' => ['admin:admin']], function () {
    Route::get('/login', [AdminController::class, 'loginForm']);
    Route::post('/login', [AdminController::class, 'store'])->name('admin.login');
});

// Admin Two-Factor Authentication Routes
Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    Route::get('/2fa/setup', [TwoFactorController::class, 'show'])->name('admin.2fa.setup');
    Route::post('/2fa/generate', [TwoFactorController::class, 'generate'])->name('admin.2fa.generate');
    Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('admin.2fa.enable');
    Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('admin.2fa.disable');
    Route::post('/2fa/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->name('admin.2fa.recovery');
});

// Admin 2FA Challenge Routes (no auth middleware - used during login)
Route::prefix('admin')->group(function () {
    Route::get('/2fa/challenge', [TwoFactorController::class, 'challenge'])->name('admin.2fa.challenge');
    Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->name('admin.2fa.verify');
});

//ADMIN ROUTES
Route::group(['prefix' => 'admin', 'middleware' => ['auth:sanctum,admin', 'verified', 'prevent.user.admin']], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/logout', [AdminController::class, 'destroy'])->name('admin.logout');

    // Customer Orders
    Route::get('/customer/{id}/orders', [OrderController::class, 'customerOrders'])->name('admin.customer.orders');
    Route::get('/customer/{email}/quotes', [OrderController::class, 'customerQuotes'])->name('admin.customer.quotes');

    // Admin Management Routes
    Route::group(['as' => 'admin.'], function () {
        Route::resource('admins', BackendAdminController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('productadvice', ProductAdviceControllerBackend::class);
        Route::resource('reviews', ReviewController::class);
        Route::resource('testimonials', TestimonialController::class);
        // Route::resource('permissions', PermissionController::class);
        Route::resource('coupons', CouponController::class);
        Route::resource('subscribers', SubscriberController::class);
        Route::resource('currencies', CurrencyController::class);
        Route::post('order-statuses/reorder', [OrderStatusController::class, 'reorder'])->name('order-statuses.reorder');
        Route::resource('order-statuses', OrderStatusController::class)->except(['show', 'create', 'edit']);
        Route::resource('settings', SettingController::class)->except(['show', 'create', 'edit']);
    });

    Route::get('/profile', [AdminProfileController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/profile', [AdminProfileController::class, 'AdminProfileUpdate'])->name('admin.profile.update');
    Route::post('/passwordupdate', [AdminProfileController::class, 'AdminPasswordUpdate'])->name('admin.password.update');

    //Admin Vendor All Routes
    Route::group(['prefix' => 'vendor'], function () {
        Route::get('/lists', [VendorController::class, 'vendorlist'])->name('allvendors');
        Route::post('/add', [VendorController::class, 'addvendor'])->name('addvendor');
        Route::any('/edit/{id}', [VendorController::class, 'editvendor'])->name('editvendor');
        Route::any('/update/{id}', [VendorController::class, 'updatevendor'])->name('updatevendor');
        Route::any('/delete/{id}', [VendorController::class, 'deletevendor'])->name('deletevendor');
    });

    Route::group(['prefix' => 'category'], function () {
        Route::get('/lists', [CategoryController::class, 'categorylist'])->name('allcategory');
        Route::get('/add', [CategoryController::class, 'addcategory'])->name('addcategory');
        Route::post('/store', [CategoryController::class, 'insertcategory'])->name('insertcategory');
        Route::any('/edit/{id}', [CategoryController::class, 'editcategory'])->name('editcategory');
        Route::any('/update/{id}', [CategoryController::class, 'updatecategory'])->name('updatecategory');
        Route::any('/delete/{id}', [CategoryController::class, 'deletecategory'])->name('deletecategory');
        Route::get('/checkcategoryslug', [CategoryController::class, 'checkcategoryslug'])->name('checkcategoryslug');
        Route::get('/subcategories/{category}', [CategoryController::class, 'getSubcategories'])->name('getsubcategories');
        Route::get('/search', [CategoryController::class, 'search'])->name('categories.search');
    });

    Route::group(['prefix' => 'blogcategory'], function () {
        Route::get('/lists', [BlogCategoryController::class, 'categorylist'])->name('allblogcategory');
        Route::get('/add', [BlogCategoryController::class, 'addcategory'])->name('addblogcategory');
        Route::post('/store', [BlogCategoryController::class, 'insertcategory'])->name('insertblogcategory');
        Route::any('/edit/{id}', [BlogCategoryController::class, 'editcategory'])->name('editblogcategory');
        Route::any('/update/{id}', [BlogCategoryController::class, 'updatecategory'])->name('updateblogcategory');
        Route::any('/delete/{id}', [BlogCategoryController::class, 'deletecategory'])->name('deleteblogcategory');
        Route::get('/checkcategoryslug', [BlogCategoryController::class, 'checkcategoryslug'])->name('checkblogcategoryslug');
    });

    Route::group(['prefix' => 'product'], function () {
        Route::get('/lists', [ProductController::class, 'productlist'])->name('allproduct');
        Route::get('/add', [ProductController::class, 'addproduct'])->name('addproduct');
        Route::post('/store', [ProductController::class, 'storeproduct'])->name('storeproduct');
        Route::any('/edit/{id}', [ProductController::class, 'editproduct'])->name('editproduct');
        Route::any('/update/{id}', [ProductController::class, 'updateproduct'])->name('updateproduct');
        Route::any('/delete/{id}', [ProductController::class, 'deleteproduct'])->name('deleteproduct');
        Route::any('/option/delete/{id}', [ProductController::class, 'deleteproductoption'])->name('deleteproductoption');
        Route::get('/checkproductslug', [ProductController::class, 'checkproductslug'])->name('checkproductslug');
        Route::get('/exportproducts', [ProductController::class, 'exportproducts'])->name('exportproducts');
        Route::any('/import-pricing/', [ProductController::class, 'productpricingimport'])->name('productpricingimport');
        Route::any('/import-pricing-process/', [ProductController::class, 'productpricingimportprocess'])->name('productpricingimportprocess');
        Route::get('/search', [ProductController::class, 'search'])->name('products.search');
    });

    Route::group(['prefix' => 'application'], function () {
        Route::get('/lists', [ApplicationController::class, 'applicationlist'])->name('allapplications');
        Route::post('/add', [ApplicationController::class, 'addapplication'])->name('addapplication');
        Route::any('/edit/{id}', [ApplicationController::class, 'editapplication'])->name('editapplication');
        Route::any('/update/{id}', [ApplicationController::class, 'updateapplication'])->name('updateapplication');
        Route::any('/delete/{id}', [ApplicationController::class, 'deleteapplication'])->name('deleteapplication');
        Route::get('/checkapplicationslug', [ApplicationController::class, 'checkapplicationslug'])->name('checkapplicationslug');
    });

    Route::group(['prefix' => 'customertype'], function () {
        Route::get('/lists', [CustomertypeController::class, 'customertypelist'])->name('allcustomertypes');
        Route::post('/add', [CustomertypeController::class, 'addcustomertype'])->name('addcustomertype');
        Route::any('/edit/{id}', [CustomertypeController::class, 'editcustomertype'])->name('editcustomertype');
        Route::any('/update/{id}', [CustomertypeController::class, 'updatecustomertype'])->name('updatecustomertype');
        Route::any('/delete/{id}', [CustomertypeController::class, 'deletecustomertype'])->name('deletecustomertype');
    });

    Route::group(['prefix' => 'customer'], function () {
        Route::get('/lists', [CustomerController::class, 'customerlist'])->name('allcustomers');
        Route::get('/add', [CustomerController::class, 'addcustomer'])->name('addcustomer');
        Route::post('/store', [CustomerController::class, 'storecustomer'])->name('storecustomer');
        Route::any('/edit/{id}', [CustomerController::class, 'editcustomer'])->name('editcustomer');
        Route::any('/update/{id}', [CustomerController::class, 'updatecustomer'])->name('updatecustomer');
        Route::any('/customer-import/', [CustomerController::class, 'customerimport'])->name('customerimport');
        Route::any('/customer-import-process/', [CustomerController::class, 'customerimportprocess'])->name('customerimportprocess');
        Route::any('/customerpricing/{id}', [CustomerController::class, 'customerpricing'])->name('customerpricing');
        Route::any('/updatecustomerpricing/{id}', [CustomerController::class, 'updatecustomerpricing'])->name('updatecustomerpricing');
        Route::any('/import-customerpricing/', [CustomerController::class, 'customerpricingimport'])->name('customerpricingimport');
        Route::any('/import-customerpricing-process/', [CustomerController::class, 'customerpricingimportprocess'])->name('customerpricingimportprocess');
        Route::get('/search', [CustomerController::class, 'search'])->name('customers.search');

    });
    Route::get('/orders', [OrderController::class, 'myorders'])->name('adminorders');
    Route::get('/orderdetail/{id}', [OrderController::class, 'orderdetail'])->name('adminorderdetail');
    Route::get('/order-invoice/{id}', [OrderController::class, 'orderInvoice'])->name('admin.invoice');
    Route::post('/orderupdate/{id}', [OrderController::class, 'orderupdate'])->name('adminorderupdate');

    // Refunds
    Route::get('/refunds', [RefundController::class, 'index'])->name('admin.refunds.index');
    Route::get('/refund/{orderId}', [RefundController::class, 'show'])->name('admin.refund.show');
    Route::post('/refund/{orderId}/process', [RefundController::class, 'process'])->name('admin.refund.process');
    Route::post('/admin-order-invoice-type-update/{id}', [OrderController::class, 'adminOrderInvoiceTypeUpdate'])->name('adminOrderInvoiceTypeUpdate');
    Route::post('/updatetrackingdetails/{id}', [OrderController::class, 'updatetrackingdetails'])->name('updatetrackingdetails');
    Route::get('/myquotes', [OrderController::class, 'myquotes'])->name('adminmyquotes');
    Route::get('/quotedetail/{id}', [OrderController::class, 'myquotedetail'])->name('adminmyquotedetail');
    Route::any('/deletequote/{id}', [OrderController::class, 'deletequote'])->name('deletequote');
    Route::post('/quotes/upload', [OrderController::class, 'uploadQuote'])->name('admin.quotes.upload');
    Route::group(['prefix' => 'news'], function () {
        Route::get('/lists', [NewsController::class, 'newslist'])->name('allnews');
        Route::get('/add', [NewsController::class, 'addnews'])->name('addnews');
        Route::post('/store', [NewsController::class, 'storenews'])->name('storenews');
        Route::any('/edit/{id}', [NewsController::class, 'editnews'])->name('editnews');
        Route::any('/update/{id}', [NewsController::class, 'updatenews'])->name('updatenews');
        Route::any('/delete/{id}', [NewsController::class, 'deletenews'])->name('deletenews');
        Route::get('/checknewsslug', [NewsController::class, 'checknewsslug'])->name('checknewsslug');
    });

});
Route::group([
    'prefix' => 'laravel-filemanager-new',
    'middleware' => ['auth:sanctum,admin', 'prevent.user.admin']
], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});
Route::middleware(['auth:sanctum,web', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/new', [IndexController::class, 'new'])->name('new');
Route::get('/about-us', [IndexController::class, 'about'])->name('aboutus');
Route::get('/about', function () {
    return view('frontend.pages.about'); }
)->name('about');
Route::get('/', [IndexController::class, 'index'])->name('homepage');
Route::post('/ajaxlogin', [UserController::class, 'ajaxlogin'])->name('ajaxlogin');
Route::post('/customlogin', [UserController::class, 'customlogin'])->name('customlogin');

Route::post('/subscribe', [UserController::class, 'subscribe'])->name('subscribe');
Route::get('/user/logout', [IndexController::class, 'UserLogout'])->name('user.logout');
Route::get('/category/{slug}', [WebproductController::class, 'categorydetail'])->name('categorydetail');

// Product URL 301 Redirects (must be before general product route)
Route::redirect('/product/i-series-medical-cart-compact-4', '/product/i-series-medical-cart-compact', 301);
Route::redirect('/product/i-series-medical-cart-compact-3', '/product/i-series-medical-cart-compact', 301);
Route::redirect('/product/i-series-medical-cart-compact-2', '/product/i-series-medical-cart-compact', 301);
Route::redirect('/product/m38e-registration-workstation-2', '/product/m38e-registration-workstation', 301);
Route::redirect('/product/rt730i-thermal-transfer-desktop-printer-2', '/product/rt730i-thermal-transfer-desktop-printer', 301);

Route::redirect('/product/tendercare-thermal-wristband-4pt-mother-father-baby-set-adhesive-closure-11-l-x-1-h-adult-8-l-x-7-8-h-infant-white-with-ducks-400-per-box-2', '/product/tendercare-thermal-wristband-4pt-mother-father-baby-set-adhesive-closure-11-l-x-1-h-adult-8-l-x-7-8-h-infant-white-with-ducks-400-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-white-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-white-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-red-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box-3','/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-orange-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lime-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-light-blue-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-light-blue-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-lavender-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-4', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box-5', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-kelly-green-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-gray-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-gray-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-pink-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-pink-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box-4', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-day-glow-orange-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box-4', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-blue-1000-per-box', 301);
Route::redirect('/product/sentry-bar-code-labelband-shield-wristband-poly-3-4-x-6-3-4-infant-pink-500-per-box-2', '/product/sentry-bar-code-labelband-shield-wristband-poly-3-4-x-6-3-4-infant-pink-500-per-box', 301);
Route::redirect('/product/m38e-rx-medication-workstation-2', '/product/m38e-rx-medication-workstation', 301);
Route::redirect('/product/m38e-registration-workstation-2', '/product/m38e-registration-workstation', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box-4', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-yellow-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box-2', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box', 301);
Route::redirect('/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box-3', '/product/short-stay-write-on-tyvek-wristband-1-x-10-adult-pediatric-teal-1000-per-box', 301);
Route::redirect('/product/slimcart-documentation-cart-3', '/product/slimcart-documentation-cart', 301);
Route::redirect('/product/slimcart-documentation-cart-2', '/product/slimcart-documentation-cart', 301);
Route::redirect('/product/alert-labels-2', '/product/alert-labels', 301);
Route::redirect('/product/alert-wristbands-2', '/product/alert-wristbands', 301);
Route::redirect('/product/ident-alert-color-coded-wraps-2', '/product/ident-alert-color-coded-wraps', 301);

Route::redirect('/product/alert-snaps-clasps-and-accessories-2', '/product/alert-snaps-clasps-and-accessories', 301);

Route::get('/product/{slug}', [WebproductController::class, 'productdetail'])->name('productdetail');
// Route::get('/products/{slug}', [WebproductController::class, 'productdetails'])->name('productdetails');
Route::get('/application/{slug}', [IndexController::class, 'applicationdetail'])->name('applicationdetail');
Route::get('/products', [IndexController::class, 'allproductscategory'])->name('allproductscategory');

// Route::get('/productlist', [App\Http\Controllers\HomeController::class, 'productlist'])->name('home');
// Route::get('/product-detail', [App\Http\Controllers\HomeController::class, 'productdetail'])->name('home');

/// Product Search Route
Route::any('/search', [IndexController::class, 'ProductSearch'])->name('product.search');
Route::any('/store-search', [IndexController::class, 'StoreProductSearch'])->name('storesearch');
Route::post('/ajaxregister', [UserController::class, 'register'])->name('ajaxregister');
Route::post('/customregister', [UserController::class, 'register'])->name('customregister');

Route::post('/cart/data/store/{id}', [CartController::class, 'AddToCart'])->name('addtocart');
Route::post('/cart/updatecart', [CartController::class, 'updatecart'])->name('updatecart');
Route::get('/cart/removecartitem/{id}', [CartController::class, 'removecartitem'])->name('removecartitem');
Route::get('/cart/get-totals', [CartController::class, 'getTotals'])->name('cart.get-totals');
Route::get('/cart/clearcart', [CartController::class, 'clearcart'])->name('clearcart');

// Get Data from mini cart
Route::get('/product/mini/cart/', [CartController::class, 'AddMiniCart']);

// Remove mini cart
Route::get('/minicart/product-remove/{rowId}', [CartController::class, 'removeMiniCart']);

// Frontend Coupon Option
Route::post('/coupon-apply', [CartController::class, 'CouponApply'])->name('coupon-apply');

Route::get('/coupon-calculation', [CartController::class, 'couponCalculation']);

Route::get('/coupon-remove', [CartController::class, 'CouponRemove'])->name('coupon-remove');

// Advance Search Routes
Route::post('search-product', [IndexController::class, 'SearchProduct']);
Route::get('/cart', [CartController::class, 'GetCartProduct'])->name('cart');

Route::post('/checkout/store', [CheckoutController::class, 'checkoutStore'])->name('checkoutstore');
Route::post('/checkout-address/{id}', [CheckoutController::class, 'getCheckoutSingleAddress'])->name('get.checkout.single.address');
Route::post('/checkout-fetch-address/{id}', [CheckoutController::class, 'getCheckoutShippingAddress'])->name('get.checkout.shipping.address');
Route::post('/checkout-data/{id}', [CheckoutController::class, 'getCheckoutSingle'])->name('get.checkout.single');

Route::get('/terms-and-conditions', function () {
    return view('frontend.termsandconditions');
})->name('termsandconditions');
Route::get('/privacy-policy', function () {
    return view('frontend.privacypolicy');
})->name('privacypolicy');
Route::get('/industrydemo', [IndexController::class, 'industrydemo'])->name('industry');
Route::get('/healthcaredemo', [IndexController::class, 'healthcaredemo'])->name('healthcare');
Route::get('/corporatedemo', function () {
    return view('frontend.pages.corporate'); })->name('corporate');
Route::get('/financialdemo', function () {
    return view('frontend.pages.financial'); })->name('financial');
Route::get('/governmentdemo', function () {
    return view('frontend.pages.government'); })->name('government');
Route::get('/news', [WebNewsController::class, 'allnews'])->name('news');
Route::get('/blog', [WebNewsController::class, 'blog'])->name('blog');
Route::get('/blog/category/{slug}', [WebNewsController::class, 'blogcategory'])->name('blogcategory');
Route::get('/news/{slug}', [WebNewsController::class, 'newsdetail'])->name('newsdetail');
Route::get('/blog/{slug}', [WebNewsController::class, 'blogdetail'])->name('blogdetail');
Route::get('/contact-us', [ContactController::class, 'index'])->name('contactus');
// OTP Verification Routes limit 8 requests per minute
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/send-otp/{type?}', [ContactController::class, 'sendOTP'])->name('send.otp');
    Route::post('/verify-otp', [ContactController::class, 'verifyOtp'])->name('verify.otp');
});
Route::post('/product/request', [ProductAdviceController::class, 'store'])->name('product.request');

// Contact Form Submission
Route::post('/contactrequest', [IndexController::class, 'contactrequest'])->name('contactrequest');
Route::post('/ajaxcontactrequest', [IndexController::class, 'ajaxcontactrequest'])->name('ajaxcontactrequest');
Route::get('/thank-you', function () {
    return view('frontend.pages.thankyou'); })->name('thankyou');
Route::get('/store', [IndexController::class, 'store'])->name('store');
Route::get('/demostore', [IndexController::class, 'demostore'])->name('demostore');
Route::get('/store/industry/{slug}', [IndexController::class, 'storeindustry'])->name('storeindustry');
Route::get('/store/products/{slug}', [IndexController::class, 'storecategory'])->name('storecategory');
Route::get('/service-support-maintenance', function () {
    return view('frontend.pages.servicesupport'); })->name('servicesupport');
Route::post('/service-support-request', [IndexController::class, 'servicesupport'])->name('servicesupportrequest');

Route::middleware(['auth:sanctum,web', 'verified'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'checkoutdetail'])->name('checkout');
    Route::post('/checkout/place-predictions', [CheckoutController::class, 'getPlacePredictions'])->name('checkout.place-predictions');
    Route::post('/checkout/place-details', [CheckoutController::class, 'getPlaceDetails'])->name('checkout.place-details');
    Route::get('/order-success', [CheckoutController::class, 'orderSuccess'])->name('order.success');

    // Step 2: Payment
    Route::get('/checkout/payment/{orderId}', [PaymentController::class, 'show'])->name('checkout.payment');
    Route::post('/checkout/payment/{orderId}/intent', [PaymentController::class, 'createIntent'])->name('checkout.payment.intent');
    Route::post('/checkout/payment/confirm', [PaymentController::class, 'confirm'])->name('checkout.payment.confirm');
    Route::post('/checkout/payment/{orderId}/failed', [PaymentController::class, 'failed'])->name('checkout.payment.failed');
    Route::post('/checkout/payment/purchase-order', [PaymentController::class, 'processPurchaseOrder'])->name('checkout.payment.po');
    Route::get('/shipping-address', function () {
        return view('frontend.myaccount.shippingaddress'); })->name('shippingaddress');
    Route::get('/billing-address', function () {
        return view('frontend.myaccount.billingaddress'); })->name('billingaddress');
    Route::get('/shipping-address', [UserController::class, 'CustomerShippingAddress'])->name('shippingaddress');
    Route::post('/shipping-address', [UserController::class, 'CustomerShippingAddressUpdate'])->name('shippingaddress.update');
    Route::get('/billing-address', [UserController::class, 'CustomerBillingAddress'])->name('billingaddress');
    Route::post('/billing-address', [UserController::class, 'CustomerBillingAddressUpdate'])->name('billingaddress.update');
    Route::get('/address', [UserController::class, 'CustomerAddress'])->name('addresses');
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

    // Product Reviews
    Route::group(['as' => 'frontend.', 'middleware' => 'auth:sanctum,web'], function () {
        Route::resource('countries', CountryController::class);
        Route::resource('countries.provinces', ProvinceController::class);
    });

    Route::post('/reviews', [\App\Http\Controllers\Frontend\WebReviewController::class, 'store'])->name('reviews.store');
    // Route::get('/api/provinces', [ProvinceController::class, 'getProvincesByCountry'])->name('api.provinces');
    Route::get('/quotedetail/{id}', [UserController::class, 'myquotedetail'])->name('myquotedetail');
    Route::get('/paymentsetting', [UserController::class, 'paymentsetting'])->name('paymentsetting');
    Route::post('/addpaymentsetting', [UserController::class, 'addpaymentsetting'])->name('addpaymentsetting');
    Route::get('/deletepayment/{id}', [UserController::class, 'deletepayment'])->name('deletepayment');
    Route::get('/edit-payment/{id}', [UserController::class, 'editpayment'])->name('editpayment');
    Route::post('/update-payment', [UserController::class, 'updatepayment'])->name('updatepayment');
    Route::get('/security', [UserController::class, 'security'])->name('security');
    Route::post('/update-password', [UserController::class, 'updatePassword'])->name('update.user.password');

});
Route::get('/page404', function () {
    return view('frontend.page404'); })->name('page404');

// Add to Quote Frontend
Route::post('/quote/data/store/{id}', [QuoteController::class, 'AddToQuoteitem'])->name('addtoquote');
Route::post('/quote/updatequote', [QuoteController::class, 'updatequoteitem'])->name('updatequote');
Route::get('/quote/removequoteitem/{id}', [QuoteController::class, 'removequoteitem'])->name('removequoteitem');
Route::get('/request-quote', [QuoteController::class, 'requestquotelist'])->name('requestquotelist');
Route::post('/request-quote', [QuoteController::class, 'requestquote'])->name('requestquote');
Route::get('/quote-count', [QuoteController::class, 'myquotecount'])->name('myquotecount');

// Cart Routes
Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');
Route::get('/cart/contents', [CartController::class, 'getCartContents'])->name('cart.contents');
Route::get('/cart/mini', [CartController::class, 'getMiniCart'])->name('cart.mini');

// Save for Later Routes
Route::post('/cart/save-for-later/{id}', [CartController::class, 'saveForLater'])->name('cart.save-for-later');
Route::post('/cart/move-to-cart/{id}', [CartController::class, 'moveToCart'])->name('cart.move-to-cart');
Route::delete('/cart/remove-saved/{id}', [CartController::class, 'removeSavedForLaterItem'])->name('cart.remove-saved');

// Favorite Routes
Route::post('/favorite/add/{product_id}', [CartController::class, 'addToFavorites'])->name('favorite.add');
Route::post('/favorite/remove/{product_id}', [CartController::class, 'removeFromFavorites'])->name('favorite.remove');
Route::get('/favorite/check/{product_id}', [CartController::class, 'checkFavorite'])->name('favorite.check');
Route::get('/favorites', [CartController::class, 'getFavorites'])->name('favorites');
Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});

Route::get('/clear-cache', function () {

    // Artisan::call('key:generate');
    // Artisan::call('storage:link');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');


    return "Cache is cleared";
});
Route::get('/orderemail/{id}', [CheckoutController::class, 'orderemail'])->name('orderemail');
Route::get('/sitemap.xml', [IndexController::class, 'sitemap']);

// Currency Routes
Route::post('/currency/switch', [FrontendCurrencyController::class, 'switch'])->name('currency.switch');
Route::get('/currency/current', [FrontendCurrencyController::class, 'getCurrent'])->name('currency.current');

// OpenAI Routes
Route::post('/openai/image-recognition', [OpenAIController::class, 'imageRecognition'])->name('openai.image.recognition');

// Tax Calculation Routes
Route::post('/tax/calculate', [TaxController::class, 'calculateTax'])->name('tax.calculate');
Route::post('/tax/rate', [TaxController::class, 'getTaxRate'])->name('tax.rate');

Route::post('/checkout/shipping-rates', [CheckoutController::class, 'getShippingRates'])->name('checkout.shipping-rates');
// News to Blog Redirect (301) - Removed to allow proper 404 handling
Route::redirect('/news', '/blog', 301);
Route::get('/news/{slug}', [WebNewsController::class, 'newsdetail'])->name('newsdetail');


Route::get('/retry-jobs', function () { Artisan::call('queue:retry all'); return 'Retrying failed jobs...'; });
