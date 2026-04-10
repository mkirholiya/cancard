<?php

namespace App\Http\Controllers\Backend;
use Cviebrock\EloquentSluggable\Services\SlugService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogCategory;
use App\Models\Application;
use Illuminate\Support\Facades\Storage;

class BlogCategoryController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:admin.blogcategory.index')->only(['categorylist']);
        $this->middleware('permission:admin.blogcategory.create')->only(['addcategory', 'insertcategory']);
        $this->middleware('permission:admin.blogcategory.edit')->only(['editcategory', 'updatecategory']);
        $this->middleware('permission:admin.blogcategory.delete')->only(['deletecategory']);
    }

    public function categorylist(){
        $categories=BlogCategory::latest()->get();
        return view('backend.blogcategory.categorylist',compact('categories'));
    }
    public function addcategory(){
        $categories=BlogCategory::all();
        return view('backend.blogcategory.addcategory',compact('categories'));
    }
    public function insertcategory(Request $request){
        $request->validate(
            [
                'title'=>'required',
                'status'=>'required',
                'slug'=>'required',
            ],
            [
                'title.required'=>'Please enter category name',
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

        BlogCategory::insert([
          'title'=>$request->title,
          'slug'=>$request->slug,
          'status'=>$request->status,
          'description'=>$request->description,
          'shortdescription'=>$request->shortdescription,
          'categoryimage'=>$categoryimageName,
          'banner'=>$bannerimageName,
          'categoryimagealttext'=>$request->categoryimagealttext,
          'banneralttext'=>$request->banneralttext,
          'metatitle'=>$request->metatitle,
          'metakeywords'=>$request->metakeywords,
          'metadescription'=>$request->metadescription,
        ]);

        $notification = array(
          'message'=> 'Category added sucessfully',
           'alert-type' =>'success'
        );

        return redirect()->route('allblogcategory')->with($notification);
    }
    public function updatecategory(Request $request){
        $categoryid=$request->id;
        $oldimage=$request->oldimage;
        $oldbanner=$request->oldbanner;
        $request->validate(
            [
                'title'=>'required',
                'status'=>'required',
                'slug'=>'required',
            ],
            [
                'title.required'=>'Please enter category name',
                'status.required'=>'Please select status',
                'slug.required'=>'Please enter category slug'
            ]
        );

        $categoryimageName=$oldimage;
        if($request->hasFile('categoryimage')) {
            Storage::disk()->delete('/uploads/category/' . $oldimage);
            $categoryimageName = 'ci'.hexdec(uniqid()).'.'.request()->categoryimage->getClientOriginalExtension();
            $request->categoryimage->storeAs('uploads/category',$categoryimageName,config('filesystems.default', 'public'));
        } elseif($request->has('remove_categoryimage') && $request->remove_categoryimage) {
            Storage::disk()->delete('/uploads/category/' . $oldimage);
            $categoryimageName = '';
        }
        $bannerimageName=$oldbanner;
         if($request->hasFile('banner')) {
             Storage::disk()->delete('/uploads/categorybanner/' . $oldbanner);
            $bannerimageName = 'ci'.hexdec(uniqid()).'.'.request()->banner->getClientOriginalExtension();
            $request->banner->storeAs('uploads/categorybanner',$bannerimageName,config('filesystems.default', 'public'));
        }
        BlogCategory::findorfail($categoryid)->update([
          'title'=>$request->title,
          'slug'=>$request->slug,
          'status'=>$request->status,
          'description'=>$request->description,
          'shortdescription'=>$request->shortdescription,
          'categoryimage'=>$categoryimageName,
          'banner'=>$bannerimageName,
          'categoryimagealttext'=>$request->categoryimagealttext,
          'banneralttext'=>$request->banneralttext,
          'metatitle'=>$request->metatitle,
          'metakeywords'=>$request->metakeywords,
          'metadescription'=>$request->metadescription,
        ]);

        $notification = array(
          'message'=> 'Category updated sucessfully',
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
        //return redirect()->route('allcategories')->with($notification);
    }
    public function deletecategory($id){
        $category= BlogCategory::findorfail($id);
        Storage::disk()->delete('/uploads/category/' . $category->categoryimage);
        Storage::disk()->delete('/uploads/categorybanner/' . $category->banner);
        BlogCategory::findorfail($id)->delete();

        $notification = array(
          'message'=> 'Category deleted sucessfully',
           'alert-type' =>'success'
        );

        return redirect()->back()->with($notification);
        //return redirect()->route('allcategories')->with($notification);
    }
    public function editcategory($id){
        $category= BlogCategory::findorfail($id);
        $allcategories= BlogCategory::where('id', '!=', $id)->get();
        return view('backend.blogcategory.editcategory',compact('category','allcategories'));
    }
    public function checkcategoryslug(Request $request)
    {
        //$slug = str_slug($request->title);
        $slug = SlugService::createSlug(BlogCategory::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }
}
