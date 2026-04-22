<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\Page;
use App\Models\User;
use App\Models\Category;
use App\Service\SeoService;
use Illuminate\Http\Request;


class BlogController extends Controller
{
    public function index(Request $request)
    {

        $data = Page::whereSlug('blogs')->firstOrFail();

        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);

            return view('frontend.blog.index')->with('blog', $data);
        } else {
            abort(404);
        }
    }
    public function show(Request $request, $slug)
    {
        $data = Blog::whereSlug($slug)->firstOrFail();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            $blogCategorys = Category::whereIn('id', json_decode($data->category_ids))->get();
            $allCategorys = Category::whereStatus(1)->whereType('Blog')->get();
            $relatedBlogs = Blog::where('id', '!=', $data->id)
                ->where(function ($query) use ($data) {
                    $categories = json_decode($data->category_ids);
                    foreach ($categories as $category) {
                        $query->orWhere('category_ids', 'LIKE', '%' . $category . '%');
                    }
                })
                ->take(6)
                ->get();
                $author=User::withCount('blogs')->with('profile')->find($data->created_user_id);
                $latestBlogs=Blog::with('user')->whereStatus(1)->where('id','!=',$data->id)->latest()->take(3)->get();
            return view('frontend.blog.show', compact('blogCategorys', 'allCategorys', 'relatedBlogs', 'author', 'latestBlogs'))->with('blog', $data);
        } else {
            abort(404);
        }
    }
}
