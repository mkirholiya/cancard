<?php

namespace App\Http\Controllers\Backend;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Backend\ProductRequest;
use App\Models\Vendor;
use App\Models\Application;
use App\Models\Category;
use App\Models\Product;
use App\Models\Productoptions;
use App\Models\Productgallery;
use App\Models\ProductAccessoryGroup;
use App\Models\ProductAccessoryItem;
use DB;
use Validator;
use Image;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.products.index', ['only' => ['productlist', 'index']]);
        $this->middleware('permission:admin.products.show', ['only' => ['editproduct']]);
        $this->middleware('permission:admin.products.create', ['only' => ['addproduct']]);
        $this->middleware('permission:admin.products.edit', ['only' => ['updateproduct']]);
        $this->middleware('permission:admin.products.delete', ['only' => ['deleteproduct']]);
        $this->middleware('permission:admin.products.export', ['only' => ['exportproducts']]);
        $this->middleware('permission:admin.products.import', ['only' => ['productpricingimport','productpricingimportprocess']]);
    }

    public function productlist(Request $request)
    {
        if ($request->ajax()) {

            $query = Product::with(['category:id,name'])->orderBy('id', 'desc');

            // search
            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('productname', 'like', "%$search%")
                    ->orWhere('slug', 'like', "%$search%")
                    ->orWhere('price', 'like', "%$search%");
                });
            }

            // status filter
            if ($request->has('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }

            // start date
            if ($request->has('start_date') && !empty($request->start_date)) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            // end date
            if ($request->has('end_date') && !empty($request->end_date)) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            if ($request->has('subcategory') && $request->subcategory !== 'all' && $request->subcategory !== null) {
                $query->where('catids', $request->subcategory);
            } elseif ($request->has('category') && $request->category !== 'all' && $request->category !== null) {
                $query->where('catids', $request->category);
            }

            $totalRecords = $query->count();

            // ordering (keep same structure)
            $orderColIndex = $request->order[0]['column'] ?? 0;
            $orderDir = $request->order[0]['dir'] ?? 'desc';

            $columns = ['productname', 'slug', 'price', 'category', 'created_at'];

            $orderColumn = $columns[$orderColIndex] ?? 'created_at';

            // fetch data
            $products = $query->orderBy($orderColumn, $orderDir)
                ->skip($request->start ?? 0)
                ->take($request->length ?? 10)
                ->get();

            // map data
            $data = $products->map(function ($product) {
                return [
                    'productname' => $product->productname,
                    'slug'        => $product->slug,
                    'price'       => $product->price,
                    'category'    => $product->category ? $product->category->name : '-',
                    'created_at'  => formatDate($product->created_at),
                    'actions' =>
                        '<div class="d-flex gap-2">' .
                            '<a href="' . route('productdetail', $product->slug) . '" class="btn btn-info btn-sm waves-effect waves-light" target="_blank">
                                <i class="mdi mdi-eye"></i>
                            </a>' .
                        (auth()->user()->can('admin.products.edit')
                            ? '<a href="' . route('editproduct', $product->id) . '" class="btn btn-primary btn-sm waves-effect waves-light">
                                <i class="mdi mdi-pencil"></i>
                            </a>'
                            : '') .

                        (auth()->user()->can('admin.products.delete')
                            ? '<button type="button" data-id="' . $product->id . '" class="btn btn-danger btn-sm waves-effect waves-light deleteaction">
                                <i class="mdi mdi-delete"></i>
                            </button>'
                            : '') .

                        '</div>',
                ];
            });

            return response()->json([
                'success' => true,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data,
            ]);
        }

        $categories = Category::whereNull('parentid')->select('name', 'id')->get();

        return view('backend.product.productlist', compact('categories'));
    }


    public function addproduct(){
        $allproducts=Product::latest()->get();
        $categories=Category::latest()->get();
        $vendors=Vendor::latest()->get();
        $applications=Application::latest()->get();
        $productgallery = collect();
        $accessoryGroups = collect();

        return view('backend.product.addproduct',compact('allproducts','categories','vendors','applications','productgallery','accessoryGroups'));
    }
    public function storeproduct(ProductRequest $request){
        $istopproduct=0;
        $storageDisk = config('filesystems.default', 'public');

        if($request->istopproduct=='on')
            $istopproduct=1;

        $productimageName='';
        if($request->hasFile('productimage')) {
            $productimageName = 'pi'.hexdec(uniqid()).'.'.request()->productimage->getClientOriginalExtension();
            $request->productimage->storeAs('uploads/product',$productimageName,config('filesystems.default', 'public'));
            $destinationPath = storage_path('app/public/uploads/product-thumbnail');
                $img = Image::make($request->productimage->path());
                $img->resize(500, 500, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($destinationPath.'/'.$productimageName, 90);
               // $destinationPath = public_path('/images');
              //  $image->move($destinationPath, $productimageName);
            //$request->productimage->storeAs('uploads/product-thumbnail',$productimageName,'public');
        }
        $englishbrochureName = '';
        if ($request->hasFile('englishbrochure')) {
            $englishbrochureName = hexdec(uniqid()).'.'.$request->englishbrochure->getClientOriginalExtension();
            $request->englishbrochure->storeAs('uploads/product/brochure/en', $englishbrochureName, $storageDisk);
        }
        $frenchbrochureName = '';
        if ($request->hasFile('frenchbrochure')) {
            $frenchbrochureName = hexdec(uniqid()).'.'.$request->frenchbrochure->getClientOriginalExtension();
            $request->frenchbrochure->storeAs('uploads/product/brochure/fr', $frenchbrochureName, $storageDisk);
        }
        $relatedproductlist='';
        if(isset($request['rplist'])){
            $relatedproductlist=implode(",",$request['rplist']);
        }
        $applications='';
        if(isset($request['applications'])){
            $applications=implode(",",$request['applications']);
        }
        $unitMultRaw = $request->input('unit_multiplier');
        $unitMultiplier = ($unitMultRaw === null || $unitMultRaw === '') ? 1.0 : (float) $unitMultRaw;
        $unitMultiplier = max(0.0001, min(999999.0, $unitMultiplier));

        $newproductid =Product::insertGetId([
          'productname'    => $request->productname,
          'slug'           => $request->slug,
          'price'          => $request->price,
          'status'         => $request->status,
          'productsku'     => $request->productsku,
          'productqty'     => $request->productqty,
          'stock_quantity' => is_numeric($request->stock_quantity) ? (int) $request->stock_quantity : null,
          'unit_multiplier' => $unitMultiplier,
          'qty_discount_tiers' => ($qtyTiers = $this->normalizeQtyDiscountTiersForStorage($request)) !== null
              ? json_encode($qtyTiers)
              : null,
          'allow_backorders' => $request->boolean('allow_backorders', true),
          'discountprice'  => $request->discountprice,
          'hideprice'      => $request->input('hideprice', 0),
          'rplist'         => $relatedproductlist,
          'applications'   => $applications,
          'vendorid'       => $request->vendorid,
          'producttags'    => $request->producttags,
          'longdescription'=> $request->longdescription,
          'shortdescription'=>$request->shortdescription,
          'productimage'   => $productimageName,
          'productimagealttext' => $request->productimagealttext,
          'catids'         => $request->catids,
          'order'          => $request->order,
          'istopproduct'   => $istopproduct,
          'metatitle'      => $request->metatitle,
          'metakeywords'   => $request->metakeywords,
          'metadescription'=> $request->metadescription,
          'sourcelink'     => $request->sourcelink,
          'englishbrochure'=> $englishbrochureName,
          'frenchbrochure' => $frenchbrochureName,
          'manual_json_ld' => $request->manual_json_ld,
          'weight'         => $request->weight,
          'weight_unit'    => $request->weight_unit,
          'length'         => $request->length,
          'width'          => $request->width,
          'height'         => $request->height,
          'size_unit'      => $request->size_unit
        ]);

        if ($request->hasFile('productgallery')) {
            foreach ($request->file('productgallery') as $file) {
                $galleryImageName = 'pi'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
                $file->storeAs('uploads/product', $galleryImageName, config('filesystems.default', 'public'));
                Productgallery::create([
                    'productid' => $newproductid,
                    'imagename' => $galleryImageName,
                ]);
            }
        }

        if(isset($request['add_option_name'])){
            foreach ($request['add_option_name'] as $key =>$value) {
                Productoptions::insert([
                'productid'=>$newproductid,
                'optionname'=>$value,
                'price'=>$request['add_option_price'][$key] ? $request['add_option_price'][$key] : 0,
                'discountprice'=>$request['add_option_discountprice'][$key] ?? 0,
                'option_description'=>$request['add_option_description'][$key] ?? null,
              ]);
            }
        }
        $this->syncProductAccessories($newproductid, $request);
        $this->syncProductAccessoryGalleryPriority($newproductid, $request);
        $this->syncGalleryAccessoryTags($newproductid, $request);
        $message = 'Product added successfully';

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('allproduct'),
            ]);
        }

        return redirect()->route('allproduct')->with([
            'message' => $message,
            'alert-type' => 'success',
        ]);
    }
    public function updateproduct(ProductRequest $request){
        $productid=$request->id;
        $storageDisk = config('filesystems.default', 'public');
        $oldimage=$request->oldimage;
        $oldEbrochure=$request->oldenglishbrochure;
        $oldFbrochure=$request->oldfrenchbrochure;
        $istopproduct=0;
        if($request->istopproduct=='on')
            $istopproduct=1;

        $productimageName=$oldimage;
         if($request->hasFile('productimage')) {
             Storage::disk()->delete('/uploads/product/' . $oldimage);
            $productimageName = 'pi'.hexdec(uniqid()).'.'.request()->productimage->getClientOriginalExtension();
            $request->productimage->storeAs('uploads/product',$productimageName,config('filesystems.default', 'public'));
             $destinationPath = storage_path('app/public/uploads/product-thumbnail');
                $img = Image::make($request->productimage->path());
                $img->resize(500, 500, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($destinationPath.'/'.$productimageName, 90);
        }
        $englishbrochureName = $oldEbrochure;
        if ($request->hasFile('englishbrochure')) {
            $keepEnglishName = $request->boolean('replace_englishbrochure')
                && is_string($oldEbrochure)
                && $oldEbrochure !== '';

            if ($keepEnglishName) {
                $request->englishbrochure->storeAs('uploads/product/brochure/en', $oldEbrochure, $storageDisk);
                $englishbrochureName = $oldEbrochure;
            } else {
                if ($oldEbrochure) {
                    Storage::disk()->delete('/uploads/product/brochure/en/' . $oldEbrochure);
                }
                $englishbrochureName = hexdec(uniqid()) . '.' . $request->englishbrochure->getClientOriginalExtension();
                $request->englishbrochure->storeAs('uploads/product/brochure/en', $englishbrochureName, $storageDisk);
            }
        }
        $frenchbrochureName = $oldFbrochure;
        if ($request->hasFile('frenchbrochure')) {
            $keepFrenchName = $request->boolean('replace_frenchbrochure')
                && is_string($oldFbrochure)
                && $oldFbrochure !== '';

            if ($keepFrenchName) {
                $request->frenchbrochure->storeAs('uploads/product/brochure/fr', $oldFbrochure, $storageDisk);
                $frenchbrochureName = $oldFbrochure;
            } else {
                if ($oldFbrochure) {
                    Storage::disk()->delete('/uploads/product/brochure/fr/' . $oldFbrochure);
                }
                $frenchbrochureName = hexdec(uniqid()) . '.' . $request->frenchbrochure->getClientOriginalExtension();
                $request->frenchbrochure->storeAs('uploads/product/brochure/fr', $frenchbrochureName, $storageDisk);
            }
        }
        $relatedproductlist='';
        if(isset($request['rplist'])){
            $relatedproductlist=implode(",",$request['rplist']);
        }
        $applications='';
        if(isset($request['applications'])){
            $applications=implode(",",$request['applications']);
        }
        if(isset($request['option_name'])){
            foreach ($request['option_name'] as $key =>$value) {
                Productoptions::findorfail($key)->update([
                'optionname'=>$value,
                'price'=>$request['option_price'][$key] ?? 0,
                'discountprice'=>$request['option_discountprice'][$key] ?? 0,
                'option_description'=>$request['option_description'][$key] ?? null,
              ]);
            }
        }
        if(isset($request['add_option_name'])){
            foreach ($request['add_option_name'] as $key =>$value) {
                Productoptions::insert([
                'productid'=>$productid,
                'optionname'=>$value,
                'price'=>$request['add_option_price'][$key] ?? 0,
                'discountprice'=>$request['add_option_discountprice'][$key] ?? 0,
                'option_description'=>$request['add_option_description'][$key] ?? null,
              ]);
            }
        }
        $unitMultRaw = $request->input('unit_multiplier');
        $unitMultiplier = ($unitMultRaw === null || $unitMultRaw === '') ? 1.0 : (float) $unitMultRaw;
        $unitMultiplier = max(0.0001, min(999999.0, $unitMultiplier));

        $updatePayload = [
          'productname'    => $request->productname,
          'slug'           => $request->slug,
          'price'          => $request->price,
          'status'         => $request->status,
          'productsku'     => $request->productsku,
          'productqty'     => $request->productqty,
          'stock_quantity' => is_numeric($request->stock_quantity) ? (int) $request->stock_quantity : null,
          'allow_backorders' => $request->boolean('allow_backorders'),
          'discountprice'  => $request->discountprice,
          'rplist'         => $relatedproductlist,
          'applications'   => $applications,
          'vendorid'=>$request->vendorid,
          'producttags'=>$request->producttags,
          'longdescription'=>$request->longdescription,
          'shortdescription'=>$request->shortdescription,
          'productimage'=>$productimageName,
          'productimagealttext'=>$request->productimagealttext,
          'catids'=>$request->catids,
          'order'=>$request->order,
          'metatitle'=>$request->metatitle,
          'metakeywords'=>$request->metakeywords,
          'metadescription'=>$request->metadescription,
          'sourcelink'=>$request->sourcelink,
          'englishbrochure'=>$englishbrochureName,
          'frenchbrochure'=>$frenchbrochureName,
          'istopproduct'=>$istopproduct,
          'hideprice'=>$request->hideprice,
          'manual_json_ld'=>$request->manual_json_ld,
          'weight'=>$request->weight,
          'weight_unit'=>$request->weight_unit,
          'length'=>$request->length,
          'width'=>$request->width,
          'height'=>$request->height,
          'size_unit'=>$request->size_unit,
          'unit_multiplier' => $unitMultiplier,
          'qty_discount_tiers' => $this->normalizeQtyDiscountTiersForStorage($request),
        ];

        Product::findorfail($productid)->update($updatePayload);


      if(isset($request['removeimages'])){
                       //     Storage::disk()->delete('/uploads/product/' . $oldimage);
            $removeimageids = $request['removeimages'];
            foreach($removeimageids as $removeimageid){
                $rimage= Productgallery::findorfail($removeimageid);
                $productImage= $rimage->imagename;
                Storage::disk()->delete('/uploads/product/' . $productImage);
                Productgallery::findorfail($removeimageid)->delete();
                //File::delete($filename);
            }
         }

        if($request->hasFile('productgallery')) {
            $files = $request->file('productgallery');
            $i = 0;
            foreach ($files as $file) {
                $productimageName = 'pi'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
                $file->storeAs('uploads/product',$productimageName,config('filesystems.default', 'public'));
                Productgallery::create([
                    'productid' => $productid,
                    'imagename' => $productimageName,
                ]);
                $i ++;
            }
        }
        $this->syncProductAccessories($productid, $request);
        $this->syncProductAccessoryGalleryPriority($productid, $request);
        $this->syncGalleryAccessoryTags($productid, $request);
        $message = 'Product updated successfully';

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('editproduct', $productid),
            ]);
        }

        return redirect()->back()->with([
            'message' => $message,
            'alert-type' => 'success',
        ]);
        //return redirect()->route('allproducts')->with($notification);
    }
    public function deleteproduct($id){
        $product= Product::findorfail($id);
        $storageDisk = config('filesystems.default', 'public');
        Storage::disk()->delete('/uploads/product/' . $product->productimage);
        Storage::disk()->delete('/uploads/product-thumbnail/' . $product->productimage);
        Storage::disk()->delete('/uploads/product/brochure/fr/' . $product->frenchbrochure);
        Storage::disk()->delete('/uploads/product/brochure/en/' . $product->englishbrochure);
        Product::findorfail($id)->delete();
        Productoptions::where('productid', $id)->delete();
        $notification = array(
          'message'=> 'Product deleted sucessfully',
           'alert-type' =>'success'
        );

        return response()->json(['success' => true, 'message' => 'Product deleted sucessfully']);

        // return redirect()->back()->with($notification);
        //return redirect()->route('allproducts')->with($notification);
    }
    public function editproduct($id){
        $product= Product::findorfail($id);
        $allproducts= Product::where('id', '!=', $id)->get();
        $categories=Category::latest()->get();
        $vendors=Vendor::latest()->get();
        $applications=Application::latest()->get();
        $productgallery=Productgallery::where('productid',$id)->get();
        $productoptions=Productoptions::where('productid',$id)->get();
        $accessoryGroups = ProductAccessoryGroup::where('product_id', $id)
            ->with(['items' => function ($q) {
                $q->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('backend.product.editproduct', compact('product', 'allproducts', 'categories', 'vendors', 'applications', 'productgallery', 'productoptions', 'accessoryGroups'));
    }
    public function checkproductslug(Request $request)
    {
        //$slug = str_slug($request->title);
        $slug = SlugService::createSlug(Product::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

     public function exportproducts(){
        $products=Product::get();
        $categories = DB::table('categories')->get();
        $categorylist=array();
        foreach($categories as $category){
                            $categorylist[$category->id]=$category->name;
        }

        $fileName = 'Products.csv';

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('id','productname', 'slug', 'productsku','category','price','discountprice','shortdescription','longdescription','istopproduct','sourcelink', 'status','metatitle', 'metakeywords','metadescription');

        $callback = function() use($products,$categorylist, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($products as $product) {


                 $row['id']  = $product->id;
                 $row['productname']  = $product->productname;
                $row['slug']    = url('/').'/'.$product->slug;
                $row['productsku']    = $product->productsku;
                if($product->catids!=''){
                $row['category']    = $categorylist[$product->catids];
                }else{
                    $row['category']    = '';
                }
                $row['price']    = $product->price;
                $row['discountprice']    = $product->discountprice;
                $row['shortdescription']    = $product->shortdescription;
                $row['longdescription']    = $product->longdescription;
                $row['istopproduct']    = $product->istopproduct;
                $row['sourcelink']    = $product->sourcelink;
                $row['status']  = $product->status;
                $row['metatitle']    = $product->metatitle;
                $row['metakeywords']  = $product->metakeywords;
                $row['metadescription']  = $product->metadescription;

                fputcsv($file, array($row['id'],$row['productname'], $row['slug'], $row['productsku'], $row['category'], $row['price'],$row['discountprice'], $row['shortdescription'], $row['longdescription'], $row['istopproduct'], $row['sourcelink'],$row['status'], $row['metatitle'], $row['metakeywords'],$row['metadescription']));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
        //return view('backend.product.productlist',compact('products'));
    }

    function csvToArray($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename))
            return false;

        $header = null;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header)
                    $header = $row;
                else
                    $data[] = array_combine($header, $row);
            }
            fclose($handle);
        }

        return $data;
    }

    public function productpricingimport(){
        return view('backend.product.importproductprice');
    }
    public function productpricingimportprocess(Request $request)
    {
        //$file = public_path('file/test.csv');
        $this->validate(request(), [
            'productpricingcsv' => ['required',function ($attribute, $value, $fail) {
                if (!in_array($value->getClientOriginalExtension(), ['csv'])) {
                    $fail('Incorrect File Format.');
                }
            }]
        ]);

       $file = $request->file('productpricingcsv');
        $filename = 'cif'.hexdec(uniqid()).'.'.request()->productpricingcsv->getClientOriginalExtension();
         $request->productpricingcsv->storeAs('uploads/files',$filename,config('filesystems.default', 'public'));
         $exists = Storage::disk()->exists('/uploads/files/'.$filename);
                $currentfile = Storage::disk()->path('/uploads/files/'.$filename);

         if (!$exists)
             return redirect()->back()->withErrors(['msg' => 'Something went wrong please try again']);
           // return false;

        $header = null;
        $customerArr = array();
        $delimiter=',';
        if (($handle = fopen($currentfile, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header)
                    $header = $row;
                else
                    $customerArr[] = array_combine($header, $row);
            }
            fclose($handle);
        }


        $data = [];
        $invalidrows = [];
        for ($i = 0; $i < count($customerArr); $i ++)
        {
            if(!array_key_exists("price",$customerArr[0])){
             return redirect()->back()->withErrors(['msg' => 'Price column missing']);
         }
            //$users = User::where('email', '=', $customerArr[$i]['Email'])->first();
            $product= DB::table('products')->where('id', '=', $customerArr[$i]['id'])->first();
            if ($product) {
                $validator = Validator::make ($customerArr[$i], [
                    'price'=>'required|numeric|min:0',
                    'discountprice'=>'numeric',
                ]);
                if ($validator->fails()) {
                  $invalidrows[]=$i+1;
                }
                else{
                    if(array_key_exists("discountprice",$customerArr[$i])){
                       if($customerArr[$i]['discountprice']!='')
                        {
                           $discount=$customerArr[$i]['discountprice'];
                           if($discount==0){
                               $discount=null;
                           }
                            Product::findorfail($customerArr[$i]['id'])->update([
                            'price'=>$customerArr[$i]['price'],
                            'discountprice'=>$discount
                            ]);
                        }
                        else{
                            Product::findorfail($customerArr[$i]['id'])->update([
                            'price'=>$customerArr[$i]['price'],
                            ]);
                        }
                    }
                    else{
                         Product::findorfail($customerArr[$i]['id'])->update([
                            'price'=>$customerArr[$i]['price'],
                            ]);
                    }

                }

            }
            else{
                $invalidrows[]=$i+1;
            }

            //User::firstOrCreate($customerArr[$i]);
        }
        $invalidrowstext='';
        if(count($invalidrows)>0){
            $invalidrowstext = implode(', ', $invalidrows);
        }
       // echo '<pre>';
       // print_r($invalidrows);echo '-------<br>';
       // print_r($data);
       //exit;
        //DB::table('users')->insert($data);
         $notification = array(
          'message'=> 'Prices Updated Successfully. ',
          'invalidrows'=> $invalidrowstext,
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
    }

    /**
     * Replace accessory groups and items from acc_groups[] (full replace per save).
     */
    protected function syncProductAccessories(int $productId, Request $request): void
    {
        $oldImageFiles = ProductAccessoryItem::query()
            ->whereHas('group', function ($q) use ($productId) {
                $q->where('product_id', $productId);
            })
            ->pluck('item_image')
            ->filter()
            ->unique()
            ->values()
            ->all();

        ProductAccessoryGroup::where('product_id', $productId)->delete();

        $groups = $request->input('acc_groups');
        if (!is_array($groups)) {
            foreach ($oldImageFiles as $img) {
                Storage::disk('public')->delete('uploads/product-accessories/'.$img);
            }

            return;
        }

        $usedImageFiles = [];

        foreach (array_values($groups) as $sort => $group) {
            if (!is_array($group)) {
                continue;
            }
            $name = isset($group['name']) ? trim((string) $group['name']) : '';
            if ($name === '') {
                continue;
            }
            $g = ProductAccessoryGroup::create([
                'product_id' => $productId,
                'name' => $name,
                'sort_order' => $sort,
            ]);
            $items = isset($group['items']) && is_array($group['items']) ? array_values($group['items']) : [];
            foreach ($items as $iSort => $item) {
                if (!is_array($item)) {
                    continue;
                }
                $itemName = isset($item['name']) ? trim((string) $item['name']) : '';
                if ($itemName === '') {
                    continue;
                }
                $price = isset($item['price']) && is_numeric($item['price']) ? (float) $item['price'] : 0;

                $itemImage = null;
                $fileKey = 'acc_groups.'.$sort.'.items.'.$iSort.'.item_image';
                if ($request->hasFile($fileKey)) {
                    $file = $request->file($fileKey);
                    $itemImage = 'acc'.hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
                    $file->storeAs('uploads/product-accessories', $itemImage, 'public');
                } elseif (!empty($item['item_image_existing'])) {
                    $safe = basename((string) $item['item_image_existing']);
                    if (preg_match('/^[A-Za-z0-9._-]+$/', $safe)
                        && Storage::disk('public')->exists('uploads/product-accessories/'.$safe)) {
                        $itemImage = $safe;
                    }
                }
                if ($itemImage !== null) {
                    $usedImageFiles[] = $itemImage;
                }

                ProductAccessoryItem::create([
                    'product_accessory_group_id' => $g->id,
                    'item_name' => $itemName,
                    'item_image' => $itemImage,
                    'price' => $price,
                    'product_gallery_id' => null,
                    'sort_order' => $iSort,
                ]);
            }
        }

        foreach ($oldImageFiles as $img) {
            if (!in_array($img, $usedImageFiles, true)) {
                Storage::disk('public')->delete('uploads/product-accessories/'.$img);
            }
        }
    }

    protected function normalizeAccessoryGalleryPriorityInput($input, int $productId): ?array
    {
        $groups = ProductAccessoryGroup::where('product_id', $productId)
            ->orderBy('sort_order')
            ->pluck('name')
            ->map(function ($n) {
                return trim((string) $n);
            })
            ->filter()
            ->values()
            ->all();

        if (count($groups) === 0) {
            return null;
        }

        $seen = [];
        $out = [];
        if (is_array($input)) {
            foreach ($input as $name) {
                $needle = trim((string) $name);
                if ($needle === '') {
                    continue;
                }
                foreach ($groups as $g) {
                    if (strcasecmp($g, $needle) === 0 && !in_array($g, $seen, true)) {
                        $out[] = $g;
                        $seen[] = $g;
                        break;
                    }
                }
            }
        }
        foreach ($groups as $g) {
            if (!in_array($g, $seen, true)) {
                $out[] = $g;
            }
        }

        return $out;
    }

    protected function syncProductAccessoryGalleryPriority(int $productId, Request $request): void
    {
        $normalized = $this->normalizeAccessoryGalleryPriorityInput(
            $request->input('accessory_gallery_priority'),
            $productId
        );
        Product::where('id', $productId)->update(['accessory_gallery_priority' => $normalized]);
    }

    protected function syncGalleryAccessoryTags(int $productId, Request $request): void
    {
        $galleryTags = $request->input('gallery_accessory_tags');
        if (!is_array($galleryTags)) {
            return;
        }

        // Get current groups mapped by name (they were recreated with new IDs)
        $currentGroups = ProductAccessoryGroup::where('product_id', $productId)
            ->get()
            ->keyBy(fn ($g) => trim((string) $g->name));

        foreach ($galleryTags as $galleryId => $groupTags) {
            $galleryId = (int) $galleryId;
            if ($galleryId <= 0 || !is_array($groupTags)) {
                continue;
            }

            $row = Productgallery::where('id', $galleryId)->where('productid', $productId)->first();
            if (!$row) {
                continue;
            }

            $tags = [];
            foreach ($groupTags as $groupId => $itemName) {
                $itemName = trim((string) $itemName);

                if ($itemName === '') {
                    continue; // Skip "Any" option
                }

                // Find group by the submitted ID to get its name, then find current group by name
                $submittedGroup = ProductAccessoryGroup::where('id', (int) $groupId)
                    ->where('product_id', $productId)
                    ->first();

                if ($submittedGroup) {
                    $groupName = trim((string) $submittedGroup->name);
                } else {
                    // Fallback: try to find by name if group was already replaced
                    // This handles edge case where sync ran before this method
                    $groupName = null;
                    foreach ($currentGroups as $name => $group) {
                        // Match if the itemName exists in this group's items
                        $hasItem = $group->items->contains(fn ($i) => strcasecmp((string) $i->item_name, $itemName) === 0);
                        if ($hasItem) {
                            $groupName = $name;
                            break;
                        }
                    }
                }

                if ($groupName === null || !$currentGroups->has($groupName)) {
                    continue;
                }

                $tags[$groupName] = $itemName;
            }

            $row->accessory_tags = $tags;
            $row->save();
        }
    }

    protected function parseAccessoryTagsJsonInput($raw): array
    {
        if ($raw === null || $raw === '') {
            return [];
        }
        if (is_array($raw)) {
            return $this->sanitizeAccessoryTagsArray($raw);
        }
        $s = trim((string) $raw);
        if ($s === '') {
            return [];
        }
        $decoded = json_decode($s, true);
        if (!is_array($decoded)) {
            return [];
        }

        return $this->sanitizeAccessoryTagsArray($decoded);
    }

    protected function sanitizeAccessoryTagsArray(array $decoded): array
    {
        $out = [];
        foreach ($decoded as $k => $v) {
            $ks = trim((string) $k);
            if ($ks === '') {
                continue;
            }
            if (is_array($v) || is_object($v)) {
                continue;
            }
            $out[$ks] = trim((string) $v);
        }

        return $out;
    }

    /**
     * Parsed tiers for the JSON column. Return an array (not JSON string): Product casts
     * qty_discount_tiers as array — passing a pre-encoded string into update() double-encodes and breaks saves.
     *
     * @return array<int, array{min_qty: int, percent: float}>|null
     */
    protected function normalizeQtyDiscountTiersForStorage(ProductRequest $request): ?array
    {
        $tiers = $request->input('qty_discount_tiers', []);
        if (!is_array($tiers)) {
            return null;
        }
        $out = [];
        foreach ($tiers as $row) {
            if (!is_array($row)) {
                continue;
            }
            $mq = isset($row['min_qty']) && $row['min_qty'] !== '' ? (int) $row['min_qty'] : 0;
            $pc = isset($row['percent']) && $row['percent'] !== '' ? (float) $row['percent'] : 0.0;
            if ($mq < 1 || $pc <= 0) {
                continue;
            }
            $out[] = ['min_qty' => $mq, 'percent' => min(100.0, $pc)];
        }
        usort($out, function ($a, $b) {
            return $a['min_qty'] <=> $b['min_qty'];
        });

        return empty($out) ? null : $out;
    }

    public function deleteproductoption($id){
        $productoption = Productoptions::findorfail($id);
        $productoption->delete();

        return response()->json(['success' => true, 'message' => 'Product option deleted successfully']);
    }

    public function search(Request $request)
    {
        $query = Product::query()->select('id', 'productname as name');

        if ($request->filled('ids')) {
            $ids = (array) $request->input('ids');
            return response()->json([
                'data' => $query->whereIn('id', $ids)->get()
            ]);
        }

        $search = $request->input('q');

        $products = $query->when($search, function ($q) use ($search) {
                $q->where('productname', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $products->items(),
            'pagination' => [
                'more' => $products->hasMorePages()
            ]
        ]);
    }
}
