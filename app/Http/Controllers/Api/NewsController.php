<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
       $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = News::with('user')->where('status', 1)
            ->orderBy('publish_date', 'desc');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $newes = $query->paginate($perPage);

        // Calculate read time
        $newes->getCollection()->transform(function ($news) {
           $text = strip_tags($news->description ?? '');
            $wordCount = count(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));
            $news->read_time = ceil($wordCount / 200); 
            if (!$news->category) {
                $category = Category::whereIn('id', json_decode($news->category_ids))->first();
                if ($category){
                    $news->category = $category->category_name;
                    return $news;
                }else{
                    $news->category = null;
                    return $news;
                }
            }
            
            return $news;
        });

        return response()->json($newes);
    }

public function show($id)
{
    $news = News::Where('slug', $id)
        ->firstOrFail();
        $news->increment('views');
     $Next = News::whereStatus(1)->where('id', '>', $news->id)->first();
     if($Next){
        $news= $Next;
       
    }else{
        $Prev = News::whereStatus(1)->where('id', '<', $news->id)->orderBy('id','desc')->first();
        if($Prev){
            $news= $Prev;
        }
    }
    return response()->json([
        'success' => true,
        'data' => $news
    ]);
}

public function related(Request $request)
{
    
    $perPage = $request->get('per_page', 6);
    $currentId = $request->get('id');
    
    $query = News::with(['user'])
        ->where('id', '!=', $currentId)
        ->where('status', 1);
    
    $relatedNews = $query->latest()
        ->paginate($perPage);
    
    return response()->json([
        'success' => true,
        'data' => $relatedNews->items(),
        'has_more' => $relatedNews->hasMorePages()
    ]);
}
}