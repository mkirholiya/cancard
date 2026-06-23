<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Customerpricing;
use App\Models\Application;
use App\Models\Cart;
use App\Models\Quoteitem;
use App\Models\Currency;
use App\Http\Controllers\Frontend\CurrencyController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Validator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Queries run inside the composer so PHPUnit can bootstrap before migrations (e.g. sqlite :memory:).
        View::composer('*', function ($view) {
            $headerindustries = Application::where('status', '1')->latest()->get();
            $currencies = Currency::active()->orderBy('currency_name')->get();
            $currentCurrency = CurrencyController::getCurrentCurrency();

            // Build base queries (no application filtering)
            $categoriesQuery = Category::where('status', '1')->orderByRaw('(sortorder IS NULL), sortorder ASC')->whereNull('parentid');
            $subcategoriesQuery = Category::where('status', '1')->orderByRaw('(sortorder IS NULL), sortorder ASC')->whereNotNull('parentid');

            $headercategories = $categoriesQuery->get();
            $headersubcategories = $subcategoriesQuery->get();

            // Get cart items dynamically for this request
            $sessionid = Session::getId();
            $globalcartitems = Cart::with('product')
                ->where('sessionid', $sessionid)
                ->get();

            // Get quote items dynamically for this request
            $globalquoteitems = Quoteitem::with('product')
                ->where('quoteid', $sessionid)
                ->get();

            $view->with([
                'headercategories' => $headercategories,
                'headersubcategories' => $headersubcategories,
                'headerindustries' => $headerindustries,
                'globalcartitems' => $globalcartitems,
                'globalquoteitems' => $globalquoteitems,
                'currencies' => $currencies,
                'currentCurrency' => $currentCurrency
            ]);
        });

        Validator::extend('phone', function($attribute, $value, $parameters, $validator) {
            return preg_match('/^[0-9]{10}+$/', $value);
        });

        Validator::replacer('phone', function($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute',$attribute, ':attribute is invalid phone number');
        });

        Validator::extend('not_disposable', function($attribute, $value, $parameters, $validator) {
            $domain = substr(strrchr($value, "@"), 1);
            $blockedDomains = [
                'mailinator.com', 'yopmail.com', '10minutemail.com', 'tempmail.org',
                'guerrillamail.com', 'maildrop.cc', 'throwaway.email', 'temp-mail.org',
                'mailnesia.com', 'mailcatch.com', 'dispostable.com', 'mailnull.com',
                'spamgourmet.com', 'trashmail.com', 'tempmailaddress.com', 'yopmail.fr',
                'coolmail.com', 'mailinator.net', 'mailinator.org', 'mailinator.info',
                'yopmail.net', 'yopmail.org', 'jetable.org', 'spambog.com'
            ];
            return !in_array(strtolower($domain), $blockedDomains);
        });

        Validator::replacer('not_disposable', function($message, $attribute, $rule, $parameters) {
            return 'Disposable email addresses are not allowed.';
        });


    }

}
