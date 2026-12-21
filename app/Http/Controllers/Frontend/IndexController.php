<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CareboothQuoteRequest;
use App\Http\Requests\Frontend\ContactFormRequest;
use App\Http\Requests\Frontend\BlogContactFormRequest;
use App\Http\Requests\Frontend\StoreProductSearchRequest;
use App\Http\Requests\Frontend\RuralHealthDemoRequest;
use App\Http\Requests\ServiceSupportRequest;
use App\Rules\Frontend\RecaptchaRule;
use App\Support\RedirectMap;
use App\Models\Admin;
use App\Models\News;
use App\Models\Category;
use App\Models\Country;
use App\Models\Customerpricing;
use App\Models\Application;
use App\Models\Product;
use App\Models\HomepageReview;
use App\Models\HomepageSlider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Validator;
use Illuminate\Mail\Mailable;
use App\Notifications\ContactRequestNotification;
use App\Notifications\ServiceSupportRequestNotification;
use App\Services\OtpService;
use Exception;
use Auth;
use DB;

class IndexController extends Controller
{
    public function index(){
        $admindata = auth()->user();


        /*$categories=Category::where('status', '1')->where('parentid', null)->get();
        $subcategories=Category::where('status', '1')->where('parentid','!=', null)->get();
        $latestproducts=Product::latest()->get();*/
        $topproducts=Product::where('istopproduct','1')->where('status', '1')->select('productname','productimage','price','discountprice','id','slug','catids','shortdescription','metatitle','order','productimagealttext')->orderBy(\DB::raw('-`order`'), 'desc')->get();
            foreach($topproducts as $topproduct){
                $topproduct=$this->customerpricing($topproduct);
                $parentcategory=$this->getparenttopcategory($topproduct->catids);
                //echo $parentcategory;exit;

                if($parentcategory==null || $parentcategory=='')
                {
                    $topproduct->topparentcategory=$topproduct->catids;
                }
                else {
                    $topparentcategory=$this->getparenttopcategory($parentcategory);
                    if($topparentcategory==null || $parentcategory==''){
                    $topproduct->topparentcategory=$parentcategory;
                }
                }

            }
        $news=News::where('status', '1')->latest()->get();
        $reviews=HomepageReview::active()->ordered()->limit(5)->get();
        $sliders = HomepageSlider::active()->ordered()->get();
        // Debug: Check if reviews exist
        //return view('frontend.index',compact('categories','subcategories','latestproducts'));
        return view('frontend.index',compact('topproducts','news','reviews','sliders'));
    }

    public function new(){
        $admindata = auth()->user();

        $topproducts=Product::where('istopproduct','1')->where('status', '1')->select('productname','productimage','price','discountprice','id','slug','catids','shortdescription','metatitle','order','productimagealttext')->orderBy(\DB::raw('-`order`'), 'desc')->get();
            foreach($topproducts as $topproduct){
                $topproduct=$this->customerpricing($topproduct);
                $parentcategory=$this->getparenttopcategory($topproduct->catids);

                if($parentcategory==null || $parentcategory=='')
                {
                    $topproduct->topparentcategory=$topproduct->catids;
                }
                else {
                    $topparentcategory=$this->getparenttopcategory($parentcategory);
                    if($topparentcategory==null || $parentcategory==''){
                    $topproduct->topparentcategory=$parentcategory;
                }
                }

            }
        $news=News::latest()->get();
        return view('frontend.new',compact('topproducts','news'));
    }

    public function about(){
        return view('frontend.about');
    }


