<?php

namespace App\Http\Controllers\Backend;
use Cviebrock\EloquentSluggable\Services\SlugService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Application;
use App\Models\Faq;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.productcategories.index', ['only' => ['categorylist']]);
        $this->middleware('permission:admin.productcategories.show|admin.productcategories.edit', ['only' => ['editcategory']]);
        $this->middleware('permission:admin.productcategories.create', ['only' => ['addcategory', 'insertcategory']]);
        $this->middleware('permission:admin.productcategories.edit', ['only' => ['updatecategory']]);
        $this->middleware('permission:admin.productcategories.delete', ['only' => ['deletecategory']]);

    }
    public function categorylist(){
        $categories=Category::latest()->get();
        $applications = Application::pluck('applicationname', 'id')->toArray();
        return view('backend.category.categorylist',compact('categories','applications'));
    }
    public function addcategory(){
        $categories=Category::orderBy('name', 'ASC')->get();
        $applications=Application::latest()->get();
        return view('backend.category.addcategory',compact('categories','applications'));
    }
    public function insertcategory(Request $request){
        $validateData=$request->validate(
            [
                'name'=>'required',
                'status'=>'required',
                'slug'=>'required',
            ],
            [
                'name.required'=>'Please enter category name',
                'status.required'=>'Please select status',
                'slug.required'=>'Please enter category slug'
            ]
        );
        $categoryimageName='';
         if($request->hasFile('categoryimage')) {
            $categoryimageName = 'ci'.hexdec(uniqid()).'.'.request()->categoryimage->getClientOriginalExtension();
            $request->categoryimage->storeAs('uploads/category',$categoryimageName,config('filesystems.default', 'public'));
        }
        $bannerimageName='';
         if($request->hasFile('banner')) {
            $bannerimageName = 'ci'.hexdec(uniqid()).'.'.request()->banner->getClientOriginalExtension();
            $request->banner->storeAs('uploads/categorybanner',$bannerimageName,config('filesystems.default', 'public'));
        }
        $applications='';
        if(isset($request['applications'])){
            $applications=implode(",",$request['applications']);
        }
        $category = Category::create([
          'name'=>$request->name,
          'slug'=>$request->slug,
          'status'=>$request->status,
          'description'=>$request->description,
          'shortdescription'=>$request->shortdescription,
          'categoryimage'=>$categoryimageName,
          'banner'=>$bannerimageName,
          'parentid'=>$request->parentid,
          'applications'=>$applications,
          'sortorder'=>$request->sortorder,
          'manual_json_ld'=>$request->manual_json_ld
        ]);

        // Save FAQs if any
        if ($request->has('faqs') && is_array($request->faqs)) {
            foreach ($request->faqs as $faqData) {
                if (!empty($faqData['question']) && !empty($faqData['answer'])) {
                    Faq::create([
                        'category_id' => $category->id,
                        'question' => $faqData['question'],
                        'answer' => $faqData['answer'],
                        'status' => $faqData['status'] ?? 'active'
                    ]);
                }
            }
        }

        $notification = array(
          'message'=> 'Category added sucessfully',
           'alert-type' =>'success'
        );

        return redirect()->route('allcategory')->with($notification);
    }
    public function updatecategory(Request $request){
        $categoryid=$request->id;
        $oldimage=$request->oldimage;
        $oldbanner=$request->oldbanner;
        $validateData=$request->validate(
            [
                'name'=>'required',
                'status'=>'required',
                'slug'=>'required',
            ],
            [
                'name.required'=>'Please enter category name',
                'status.required'=>'Please select status',
                'slug.required'=>'Please enter category slug'
            ]
        );

        $categoryimageName=$oldimage;
         if($request->hasFile('categoryimage')) {
             Storage::disk()->delete('/uploads/category/' . $oldimage);
            $categoryimageName = 'ci'.hexdec(uniqid()).'.'.request()->categoryimage->getClientOriginalExtension();
            $request->categoryimage->storeAs('uploads/category',$categoryimageName,config('filesystems.default', 'public'));
        }
        $bannerimageName=$oldbanner;
         if($request->hasFile('banner')) {
             Storage::disk()->delete('/uploads/categorybanner/' . $oldbanner);
            $bannerimageName = 'ci'.hexdec(uniqid()).'.'.request()->banner->getClientOriginalExtension();
            $request->banner->storeAs('uploads/categorybanner',$bannerimageName,config('filesystems.default', 'public'));
        }
        $applications='';
        if(isset($request['applications'])){
            $applications=implode(",",$request['applications']);
        }
        $category = Category::findorfail($categoryid);
        $category->update([
          'name'=>$request->name,
          'slug'=>$request->slug,
          'status'=>$request->status,
          'description'=>$request->description,
          'shortdescription'=>$request->shortdescription,
          'categoryimage'=>$categoryimageName,
          'banner'=>$bannerimageName,
          'categoryimagealttext'=>$request->categoryimagealttext,
          'banneralttext'=>$request->banneralttext,
          'parentid'=>$request->parentid,
          'applications'=>$applications,
          'metatitle'=>$request->metatitle,
          'metakeywords'=>$request->metakeywords,
          'metadescription'=>$request->metadescription,
          'sortorder'=>$request->sortorder,
          'manual_json_ld'=>$request->manual_json_ld
        ]);

        // Delete existing FAQs and create new ones
        $category->faqs()->delete();

        // Save FAQs if any
        if ($request->has('faqs') && is_array($request->faqs)) {
            foreach ($request->faqs as $faqData) {
                if (!empty($faqData['question']) && !empty($faqData['answer'])) {
                    Faq::create([
                        'category_id' => $category->id,
                        'question' => $faqData['question'],
                        'answer' => $faqData['answer'],
                        'status' => $faqData['status'] ?? 'active'
                    ]);
                }
            }
        }

        $notification = array(
          'message'=> 'Category updated sucessfully',
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
        //return redirect()->route('allcategories')->with($notification);
    }
    public function deletecategory($id){
        $category= Category::findorfail($id);
        Storage::disk()->delete('/uploads/category/' . $category->categoryimage);
        Storage::disk()->delete('/uploads/categorybanner/' . $category->banner);
        Category::findorfail($id)->delete();

        $notification = array(
          'message'=> 'Category deleted sucessfully',
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
        //return redirect()->route('allcategories')->with($notification);
    }
    public function editcategory($id){
        $category= Category::findorfail($id);
        $allcategories= Category::where('id', '!=', $id)->orderBy('name', 'ASC')->get();
        $applications=Application::latest()->get();
        return view('backend.category.editcategory',compact('category','allcategories','applications'));
    }
    public function checkcategoryslug(Request $request)
    {
        //$slug = str_slug($request->title);
        $slug = SlugService::createSlug(Category::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

    public function getSubcategories(Category $category)
    {
        $subcategories = $category->subcategories()->select('id','name')->get();
        return response()->json($subcategories);
    }

    public function search(Request $request)
    {
        $query = Category::query()->select('id', 'name');

        if ($request->filled('ids')) {
            $ids = (array) $request->input('ids');
            return response()->json([
                'data' => $query->whereIn('id', $ids)->get()
            ]);
        }

        $term = $request->input('q');

        $categories = $query->when($term, function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%");
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $categories->items(),
            'pagination' => [
                'more' => $categories->hasMorePages()
            ]
        ]);
    }
}
