<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = Blog::with('user')->where('status', 1)
            ->orderBy('publish_date', 'desc');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $blogs = $query->paginate($perPage);

        // Calculate read time
        $blogs->getCollection()->transform(function ($blog) {
           $text = strip_tags($blog->description ?? '');
            $wordCount = count(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));
            $blog->read_time = ceil($wordCount / 200); 
            if (!$blog->category) {
                $category = Category::whereIn('id', json_decode($blog->category_ids))->first();
                if ($category){
                    $blog->category = $category->category_name;
                    return $blog;
                }else{
                    $blog->category = null;
                    return $blog;
                }
            }
            
            return $blog;
        });

        return response()->json($blogs);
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