    public function sitemap(){
        $redirectedCategorySlugs = RedirectMap::getRedirectedCategorySlugs();
        $redirectedProductSlugs = RedirectMap::getRedirectedProductSlugs();

        $excludedMetalCategorySlugs = [
            '3003-mill-finished-aluminum',
            '304-stainless-steel-dull-finish',
            'anodized-5005-aluminum',
            'tin-plated-steel',
        ];

        $excludedMetalCategoryIds = DB::table('categories')
            ->whereIn('slug', $excludedMetalCategorySlugs)
            ->pluck('id')
            ->toArray();

        $excludedCatIdBindings = array_merge(
            array_map('intval', $excludedMetalCategoryIds),
            array_map('strval', $excludedMetalCategoryIds)
        );

        $xmlcategories = DB::table('categories')
            ->where('status', 1)
            ->whereNotIn('slug', $redirectedCategorySlugs)
            ->get();

        $xmlmainappresults = DB::table('applications')->where('status', 1)->get();

        $productQuery = DB::table('products')
            ->where('status', 1)
            ->whereNotIn('slug', $redirectedProductSlugs);

        if (!empty($excludedCatIdBindings)) {
            $productQuery->whereNotIn('catids', $excludedCatIdBindings);
        }

        $xmlproducts = $productQuery->get();
        $xmlblogs = DB::table('news')->where('status', 1)->get();
        $xmlblogcategories = DB::table('blog_categories')->whereIn('status', [1, '1', 'Active'])->get();

        return response()
            ->view('frontend.pages.sitemap', compact('xmlcategories', 'xmlmainappresults', 'xmlproducts', 'xmlblogs', 'xmlblogcategories'))
            ->header('Content-Type', 'text/xml');
    }
    public function getparenttopcategory($id)
    {
            $category=Category::findorfail($id);
            return $category->parentid;

            //$categories=Category::where('status', '1')->where('parentid', null)->get();
    }
    public function allproductscategory(Request $request)
    {

            $categories = DB::table('categories')->where('status',1)->where('parentid',null)->get();
            /*$categorylist=array();
            foreach($categories as $category){
                if($category->applications!='')
                {
                    $relatedapplication=explode(",",$category->applications);
                    if (in_array($mainappresults->id, $relatedapplication)){
                        $categorylist[]=$category->id;
                    }
                }
            }
            $relatedcategories = DB::table('categories')->whereIn('id', $categorylist)->where('status', '=', 1)->get(['id','name','categoryimage','slug','shortdescription']);
            **/
          //print_r($productlist);echo 'da';
         // exit;
        return view('frontend.allcategory',['allcategories' => $categories]);
    }
    public function applicationdetail(Request $request)
    {
        $user = Auth::user();
          $mainappresults = DB::table('applications')->where('slug',$request->slug)->orderBy('id', 'desc')->first();

        if($mainappresults){
            $categories = DB::table('categories')->where('status',1)->orderBy(\DB::raw('-`sortorder`'), 'desc')->get();
            $categorylist=array();
            foreach($categories as $category){
                if($category->applications!='')
                {
                    $relatedapplication=explode(",",$category->applications);
                    if (in_array($mainappresults->id, $relatedapplication)){
                        $categorylist[]=$category->id;
                    }
                }
            }
            $relatedcategories = DB::table('categories')->whereIn('id', $categorylist)->where('status', '=', 1)->orderBy(\DB::raw('-`sortorder`'), 'desc')->get(['id','name','categoryimage','slug','shortdescription','categoryimagealttext']);

        }
        else{
            return response()->view('frontend.page404', [], 404);
        }
          //print_r($productlist);echo 'da';
         // exit;
        return view('frontend.applicationdetail',['applicationdetail' => $mainappresults,'appcategories'=>$relatedcategories]);
    }
    public function StoreProductSearch(StoreProductSearchRequest $request)
    {
        $searchterm = $request->input('search');
        if ($searchterm === null || $searchterm === '') {
            return redirect()->route('store');
        }

        return redirect()->route('store', ['search' => $searchterm]);
    }

