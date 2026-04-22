<?php

namespace App\Http\Controllers;
use App\Helpers\Helper;
use App\Models\Blog;
use App\Models\Comment;
use App\Models\News;
use App\Models\Page;
use App\Models\User;
use App\Service\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{

public function index(Request $request)
    {
        $data= Page::whereSlug('tools')->firstOrFail();
        
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::indexSeo($data, $path);
            $writers = User::with('profile')->where('status', 1)->whereIn('user_type', ['Superadmin','Admin','Staff'])->paginate(10);
            return view('frontend.author.index', compact('writers'))->with('author', $data);
        
        } else {
            abort(404);
        }
    }
   
    public function author(Request $request,$username)
    {
       $author= User::whereUsername($username)->firstOrFail();
        
        $path = $request->path();
        if ($author) {
            $data = [
            'meta_title' =>$author->name.' - '.Helper::setting()->website_title,
            'meta_description' =>$author->name.' - '. Helper::setting()->meta_description,
            'keyword' =>$author->name.', '. Helper::setting()->keyword,
            'image' => Storage::url($author->image),
        ];
           SeoService::indexSeo($data, $path);
           
        
        $totalBlogs = Blog::where('created_user_id', $author->id)
            ->where('status', 'published')
            ->count();
            
        $totalNews = News::where('created_user_id', $author->id)
            ->where('status', 1)
            ->count();
            
        $totalComments = Comment::where('created_user_id', $author->id)->count();
        
        $totalViews = Blog::where('created_user_id', $author->id)->sum('views') + 
                      News::where('created_user_id', $author->id)->sum('views');

            return view('frontend.author.profile',compact(
            'totalBlogs',
            'totalNews',
            'totalComments',
            'totalViews'
        ))->with('author', $author);
        
        } else {
            abort(404);
        }
    
    }
}
