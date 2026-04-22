<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Blog;
use App\Models\News;
use App\Models\Page;
use App\Models\User;
use App\Models\Category;
use App\Service\SeoService;
use Illuminate\Http\Request;


class NewsController extends Controller
{
    public function index(Request $request)
    {

        $data = Page::whereSlug('news')->firstOrFail();

        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            return view('frontend.news.index')->with('news', $data);
        } else {
            abort(404);
        }
    }
    public function show(Request $request, $slug)
    {
        $data = News::with('user')->whereSlug($slug)->firstOrFail();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            $latestNews =News::whereStatus(1)->where('id','!=',$data->id)->latest()->take(10)->get();
            $relatedNews = News::where('id', '!=', $data->id)
                ->where(function ($query) use ($data) {
                    $categories = json_decode($data->category_ids);
                    foreach ($categories as $category) {
                        $query->orWhere('category_ids', 'LIKE', '%' . $category . '%');
                    }
                })
                ->take(12)
                ->get();
              
            return view('frontend.news.show', compact('latestNews', 'relatedNews'))->with('news', $data);
        } else {
            abort(404);
        }
    }
}
