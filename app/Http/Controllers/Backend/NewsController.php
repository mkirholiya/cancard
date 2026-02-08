<?php

namespace App\Http\Controllers\Backend;
use App\Http\Requests\Backend\BlogRequest;
use App\Models\BlogCategory;
use Cviebrock\EloquentSluggable\Services\SlugService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Image;
class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.blog.index')->only(['newslist']);
        $this->middleware('permission:admin.blog.create')->only(['addnews', 'storenews']);
        $this->middleware('permission:admin.blog.edit')->only(['updatenews', 'editnews']);
        $this->middleware('permission:admin.blog.delete')->only(['deletenews']);
    }
    public function newslist(){
        $news = News::with('category')->latest()->get();
        return view('backend.news.newslist', compact('news'));
    }
    public function addnews(){
        $categories = BlogCategory::where('status', 'Active')->get();
        return view('backend.news.addnews', compact('categories'));
    }
    public function storenews(BlogRequest $request){
        $bannerimageName = null;
        if ($request->hasFile('bannerimage')) {
            $bannerimageName = 'news_'.time().'.'.$request->bannerimage->extension();

            // Store original image
            $request->bannerimage->storeAs('public/uploads/news', $bannerimageName);

            // Create and store thumbnail
            $thumbnail = Image::make($request->file('bannerimage'))->resize(500, 400, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->encode('jpg', 90);

            Storage::put('public/uploads/news/thumbnails/'.$bannerimageName, $thumbnail);
        }
        $news = News::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'bannerimage' => $bannerimageName,
            'bannerimagealttext' => $request->bannerimagealttext,
            'metatitle' => $request->metatitle,
            'metakeywords' => $request->metakeywords,
            'metadescription' => $request->metadescription,
            'markup' => $request->markup,
            'status' => $request->status,
        ]);
        $notification = [
            'message' => 'News added successfully',
            'alert-type' => 'success'
        ];
        return redirect()->route('allnews')->with($notification);
    }
    public function updatenews(BlogRequest $request, $id) {
        $news = News::findOrFail($id);

        $bannerimageName = $news->bannerimage;

        if ($request->hasFile('bannerimage')) {
            // Delete old images if they exist
            if ($news->bannerimage) {
                Storage::delete([
                    'public/uploads/news/'.$news->bannerimage,
                    'public/uploads/news/thumbnails/'.$news->bannerimage
                ]);
            }

            $bannerimageName = 'news_'.time().'.'.$request->bannerimage->extension();

            // Store original image
            $request->bannerimage->storeAs('public/uploads/news', $bannerimageName);

            // Create and store thumbnail
            $thumbnail = Image::make($request->file('bannerimage'))->resize(500, 400, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->encode('jpg', 90);

            Storage::put('public/uploads/news/thumbnails/'.$bannerimageName, $thumbnail);
        }
        $news->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'bannerimage' => $bannerimageName,
            'bannerimagealttext' => $request->bannerimagealttext,
            'metatitle' => $request->metatitle,
            'metakeywords' => $request->metakeywords,
            'metadescription' => $request->metadescription,
            'markup' => $request->markup,
            'status' => $request->status,
        ]);
        $notification = [
            'message' => 'News updated successfully',
            'alert-type' => 'success'
        ];
        return redirect()->route('allnews')->with($notification);
    }
    public function deletenews($id) {
        $news = News::findOrFail($id);

        // Delete associated images
        if ($news->bannerimage) {
            Storage::delete([
                'public/uploads/news/'.$news->bannerimage,
                'public/uploads/news/thumbnails/'.$news->bannerimage
            ]);
        }

        $news->delete();
        $notification = [
            'message' => 'News deleted successfully',
            'alert-type' => 'success'
        ];
        return redirect()->back()->with($notification);
    }
    public function editnews($id) {
        $news = News::findOrFail($id);
        $categories = BlogCategory::where('status', 'Active')->get();
        return view('backend.news.editnews', compact('news', 'categories'));
    }
    public function checknewsslug(Request $request) {
        $slug = SlugService::createSlug(News::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }
}
