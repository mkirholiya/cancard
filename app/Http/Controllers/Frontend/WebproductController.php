<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Category;
use App\Http\Requests\Frontend\BrochureRequest as BrochureFormRequest;
use App\Models\Product;
use App\Models\Customerpricing;
use App\Models\Productoptions;
use App\Models\ProductAccessoryGroup;
use App\Models\Productgallery;
use Illuminate\Support\Facades\Storage;
use App\Models\Application;
use DB;
use Mail;
use App\Models\Admin;
use App\Models\BrochureRequest;
use App\Notifications\ProductBrochureUserNotification;
use App\Notifications\ProductBrochureAdminNotification;
use Illuminate\Support\Facades\Notification;

class WebproductController extends Controller
{
    public function categorydetail(Request $request)
    {
        $catIds = [96, 97, 98, 99];
        // redirect to new product page if category is metal-tags
        if ($request->slug == 'metal-tags') {
            $categorydetail = Category::where('status', '1')
                ->where('slug', 'metal-tags')
                ->first();
            // Base category IDs

            // Base query
            $query = Product::whereIn('catids', $catIds)->where('status', 1);

            $allProducts = $query->get();

            // Load favorite relationship for authenticated users
            if (Auth::check()) {
                $query->with(['favorite' => function($q) {
                    $q->where('user_id', Auth::id());
                }]);
            }

            // Dynamic search
            if ($request->filled('search')) {
                $query->where(function($q) use ($request) {
                    $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
                });
            }

            // Filter by category
            if ($request->filled('category')) {
                $categories = (array) $request->category; // ensure it's an array
                $query->whereIn('catids', $categories);
            }

            // Filter by shape
            if ($request->filled('shape')) {
                $shapes = (array) $request->shape;
                $query->whereIn('shape', $shapes);
            }

            // Filter by anodizing
            if ($request->filled('anodizing')) {
                $anodizings = (array) $request->anodizing;
                $query->whereIn('anodizing', $anodizings);
            }

            // Filter by holes
            if ($request->filled('holes')) {
                $holes = (array) $request->holes;
                $query->whereIn('holes', $holes);
            }

            // Filter by scoring
            if ($request->filled('scoring')) {
                $scorings = (array) $request->scoring;
                $query->whereIn('scoring', $scorings);
            }

            // Sorting
            $sortorder = $request->input('sortorder', 'created_at__desc');
            [$sortField, $sortDirection] = explode('__', $sortorder);
            $query->orderBy($sortField, $sortDirection);

            // Per page setting
            $perPage = $request->input('per_page', 12);
            if (!in_array($perPage, [12, 25, 50, 100])) {
                $perPage = 12;
            }

            // Clone query for filter options without pagination
            $filterQuery = clone $query;
            $allFilteredProducts = $filterQuery->get();

            // Paginate filtered products
            $products = $query->paginate($perPage);

            // Filter options
            // $filteredCategories = $allFilteredProducts->pluck('catids')->unique()->values();
            // $categories = Category::whereIn('id', $catIds)->get()->filter(function ($category) use ($filteredCategories) {
            //     return in_array($category->id, $filteredCategories->toArray());
            // });

            $categories = Category::whereIn('id', $catIds)->get();
            $shapes = $allProducts->pluck('shape')->unique()->values();
            $anodizing = $allProducts->pluck('anodizing')->unique()->values();
            $holes = $allProducts->pluck('holes')->unique()->values();
            $scoring = $allProducts->pluck('scoring')->unique()->values();

            // Calculate product counts for each filter option
            $categoryCounts = [];
            foreach ($categories as $category) {
                $count = $allFilteredProducts->where('catids', $category->id)->count();
                $categoryCounts[$category->id] = $count;
            }

            $shapeCounts = [];
            foreach ($shapes as $shape) {
                if (!empty($shape)) {
                    $count = $allFilteredProducts->where('shape', $shape)->count();
                    $shapeCounts[$shape] = $count;
                }
            }

            $anodizingCounts = [];
            foreach ($anodizing as $anodizingOption) {
                if (!empty($anodizingOption)) {
                    $count = $allFilteredProducts->where('anodizing', $anodizingOption)->count();
                    $anodizingCounts[$anodizingOption] = $count;
                }
            }

            $holeCounts = [];
            foreach ($holes as $hole) {
                if (!empty($hole)) {
                    $count = $allFilteredProducts->where('holes', $hole)->count();
                    $holeCounts[$hole] = $count;
                }
            }

            $scoringCounts = [];
            foreach ($scoring as $scoringOption) {
                if (!empty($scoringOption)) {
                    $count = $allFilteredProducts->where('scoring', $scoringOption)->count();
                    $scoringCounts[$scoringOption] = $count;
                }
            }

            $allFilters = [
                'categories' => $allProducts->pluck('catids')->unique()->filter()->toArray(),
                'shapes' => $allProducts->pluck('shape')->unique()->filter()->toArray(),
                'anodizing' => $allProducts->pluck('anodizing')->unique()->filter()->toArray(),
                'holes' => $allProducts->pluck('holes')->unique()->filter()->toArray(),
                'scoring' => $allProducts->pluck('scoring')->unique()->filter()->toArray(),
            ];

            // AJAX response
            if ($request->ajax()) {
                $html = view('partials.frontend.metaltags', compact(
                    'products',
                    'categories',
                    'shapes',
                    'anodizing',
                    'holes',
                    'scoring',
                    'sortorder',
                    'allFilters',
                    'perPage',
                    'categoryCounts',
                    'shapeCounts',
                    'anodizingCounts',
                    'holeCounts',
                    'scoringCounts'
                ))->render();

                return response()->json([
                    'success' => true,
                    'html' => $html,
                    'total_products' => $products->total()
                ]);
            }

            return view('frontend.subcategorydetailnew', compact(
                'products',
                'categories',
                'shapes',
                'anodizing',
                'holes',
                'scoring',
                'sortorder',
                'allFilters',
                'perPage',
                'categoryCounts',
                'shapeCounts',
                'anodizingCounts',
                'holeCounts',
                'scoringCounts',
                'categorydetail'
            ));
        }

        $categorydetail = Category::where('status', '1')
            ->where('slug', $request->slug)
            ->orderBy('id', 'desc')
            ->with('faqs', function ($q) {
                $q->where('status', 'active')->orderBy('id', 'asc');
            })
            ->firstOrFail();

        // Load FAQs for this category
        $categoryFaqs = $categorydetail->faqs;

        $subcategorylist = Category::where('status', '1')
            ->where('parentid', $categorydetail->id)
            ->orderBy('sortorder')
            ->get();

        if (count($subcategorylist) > 0) {
            $subcatids = [];

            foreach ($subcategorylist as $subcat) {
                $subcatids[] = $subcat->id;
            }

            $productlist = Product::whereIn('products.catids', $subcatids)
                ->where('products.status', 1)
                ->orderBy('products.order', 'desc')
                ->get();

            foreach ($productlist as $product) {
                $product = $this->customerpricing($product);
            }

            $subcategories = Category::where('status', '1')
                ->whereNotNull('parentid')
                ->get();

            return view('frontend.categorydetail', compact('subcategorylist', 'categorydetail', 'subcategories', 'categoryFaqs'));
        } else {

            $productlist = product::where('catids', $categorydetail->id)
                ->where('products.status', 1)
                ->orderBy('products.id', 'desc')
                ->paginate(24);

            foreach ($productlist as $product) {
                $product = $this->customerpricing($product);
            }

            $subcategories = Category::where('status', '1')
                ->whereNotNull('parentid')
                ->get();
            return view('frontend.subcategorydetail', compact('productlist', 'subcategorylist', 'categorydetail', 'subcategories', 'categoryFaqs'));
        }
    }

