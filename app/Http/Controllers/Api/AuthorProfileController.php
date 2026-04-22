<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Blog;
use App\Models\News;
use App\Models\Comment;
use Illuminate\Http\Request;

class AuthorProfileController extends Controller
{
    public function profile($username)
    {
        $user = User::with('profile')
            ->where('username', $username)
            ->firstOrFail();

        $stats = [
            'totalBlogs' => Blog::where('created_user_id', $user->id)->where('status', 1)->count(),
            'totalNews' => News::where('created_user_id', $user->id)->where('status', 1)->count(),
            'totalComments' => Comment::where('created_user_id', $user->id)->count(),
            'totalViews' => Blog::where('created_user_id', $user->id)->sum('views') + 
                           News::where('created_user_id', $user->id)->sum('views')
        ];

        return response()->json([
            'profile' => $user,
            'stats' => $stats
        ]);
    }

    public function blogs(Request $request, $username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $perPage = $request->get('per_page', 9);
        $blogs = Blog::where('created_user_id', $user->id)
            ->where('status', 1)
            ->withCount('comments')
            ->latest()
            ->paginate($perPage);

       return response()->json($blogs);
    }

    public function news(Request $request, $username)
    {
        $perPage = $request->get('per_page', 9);
        $user = User::where('username', $username)->firstOrFail();

        $newses = News::where('created_user_id', $user->id)
            ->where('status', 1)
            ->withCount('comments')
            ->latest()
            ->paginate($perPage);

        return response()->json($newses);
    }

    public function comments($username)
    {
        $user = User::where('username', $username)->firstOrFail();

        $comments = Comment::with('blog:id,title,slug')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return response()->json($comments);
    }
}