    /**
     * Paginated e-store listing filtered by name, tags, SKU, and matching category names.
     */
    private function renderEstoreSearchResults(StoreProductSearchRequest $request, string $searchterm)
    {
        $categoryIds = $this->estoreCategoryIdsMatchingName($searchterm);

        // Full catalog search (active only); default /store listing still excludes catids 96–99.
        $query = Product::with('favorite')
            ->where('status', 1);

        $query->where(function (Builder $outer) use ($searchterm, $categoryIds) {
            $outer->where(function (Builder $textQuery) use ($searchterm) {
                $this->applyEstoreTextSearchTokens($textQuery, $searchterm);
            });
            if (count($categoryIds) > 0) {
                $outer->orWhereIn('catids', $categoryIds);
            }
        });

        $products = $query->latest()->paginate(12);
        $products->appends(['search' => $searchterm]);

        foreach ($products as $product) {
            $this->customerpricing($product);
        }

        $activemaincategoryid = 0;
        $activesubcategoryid = 0;
        $activeindustryid = 0;

        return view('frontend.store', [
            'productlist' => $products,
            'searchterm' => $searchterm,
            'activemaincategoryid' => $activemaincategoryid,
            'activesubcategoryid' => $activesubcategoryid,
            'activeindustryid' => $activeindustryid,
        ]);
    }
    /**
     * Detect if Algolia matched typo variations and determine the intended search terms.
     */
    private function detectTypoCorrection(string $query, array $rawResponse): ?string
    {
        $queryTokens = preg_split('/\s+/', trim($query));
        if (empty($queryTokens) || empty($rawResponse['hits'])) {
            return null;
        }

        $corrections = [];

        foreach ($rawResponse['hits'] as $hit) {
            $highlights = $hit['_highlightResult'] ?? [];
            foreach (['productname', 'producttags', 'category_name', 'shortdescription'] as $field) {
                if (empty($highlights[$field]['value'])) {
                    continue;
                }
                $val = $highlights[$field]['value'];
                if (preg_match_all('/<em>(.*?)<\/em>/i', $val, $matches)) {
                    foreach ($matches[1] as $highlightedWord) {
                        $cleanWord = trim(strip_tags($highlightedWord), " \t\n\r\0\x0B.,!?\"'()[]{}");
                        if ($cleanWord === '') {
                            continue;
                        }

                        foreach ($queryTokens as $qIdx => $token) {
                            $cleanToken = trim($token, " \t\n\r\0\x0B.,!?\"'()[]{}");
                            $tokenLower = strtolower($cleanToken);
                            $cleanLower = strtolower($cleanWord);

                            // If not exact match, check edit distance (1 or 2 typos)
                            if ($tokenLower !== '' && $tokenLower !== $cleanLower) {
                                $dist = levenshtein($tokenLower, $cleanLower);
                                if ($dist > 0 && $dist <= 2 && abs(strlen($tokenLower) - strlen($cleanLower)) <= 2) {
                                    $corrections[$qIdx][$cleanLower] = ($corrections[$qIdx][$cleanLower] ?? 0) + 1;
                                }
                            }
                        }
                    }
                }
            }
        }

        if (empty($corrections)) {
            return null;
        }

        $suggestedTokens = $queryTokens;
        $hasCorrection = false;

        foreach ($queryTokens as $qIdx => $token) {
            if (!empty($corrections[$qIdx])) {
                arsort($corrections[$qIdx]);
                $bestWord = array_key_first($corrections[$qIdx]);
                $cleanToken = trim($token, " \t\n\r\0\x0B.,!?\"'()[]{}");
                if ($bestWord && strtolower($cleanToken) !== $bestWord) {
                    $suggestedTokens[$qIdx] = $bestWord;
                    $hasCorrection = true;
                }
            }
        }

        return $hasCorrection ? implode(' ', $suggestedTokens) : null;
    }

