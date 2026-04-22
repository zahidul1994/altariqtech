<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = Event::with('user')->whereStatus(1)
            ->latest();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $events = $query->paginate($perPage);


        return response()->json($events);
    }

    public function latest()
    {
        
        $events = Event::whereStatus(1)
            ->orderBy('publish_date', 'desc')
            ->take(18)
            ->get(['id', 'title', 'introduction', 'slug', 'photo', 'publish_date', 'created_user_id']);


        return response()->json($events);
    }
    public function latestBySlug($slug)
    {
        
        $events = Event::whereSlug($slug)->select('id','latitude','longitude')->first();
        $events['latest_events'] = Event::where('id', '!=', $events->id)
            ->whereStatus(1)
            ->latest()
            ->take(4)
            ->get(['id', 'title', 'slug', 'photo', 'start_date','type']);


        return response()->json($events);
    }


}