    public function productdetails(Request $request) {
        $productdetails = Product::orderBy('id', 'desc')->where('slug', $request->slug)->first();

        if (!$productdetails) {
            return response()->view('frontend.page404', [], 404);
        }

        $accessoryGroups = $this->accessoryGroupsForProduct($productdetails->id);
        $productgallery = Productgallery::where('productid', $productdetails->id)->orderBy('id')->get();
        $accessoryGalleryPriority = $this->resolvedAccessoryGalleryPriorityForFrontend($productdetails, $accessoryGroups);
        $productGalleryAccessoryMeta = $this->buildProductGalleryAccessoryMeta($productgallery);

        return view('frontend.productdetails', [
            'productdetails' => $productdetails,
            'accessoryGroups' => $accessoryGroups,
            'productgallery' => $productgallery,
            'accessoryGalleryPriority' => $accessoryGalleryPriority,
            'productGalleryAccessoryMeta' => $productGalleryAccessoryMeta,
        ]);
    }

    public function productdetail(Request $request)
    {
        $catIds = [96, 97, 98, 99];
        $user = Auth::user();

        // Base query with favorite relationship
        $query = Product::where('status','1');

        // Load favorite relationship for authenticated users
        if (Auth::check()) {
            $query->with(['favorite' => function($q) {
                $q->where('user_id', Auth::id());
            }]);
        }

        $productdetails = $query->where('slug',$request->slug)->orderBy('id', 'desc')->first();
          $productgallery=array();
          $relatedproducts=array();
        if($productdetails){
            //$subcatresults= DB::table('categories')->where('status','1')->where('parentid',$maincatresults->id)->orderBy('order', 'desc')->get();
          $productgallery = Productgallery::where('productid', $productdetails->id)->orderBy('id')->get();
          $categorydetails = DB::table('categories')->where('id',$productdetails->catids)->first();
          //$relatedproducts = DB::table('products')->where('status','1')->where('catids',$productdetails->catids)->where('id','!=',$productdetails->id)->get();

            if($productdetails->rplist!='')
            {
                $relatedproductlist=explode(",",$productdetails->rplist);
                $relatedproducts = DB::table('products')->whereIn('id', $relatedproductlist)->where('status', '=', 1)->get(['id','productname','productimage','slug','productimagealttext','metatitle']);
            }
          $productoptions=Productoptions::where('productid', $productdetails->id)->get();

        } else{
            return response()->view('frontend.page404', [], 404);
        }
          //print_r($productlist);echo 'da';
         // exit;
        $categories=Category::where('status', '1')->where('parentid', null)->get();
        $subcategories=Category::where('status', '1')->where('parentid','!=', null)->get();
        $applications=Application::latest()->get();
        $productdetails=$this->customerpricing($productdetails);

        $user_reviews = DB::table('user_reviews')
            ->join('users','users.id','=','user_reviews.user_id')
            ->where('product_id',$productdetails->id)
            ->where('user_reviews.status','Active')
            ->orderBy('id','desc')
            ->get(['users.name','users.lname','users.email','users.phoneno','user_reviews.*'])->toArray();

        $product_rating = '';
        if(!empty($user_reviews) && count($user_reviews) > 0){
          $sum = 0;
          foreach ($user_reviews as $key => $review) {
            $sum = $review->star_rating + $sum;
          }
          $product_rating =  ($sum*5)/(count($user_reviews)*5);
        }
        $accessoryGroups = $this->accessoryGroupsForProduct($productdetails->id);
        $accessoryGalleryPriority = $this->resolvedAccessoryGalleryPriorityForFrontend($productdetails, $accessoryGroups);
        $productGalleryAccessoryMeta = $this->buildProductGalleryAccessoryMeta($productgallery);

        if (in_array($productdetails->catids, $catIds)) {
            return view('frontend.productdetails', [
                'applications' => $applications,
                'productdetails' => $productdetails,
                'productoptions' => $productoptions,
                'productgallery' => $productgallery,
                'categorydetails' => $categorydetails,
                'relatedproducts' => $relatedproducts,
                'categories' => $categories,
                'subcategories' => $subcategories,
                'product_rating' => $product_rating,
                'user_reviews' => $user_reviews,
                'accessoryGroups' => $accessoryGroups,
                'accessoryGalleryPriority' => $accessoryGalleryPriority,
                'productGalleryAccessoryMeta' => $productGalleryAccessoryMeta,
            ]);
        }

        return view('frontend.productdetail', [
            'applications' => $applications,
            'productdetails' => $productdetails,
            'productoptions' => $productoptions,
            'productgallery' => $productgallery,
            'categorydetails' => $categorydetails,
            'relatedproducts' => $relatedproducts,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'product_rating' => $product_rating,
            'user_reviews' => $user_reviews,
            'accessoryGroups' => $accessoryGroups,
            'accessoryGalleryPriority' => $accessoryGalleryPriority,
            'productGalleryAccessoryMeta' => $productGalleryAccessoryMeta,
        ]);
    }

