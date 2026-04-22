<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = Category::with('user')->where('status', 1)
            ->inRandomOrder();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $categories = $query->paginate($perPage);

        // Calculate read time
        $categories->getCollection()->transform(function ($category) {
           $text = strip_tags($category->description ?? '');
            $wordCount = count(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));
            $category->read_time = ceil($wordCount / 200); 
            
            
            return $category;
        });

        return response()->json($categories);
    }
    public function blogs(Request $request, $slug)
    {
        $perPage = $request->get('per_page', 9);
       $category = Category::whereSlug($slug)->firstOrFail();
        $query = Blog::with('user')->where('status', 1)
            ->orderBy('publish_date', 'desc');
        $blogs = $query->whereJsonContains('category_ids',[($category->id)])->paginate($perPage);

        // Calculate read time
        $blogs->getCollection()->transform(function ($blog) {
           $text = strip_tags($blog->description ?? '');
            $wordCount = count(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));
            $blog->read_time = ceil($wordCount / 200); 
            return $blog;
        });

        return response()->json($blogs);
    }

    public function news(Request $request, $slug)
    {
        $perPage = $request->get('per_page', 9);
       $category = Category::whereSlug($slug)->firstOrFail();
        $query = News::with('user')->where('status', 1)
            ->orderBy('publish_date', 'desc');
        $newes = $query->whereJsonContains('category_ids',[($category->id)])->paginate($perPage);

        // Calculate read time
        $newes->getCollection()->transform(function ($newes) {
           $text = strip_tags($newes->description ?? '');
            $wordCount = count(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));
            $newes->read_time = ceil($wordCount / 200); 
            return $newes;
        });

        return response()->json($newes);
    }

    public function latest()
    {
        
        $blogs = Blog::whereStatus(1)
            ->orderBy('publish_date', 'desc')
            ->take(18)
            ->get(['id', 'title', 'introduction', 'slug', 'photo', 'publish_date', 'created_user_id']);


        return response()->json($blogs);
    }


}