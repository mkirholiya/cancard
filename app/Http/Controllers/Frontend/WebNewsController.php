<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;
use DB;
use Validator;
use Illuminate\Support\Facades\Storage;

class WebNewsController extends Controller
{
    public function allnews(){
        $news=DB::table('news')->where('status','1')->orderBy('id', 'desc')->paginate(10);
        return view('frontend.news.listing',compact('news'));
    }

    public function blog(Request $request){
        $query = News::where('status','1');
        $paginate_size=config('app.pagination_size');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $news = $query->latest()->paginate($paginate_size)->appends($request->only('search'));
        $blogcategories = BlogCategory::whereStatus('Active')->latest()->get();

        return view('frontend.blog.index', [
            'news' => $news,
            'blogcategories' => $blogcategories,
            'blogcategory' => null,
        ]);
    }

    public function blogcategory(Request $request){
        $slug = $request->slug;
        $paginate_size=config('app.pagination_size');
        $blogcategory = BlogCategory::where('slug',$slug)->with('news')->first();

        if(!$blogcategory) {
            abort(404);
        }

        $news = News::where('status', '1')
            ->where('category_id', $blogcategory->id)
            ->latest()
            ->paginate($paginate_size)
            ->appends($request->query());
        $blogcategories = BlogCategory::whereStatus('Active')->latest()->get();

        return view('frontend.blog.index', compact('news', 'blogcategories', 'blogcategory'));
    }

    public function newsdetail(Request $request){
        $blogcategories = BlogCategory::whereStatus('Active')->latest()->get();
        $newsdetail= DB::table('news')->where('status','1')->where('slug',$request->slug)->orderBy('id', 'desc')->first();
        $latestblogs = News::where('status','1')->orderBy('id', 'desc')->limit(2)->get();
        if($newsdetail){
            return redirect("/blog/{$request->slug}", 301);
        }
        else{
            abort(404);
        }

    }

    public function blogdetail(Request $request){
        $blogcategories = BlogCategory::whereStatus('Active')->latest()->get();
        $newsdetail= DB::table('news')->where('status','1')->where('slug',$request->slug)->orderBy('id', 'desc')->first();
        $latestblogs = News::where('status', '1')
            ->when($newsdetail, function ($q) use ($newsdetail) {
                $q->where('id', '!=', $newsdetail->id);
            })
            ->orderBy('id', 'desc')
            ->limit(2)
            ->get();
        if($newsdetail){
            return view('frontend.news.detail',compact('newsdetail','blogcategories','latestblogs'));
        }
        else{
            abort(404);
        }

    }

}