    /**
     * Accessory groups that have at least one purchasable item.
     */
    protected function accessoryGroupsForProduct(int $productId)
    {
        return ProductAccessoryGroup::where('product_id', $productId)
            ->with(['items' => function ($q) {
                $q->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get()
            ->filter(function ($g) {
                return $g->items->count() > 0;
            })
            ->values();
    }

    /**
     * Accessory group names: highest priority first (for tag-based gallery fallback).
     */
    protected function resolvedAccessoryGalleryPriorityForFrontend(Product $product, $accessoryGroups): array
    {
        $groupNames = collect($accessoryGroups)->pluck('name')->map(function ($n) {
            return trim((string) $n);
        })->filter()->values()->all();

        if (count($groupNames) === 0) {
            return [];
        }

        $seen = [];
        $out = [];
        $saved = $product->accessory_gallery_priority;
        if (is_array($saved)) {
            foreach ($saved as $name) {
                $needle = trim((string) $name);
                if ($needle === '') {
                    continue;
                }
                foreach ($groupNames as $g) {
                    if (strcasecmp($g, $needle) === 0 && !in_array($g, $seen, true)) {
                        $out[] = $g;
                        $seen[] = $g;
                        break;
                    }
                }
            }
        }
        foreach ($groupNames as $g) {
            if (!in_array($g, $seen, true)) {
                $out[] = $g;
            }
        }

        return $out;
    }

    /**
     * Gallery rows with file on disk, for storefront tag matching (slide order = array order).
     */
    protected function buildProductGalleryAccessoryMeta($productgallery): array
    {
        $diskName = config('filesystems.default', 'public');
        $disk = Storage::disk($diskName);
        $publicDisk = Storage::disk('public');
        $out = [];
        foreach ($productgallery as $row) {
            if (!$row->imagename) {
                continue;
            }
            $relative = ltrim((string) $row->imagename, '/');
            $path = 'uploads/product/' . $relative;
            $onDefault = $disk->exists($path);
            $onPublic = $publicDisk->exists($path);
            if (!$onDefault && !$onPublic) {
                continue;
            }
            $tags = is_array($row->accessory_tags) ? $row->accessory_tags : [];
            $url = $onPublic ? $publicDisk->url($path) : $disk->url($path);
            $out[] = [
                'id' => (int) $row->id,
                'tags' => $tags,
                'img_src' => $url,
                'img_zoom' => $url,
            ];
        }

        return $out;
    }

    public function sendBrochure(BrochureFormRequest $request)
    {
        $product = Product::findOrFail($request->product_id);
        $brochureFile = ($request->lang == 'en') ? $product->englishbrochure : $product->frenchbrochure;

        if (!$brochureFile) {
            return response()->json(['success' => false, 'message' => 'Brochure not found.'], 404);
        }

        $path = 'uploads/product/brochure/' . $request->lang . '/' . $brochureFile;
        if (!Storage::disk()->exists($path)) {
            return response()->json(['success' => false, 'message' => 'File does not exist on server.'], 404);
        }

        // Save to database
        try {
            $brochureRequest = BrochureRequest::create([
                'product_id' => $product->id,
                'name' => $request->name,
                'email' => $request->email,
                'contact_no' => $request->contact_no,
                'company_name' => $request->company_name,
                'lang' => $request->lang,
            ]);

            // Data for notifications
            $notificationData = [
                'product_id' => $product->id,
                'product_name' => $product->productname,
                'product_slug' => $product->slug,
                'name' => $request->name,
                'email' => $request->email,
                'contact_no' => $request->contact_no,
                'company_name' => $request->company_name,
                'lang' => $request->lang,
            ];

            // Notify user via email
            Notification::route('mail', $request->email)->notify(new ProductBrochureUserNotification(
                $product,
                $request->name,
                $request->lang,
                $path
            ));

            // Notify admins (database only for all admins)
            $admins = Admin::all();
            Notification::send($admins, new ProductBrochureAdminNotification($notificationData));

            // Notify specific admin email (mail only)
            $adminEmail = config('mail.admin_email');
            Notification::route('mail', $adminEmail)->notify(new ProductBrochureAdminNotification($notificationData));

        } catch (\Exception $e) {
            \Log::error('Brochure Request Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to process request: ' . $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'message' => 'Brochure has been sent to your email.']);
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
}
