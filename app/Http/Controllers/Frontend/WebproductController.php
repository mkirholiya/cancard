<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customerpricing;
use App\Models\Productoptions;
use App\Models\Application;
use DB;

class WebproductController extends Controller
{
    public function categorydetail(Request $request)
    {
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

    public function productdetail(Request $request)
    {
        $user = Auth::user();
          $productdetails = DB::table('products')->where('status','1')->where('slug',$request->slug)->orderBy('id', 'desc')->first();
          $productgallery=array();
          $relatedproducts=array();
        if($productdetails){
            //$subcatresults= DB::table('categories')->where('status','1')->where('parentid',$maincatresults->id)->orderBy('order', 'desc')->get();
          $productgallery = DB::table('productgalleries')->where('productid',$productdetails->id)->get();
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

        return view('frontend.productdetail',['applications' => $applications,'productdetails' => $productdetails,'productoptions' => $productoptions,'productgallery'=>$productgallery,'categorydetails'=>$categorydetails,'relatedproducts'=>$relatedproducts,'categories'=>$categories,'subcategories'=>$subcategories,'product_rating'=>$product_rating,'user_reviews'=>$user_reviews]);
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
