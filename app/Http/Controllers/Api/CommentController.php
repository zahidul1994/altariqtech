<?php

namespace App\Http\Controllers\Api;
use App\Models\Blog;
use App\Models\News;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class CommentController extends Controller
{
    

    public function blogComment($slug)
    {
        $blog=Blog::whereSlug($slug)->firstOrFail();
        $comment=Comment::whereStatus(1)->whereBlogId($blog->id)->get();
       

        return response()->json($comment);
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'required|email|max:198',
            'blog_id' => 'nullable|exists:blogs,slug',
            'news_id' => 'nullable|exists:news,slug',
            'price_id' => 'nullable|exists:prices,slug',
            'comment' => 'required|string',
        ]);
$blogId= $request->blog_id;
$newsId= $request->news_id;
$priceId= $request->price_id;

        if(($blogId)){
            $blogId=Blog::whereSlug($blogId)->first()->id;
            
        }
        if(($newsId)){
            $newsId=News::whereSlug($newsId)->first()->id;
            
        }
        if(($priceId)){
            $priceId=Price::whereSlug($priceId)->first()->id;
            
        }

        $comment = new Comment();
        $comment->name = $request->name;
        $comment->phone = $request->phone;
        $comment->email = $request->email;
        $comment->blog_id = $blogId;
        $comment->news_id = $newsId;
        $comment->price_id = $priceId;
        $comment->comment = $request->comment;
        $comment->created_user_id = Auth::id() ?? 1;
        $comment->save();

        return response()->json(['success' => true, 'message' => 'Comment submitted successfully and is pending approval.']);
    }


}