    public function ProductSearch(Request $request){

		$request->validate(["search" => "required"]);

		$item = $request->search;
		$searchterm = $request->search;
		$categories = Category::where('status', '1')->orderBy('name','ASC')->get();
        $isExact = (bool) $request->filled('exact');
        $correction = null;

        try {
            if ($isExact) {
                // User explicitly clicked "Search instead for ..." so disable typo tolerance
                $products = Product::search($item, function ($algolia, $query, $options) {
                    $options['typoTolerance'] = false;
                    return $algolia->search($query, $options);
                })->paginate(24);
            } else {
                $raw = Product::search($item)->raw();
                $correction = $this->detectTypoCorrection($item, $raw);
                $products = Product::search($item)->paginate(24);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Algolia product search failed, falling back to database query: ' . $e->getMessage());

            $catids = [];
            $categoriessearch = Category::where('name','LIKE',"%$item%")->orderBy('name','ASC')->select('id','parentid')->get();
            if($categoriessearch->count() > 0){
                foreach($categoriessearch as $catgory){
                    if($catgory->parentid == null){
                        $subcatid = Category::where('parentid', $catgory->id)->pluck('id')->toArray();
                        array_push($catids, $catgory->id);
                        if(count($subcatid) > 0) {
                            array_push($catids, $subcatid);
                        }
                    } else {
                        array_push($catids, $catgory->id);
                    }
                }
            }

            if(count($catids) > 0) {
                $products = Product::where('status', '1')
                    ->where(function($q) use ($item, $catids) {
                        $q->where('productname','LIKE',"%$item%")
                          ->orWhereIn('catids', $catids)
                          ->orWhere('producttags', 'LIKE', '%' . $item . '%');
                    })
                    ->orderBy('istopproduct', 'desc')
                    ->orderBy('order', 'asc')
                    ->paginate(24);
            } else {
                $products = Product::where('status', '1')
                    ->where(function($q) use ($item) {
                        $q->where('productname','LIKE',"%$item%")
                          ->orWhere('producttags', 'LIKE', '%' . $item . '%');
                    })
                    ->orderBy('istopproduct', 'desc')
                    ->orderBy('order', 'asc')
                    ->paginate(24);
            }
        }

        $featuredProducts = collect();
        if ($products->isEmpty()) {
            $featuredProducts = Product::where('status', '1')
                ->where('istopproduct', '1')
                ->orderBy('order', 'asc')
                ->take(4)
                ->get();
        }

        $products->appends($request->only(['search', 'exact']));
		return view('frontend.search.search', compact('products', 'categories', 'searchterm', 'correction', 'isExact', 'featuredProducts'));

	} // end method


	///// Advance Search Options

	public function SearchProduct(Request $request){
		$request->validate(["search" => "required"]);
		$item = $request->search;
        $searchterm = $item;
        $correction = null;

        try {
            $raw = Product::search($item)->take(4)->raw();
            $correction = $this->detectTypoCorrection($item, $raw);
            $products = Product::search($item)
                ->take(4)
                ->get();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Algolia live search failed, falling back to database query: ' . $e->getMessage());
            $products = Product::where(function ($query) use ($item) {
                $query->where('productname','LIKE',"%$item%")
                ->orWhere('producttags', 'LIKE', '%' . $item . '%');
            })
            ->where('status', '1')
            ->orderBy('istopproduct', 'desc')
            ->orderBy('order', 'asc')
            ->limit(4)
            ->get();
        }

        if (!auth('web')->check()) {
            foreach ($products as $product) {
                $product->price = null;
                $product->discountprice = null;
            }
        }

		return view('frontend.search.search_product', compact('products', 'searchterm', 'correction'));
	}

        public function UserLogout(){
            session()->forget([
                'impersonated_by_admin',
                'impersonator_admin_name',
                'device_verified',
            ]);
    	Auth::logout();
    	return Redirect()->route('login');
    }
    public function store(StoreProductSearchRequest $request)
    {
        $searchterm = $request->input('search');
        if ($searchterm !== null && $searchterm !== '') {
            return $this->renderEstoreSearchResults($request, $searchterm);
        }

        $activemaincategoryid = 0;
        $activesubcategoryid = 0;
        $activeindustryid = 0;
        $catIds = [96, 97, 98, 99];
        $productlist = Product::with('favorite')->latest()->where('status', '1')->whereNotIn('catids', $catIds)->paginate(12);

        return view('frontend.store', [
            'productlist' => $productlist,
            'activemaincategoryid' => $activemaincategoryid,
            'activesubcategoryid' => $activesubcategoryid,
            'activeindustryid' => $activeindustryid,
        ]);
    }
    public function demostore(){
        $activemaincategoryid=0;
        $activesubcategoryid=0;
        $activeindustryid=0;
        $productlist=Product::latest()->where('status','1')->paginate(12);
        return view('frontend.store-second',['productlist' => $productlist,'activemaincategoryid' => $activemaincategoryid,'activesubcategoryid' => $activesubcategoryid,'activeindustryid' => $activeindustryid]);
    }
    public function storecategory(Request $request){
        $maincatresults = DB::table('categories')->where('status','1')->where('slug',$request->slug)->orderBy('id', 'desc')->first();
        $catIds = [96, 97, 98, 99];
        if ($maincatresults) {
            $subcatresults = Category::whereNotIn('id', $catIds)->where('status','1')->where('parentid',$maincatresults->id)->orderBy(\DB::raw('-`sortorder`'), 'desc')->get();
            if ($maincatresults->parentid === null || $maincatresults->parentid === '' || (int) $maincatresults->parentid === 0) {
                $activemaincategoryid = (int) $maincatresults->id;
                $activesubcategoryid = 0;
            } else {
                $activemaincategoryid = (int) $maincatresults->parentid;
                $activesubcategoryid = (int) $maincatresults->id;
            }
            $activeindustryid = 0;
            if (count($subcatresults) > 0) {
                $subcatids = [];

                foreach ($subcatresults as $subcat) {
                    $subcatids[] = $subcat->id;
                }
                $productlist = Product::with('favorite')->whereIn('catids', $subcatids)->where('status', 1)->orderBy('order', 'desc')->paginate(12);
            } else {
                $productlist = Product::with('favorite')->where('catids', $maincatresults->id)->where('status', 1)->latest()->paginate(12);
            }
            foreach ($productlist as $product) {
                $product = $this->customerpricing($product);
            }
            return view('frontend.store',['productlist' => $productlist,'activemaincategoryid' => $activemaincategoryid,'activesubcategoryid' => $activesubcategoryid,'activeindustryid' => $activeindustryid]);
        } else {
            return response()->view('frontend.page404', [], 404);
        }
        $productlist = Product::latest()->where('status','1')->paginate(12);
        return view('frontend.store', compact('productlist'));
    }
    public function storeindustry(Request $request){
        $catIds = [96, 97, 98, 99];
        $mainappresults = DB::table('applications')->where('slug',$request->slug)->orderBy('id', 'desc')->first();
        if ($mainappresults) {
            $activemaincategoryid=0;
            $activesubcategoryid=0;
            $activeindustryid=$mainappresults->id;
            $categories = DB::table('categories')->where('status',1)->get();
            $categorylist = [];
            foreach($categories as $category){
                if($category->applications!='')
                {
                    $relatedapplication=explode(",",$category->applications);
                    if (in_array($mainappresults->id, $relatedapplication)){
                        if($category->parentid==null){
                            $subcatresults= DB::table('categories')->where('status','1')->where('parentid',$category->id)->orderBy(\DB::raw('-`sortorder`'), 'desc')->get();
                            $categorylist[] = $category->id;
                            if(count($subcatresults) > 0) {
                              $subcatids = [];
                              foreach($subcatresults as $subcat){
                                  $subcatids[] = $subcat->id;
                                  $categorylist[] = $subcat->id;
                                }
                            }
                        } else {
                            $categorylist[] = $category->id;
                        }
                    }
                }
            }

            $productlist = Product::with('favorite')
            ->whereNotIn('catids', $catIds)
            ->whereIn('products.catids', $categorylist)
            ->where('products.status', 1)
            ->orderBy('products.order', 'desc')
            ->paginate(12);
            foreach($productlist as $product){
                $product = $this->customerpricing($product);
            }

            return view('frontend.store',['productlist' => $productlist,'activemaincategoryid' => $activemaincategoryid,'activesubcategoryid' => $activesubcategoryid,'activeindustryid' => $activeindustryid, 'application' => $mainappresults]);
        } else {
            return response()->view('frontend.page404', [], 404);
        }

        //$productlist=Product::latest()->where('status','1')->paginate(12);
        //return view('frontend.store',compact('productlist'));
    }

    public function ajaxcontactrequest(Request $request){

        $rules = [
            'fullname' => 'required',
            'company' => 'nullable|string|max:255',
            'message' => 'required',
            'email' => 'required|email',
            'phoneno' => 'nullable|numeric',
        ];

        $messages = [
            'fullname.required' => 'Please enter your full name',
            'message.required' => 'Please enter your message',
        ];

        if (config('app.env') === 'production') {
            $rules['g-recaptcha-response'] = ['required', new RecaptchaRule()];
            $messages['g-recaptcha-response.required'] = 'Please complete the reCAPTCHA verification.';
        }

        $validation = Validator::make($request->all(), $rules, $messages);

        if ($validation->fails())  {
            $errorsmessage = '';
            $x = 1;
            foreach ($validation->messages()->getMessages() as $field_name => $messages) {
                if ($x == 1)
                    $errorsmessage = $messages[0]; // messages are retrieved (publicly)
                else
                    $errorsmessage = $errorsmessage . '<br>' . $messages[0]; // messages are retrieved (publicly)
                $x++;
            }

            return response()->json(['errors' => $errorsmessage]);
        }

        try {
            $details = [
                'fullname' => $request->fullname,
                'company' => $request->company,
                'email' => $request->email,
                'phoneno' => $request->phoneno,
                'comment' => $request->message,
            ];
            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'sales@cancard.com'));

            // Queue email to admin
            Notification::route('mail', $adminEmail)->notify(new ContactRequestNotification($details));
         } catch (Exception $ex) {
             \Log::error('Ajax contact request failed: ' . $ex->getMessage());
             return response()->json(['errors' => 'Something went wrong. Please try again']);
         }
        return response()->json(['success' => 'Request successfully submitted','redirecturl'=>route('thankyou')]);
    }


    //     $validateData=$request->validate(
    //         [
    //             'fullname' => 'required',
    //             'message' => 'required',
    //             'email' => 'required|email',
    //             'phoneno' => 'nullable|numeric',
    //         ],
    //         [
    //             'name.required'=>'Please enter your full name',
    //             'message.required'=>'Please your message',
    //         ]
    //     );
    //     try {
    //         $details=['fullname' => $request->fullname,
    //                 'email' => $request->email,
    //                 'phoneno' => $request->phoneno,
    //                 'comment' => $request->message,
    //              ];
    //             Mail::to(env('ADMIN_EMAIL'))->send(new \App\Mail\ContactMail($details));

    //     } catch (Exception $ex) {
    //         // Debug via $ex->getMessage();
    //         $messagetype="alerterror";
    //        $message="Something went wrong. Please try again";
    //       return redirect()->route('contactus')->with($messagetype, $message);
    //     }
    //     return redirect()->route('thankyou');
    // }
    public function contactrequest(ContactFormRequest $request)
    {
        $details = [
            'fullname' => $request->fullname,
            'company' => $request->company,
            'email' => $request->email,
            'phoneno' => $request->phoneno,
            'comment' => $request->message,
        ];

        try {
            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'sales@cancard.com'));
            $otherEmail = config('mail.other_email', env('OTHER_EMAIL', 'gmodak@cancard.com'));

            // Queue email to admin
            Notification::route('mail', $adminEmail)->notify(new ContactRequestNotification($details));
            // Queue email to other email if different
            if (!empty($otherEmail) && $otherEmail !== $adminEmail) {
                Notification::route('mail', $otherEmail)->notify(new ContactRequestNotification($details));
            }
            return redirect()->route('thankyou');
        } catch (\Exception $ex) {
            \Log::error('Contact form submission failed: ' . $ex->getMessage());
            return redirect()->route('contactus')->withErrors(['messages' => $ex->getMessage()]);
        }
    }

    public function blogContactRequest(BlogContactFormRequest $request, OtpService $otpService)
    {
        try {
            $otpService->verify($request->email, $request->otp, 'email');
        } catch (\Exception $ex) {
            return back()->withErrors(['otp' => $ex->getMessage()])->withInput();
        }

        // Clear the OTP after successful verification
        $cacheKey = 'otp_email_' . strtolower(trim($request->email));
        Cache::forget($cacheKey);

        $details = [
            'fullname' => $request->fullname,
            'email'    => $request->email,
            'phoneno'  => $request->phoneno,
            'comment'  => $request->message,
        ];

        try {
            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'sales@cancard.com'));

            // Queue email to admin
            Notification::route('mail', $adminEmail)->notify(new ContactRequestNotification($details));

            return redirect()->route('thankyou');
        } catch (\Exception $ex) {
            \Log::error('Blog contact form submission failed: ' . $ex->getMessage());
            return back()->withErrors(['messages' => $ex->getMessage()])->withInput();
        }
    }

    /**
     * Handle service support request submission
     *
     * @param ServiceSupportRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function servicesupport(ServiceSupportRequest $request)
    {
        $recaptchaResponse = $request->input('g-recaptcha-response');
        $recaptchaSecret = env('RECAPTCHA_SECRET_KEY');
        $recaptcha = $this->verifyRecaptcha($recaptchaResponse, $recaptchaSecret);

        if (!$recaptcha['success']) {
            return back()->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'])->withInput();
        }

        $productImagePath = null;
        if ($request->hasFile('product_image')) {
            $productImagePath = $request->file('product_image')->store('uploads/servicesupport', config('filesystems.default', 'public'));
        }

        $details = [
            'fullname' => $request->fullname,
            'company_name' => $request->company_name,
            'address' => $request->address,
            'product_name' => $request->product_name,
            'product_type' => $request->product_type,
            'issue' => $request->issue,
            'visit_date' => $request->visit_date,
            'service_type' => $request->service_type,
            'email' => $request->email,
            'phoneno' => $request->phoneno,
            'comment' => $request->message,
            'product_image_path' => $productImagePath,
        ];

        try {
            Notification::route('mail', config('mail.admin_email'))->notify(new ServiceSupportRequestNotification($details));
            Notification::route('mail', config('mail.other_email'))->notify(new ServiceSupportRequestNotification($details));
        } catch (\Exception $ex) {
            return redirect()->route('servicesupport')->with('alerterror', 'Something went wrong. Please try again.');
        }

        return redirect()->route('thankyou');
    }

private function verifyRecaptcha($recaptchaResponse, $recaptchaSecret)
{
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $recaptchaSecret,
        'response' => $recaptchaResponse
    ];

    $options = [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_RETURNTRANSFER => true
    ];

    $ch = curl_init();
    curl_setopt_array($ch, $options);
    $result = curl_exec($ch);
    curl_close($ch);

    return json_decode($result, true);
}
    public function customerpricing($product){
        if (Auth::check())
        {
            $userid = auth::user()->getId();
             $customerpricing=Customerpricing::where('customerid',$userid)->get();
            // print_r($customerpricing);exit;
            foreach($customerpricing as $customerprice){
                           if($customerprice->productid==$product->id){
                               $product->price=$customerprice->price;
                               $product->discountprice=$customerprice->discountprice;
                              // print_r($topproduct);
                               break;

                           }
            }
        }
         return $product;

    }

    public function industrydemo(){
         $mainappresults = DB::table('applications')->where('slug','industrial')->orderBy('id', 'desc')->first();
        if($mainappresults){
            $categories = DB::table('categories')->where('status',1)->get();
            $categorylist=array();
            foreach($categories as $category){
                if($category->applications!='')
                {
                    $relatedapplication=explode(",",$category->applications);
                    if (in_array($mainappresults->id, $relatedapplication)){
                        $categorylist[]=$category->id;
                    }
                }
            }
            $relatedcategories = DB::table('categories')->whereIn('id', $categorylist)->where('status', '=', 1)->get(['id','name','categoryimage','slug','shortdescription','categoryimagealttext']);

        }
        else{
            return response()->view('frontend.page404', [], 404);
        }
          //print_r($productlist);echo 'da';
         // exit;
        return view('frontend.pages.industry',['applicationdetail' => $mainappresults,'appcategories'=>$relatedcategories]);
        return view('frontend.pages.industry');
    }

    public function healthcaredemo(){
         $mainappresults = DB::table('applications')->where('slug','healthcare')->orderBy('id', 'desc')->first();
        if($mainappresults){
            $categories = DB::table('categories')->where('status',1)->get();
            $categorylist=array();
            foreach($categories as $category){
                if($category->applications!='')
                {
                    $relatedapplication=explode(",",$category->applications);
                    if (in_array($mainappresults->id, $relatedapplication)){
                        $categorylist[]=$category->id;
                    }
                }
            }
            $relatedcategories = DB::table('categories')->whereIn('id', $categorylist)->where('status', '=', 1)->get(['id','name','categoryimage','slug','shortdescription']);

        }
        else{
            return response()->view('frontend.page404', [], 404);
        }
          //print_r($productlist);echo 'da';
         // exit;
        return view('frontend.pages.healthcare',['applicationdetail' => $mainappresults,'appcategories'=>$relatedcategories]);
        return view('frontend.pages.industry');
    }

    public function elevate()
    {
        return view('frontend.pages.elevate');
    }

    public function ruralhealth()
    {
        return view('frontend.pages.ruralhealth');
    }

    public function storeRuralHealthDemo(RuralHealthDemoRequest $request)
    {
        try {
            $message = "Rural Health Demo Request Form. Company/Practice: " . $request->company_org . ", Message: " . $request->org_needs;
            $details = [
                'fullname' => $request->full_name,
                'email'    => $request->work_email,
                'phoneno'  => $request->phone_no,
                'comment'  => $message,
            ];
            Notification::route('mail', env('ADMIN_EMAIL'))->notify(new ContactRequestNotification($details));
        } catch (Exception $ex) {
            return response()->json(['errors' => 'Something went wrong. Please try again.']);
        }

        return response()->json(['success' => 'Request successfully submitted', 'redirecturl' => route('thankyou')]);
    }

    /**
     * E-store search: each whitespace-separated term must match product name, tags, or SKU (not descriptions).
     * Comma-separated tags in DB still match per-word searches.
     */
    private function applyEstoreTextSearchTokens(Builder $query, string $search): void
    {
        // Treat commas like spaces so "tag1,tag2" matches DB values such as "tag1, tag2".
        $normalized = trim(preg_replace('/[\s,]+/u', ' ', trim($search)));
        $tokens = preg_split('/\s+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY);
        if (count($tokens) === 0) {
            $query->whereRaw('0 = 1');

            return;
        }

        foreach ($tokens as $token) {
            $like = '%' . addcslashes($token, '%_\\') . '%';
            $query->where(function (Builder $q) use ($like) {
                $q->where('productname', 'LIKE', $like)
                    ->orWhere('producttags', 'LIKE', $like)
                    ->orWhere('productsku', 'LIKE', $like);
            });
        }
    }

    /**
     * Category names matching the search phrase (includes subcategories when a parent matches).
     *
     * @return int[]
     */
    private function estoreCategoryIdsMatchingName(string $phrase): array
    {
        if ($phrase === '') {
            return [];
        }

        $catids = [];
        $categoriessearch = Category::where('status', 1)
            ->where('name', 'LIKE', '%' . addcslashes($phrase, '%_\\') . '%')
            ->orderBy('name', 'ASC')
            ->select('id', 'parentid')
            ->get();

        foreach ($categoriessearch as $category) {
            if ($category->parentid === null) {
                $catids[] = (int) $category->id;
                $subcatIds = Category::where('parentid', $category->id)->pluck('id')->all();
                foreach ($subcatIds as $sid) {
                    $catids[] = (int) $sid;
                }
            } else {
                $catids[] = (int) $category->id;
            }
        }

        return array_values(array_unique($catids));
    }

    public function careboothLandingPage(Request $request)
    {
        if (!$request->isMethod('post')) {
            $usCountry = Country::where('iso_code', 'US')->first();
            $usProvinces = $usCountry
                ? $usCountry->provinces()->active()->orderBy('title')->get()
                : collect();

            return view('frontend.lp.carebooth-telehealth-booth', compact('usCountry', 'usProvinces'));
        }

        $validated = app(CareboothQuoteRequest::class)->validated();

        $commentLines = [
            'Source: CareBooth Telehealth Booth Landing Page (lp/carebooth-telehealth-booth)',
            'Organization Type: ' . $validated['organization_type'],
            'Country: United States',
            'State: ' . $validated['state'],
            'Number of Booths: ' . ($validated['booth_count'] ?? '1'),
        ];

        if (!empty(trim((string) ($validated['project_details'] ?? '')))) {
            $commentLines[] = '';
            $commentLines[] = 'Project Details:';
            $commentLines[] = trim($validated['project_details']);
        }

        $details = [
            'fullname' => $validated['fullname'],
            'company'  => $validated['organization_name'],
            'email'    => $validated['email'],
            'phoneno'  => $validated['phoneno'],
            'comment'  => implode("\n", $commentLines),
        ];

        try {
            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'sales@cancard.com'));
            $otherEmail = config('mail.other_email', env('OTHER_EMAIL', 'gmodak@cancard.com'));
            $seoEmail = config('mail.seo_email', env('SEO_EMAIL', 'amans@cancard.com'));
            $recipientEmails = array_unique(array_filter([
                $adminEmail,
                $otherEmail,
                $seoEmail,
            ]));

            foreach ($recipientEmails as $recipientEmail) {
                Notification::route('mail', $recipientEmail)->notify(new ContactRequestNotification($details));
            }

            return response()->json([
                'success'     => 'Thank you! Your CareBooth quote request has been submitted.',
                'redirecturl' => route('lp.thankyou'),
            ]);
        } catch (\Exception $ex) {
            Log::error('CareBooth landing page quote request failed: ' . $ex->getMessage());

            return response()->json([
                'message' => 'Something went wrong while submitting your request. Please try again or call 855-949-1110.',
            ], 500);
        }
    }

    public function Lpthankyou () {
        return view('frontend.lp.carebooth-thank-you');
    }



}
