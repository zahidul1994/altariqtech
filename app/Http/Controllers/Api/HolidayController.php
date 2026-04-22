<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\Category;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = Holiday::with('user')->where('status', 1)
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $Holidays = $query->paginate($perPage);

        // Calculate read time
        $Holidays->getCollection()->transform(function ($Holiday) {
           $text = strip_tags($Holiday->introduction ?? '');
            $wordCount = count(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));
            $Holiday->read_time = ceil($wordCount / 200); 
            
            // Generate excerpt if not exists
            if (!$Holiday->category) {
                // Use mb_substr to safely truncate UTF-8 strings
                $category = Category::whereIn('id', json_decode($Holiday->category_ids))->first();
                $Holiday->category = $category->category_name;
            }
            
            return $Holiday;
        });

        return response()->json($Holidays);
    }

    public function latest()
    {
        
        $Holidays = Holiday::whereStatus(1)
            ->orderBy('holiday_date','asc')
            ->whereYear('holiday_date', date('Y'))
            ->get(['id', 'holiday_date', 'holiday_name', 'slug', 'photo']);


        return response()->json($Holidays);
    }


}