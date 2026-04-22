<?php

namespace App\Http\Controllers;
use App\Models\Page;
use App\Models\Event;
use App\Helpers\Helper;
use App\Service\SeoService;
use App\Models\Organization;
use Illuminate\Http\Request;


class EventController extends Controller
{
public function index(Request $request)
{
   $data = Page::whereSlug('events')->firstOrFail();

        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
          $totalEvent =Event::whereStatus(1)->count();
          $events =Event::whereStatus(1)->get();
            return view('frontend.event.index',compact('totalEvent','events'))->with('event', $data);
        } else {
            abort(404);
        }
    }
    public function show(Request $request, $slug)
    {
        $data = Event::whereSlug($slug)->firstOrFail();
        if ($data) {
            $data->increment('views');
            $path = $request->path();
            SeoService::showSeo($data, $path);
            $organizations=Organization::whereIn('id',json_decode($data->organization_ids))->get(['id','organization_name', 'slug','photo', 'introduction']);
        }
      
        $relatedEvents = Event::where('id', '!=', $data->id)
            ->whereStatus(1)
            ->whereNot('type', 'Vote')
            ->latest()
            ->take(12)
            ->get();
      
            return view('frontend.event.show', compact('relatedEvents', 'organizations'))->with('event', $data);
    }

}
