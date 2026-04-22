<?php

namespace App\Http\Controllers;
use App\Helpers\Helper;
use App\Models\Holiday;
use App\Models\HolidayCalendar;
use App\Service\SeoService;
use Illuminate\Http\Request;

class HolidayCalendarController extends Controller
{
    public function index(Request $request)
    {
       $data = Page::whereSlug('holidays')->firstOrFail();
           $holidayCalendars=HolidayCalendar::whereStatus(1)->orderBy('id','desc')->take(5)->get();
           $recentEvents=Event::whereStatus(1)->orderBy('id','desc')->take(5)->get();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
          $totalEvent =Event::whereStatus(1)->count();
          $events =Event::whereStatus(1)->get();
            return view('frontend.holiday_calendar.index',compact('totalEvent','events','recentEvents','holidayCalendars'))->with('event', $data);
        } else {
            abort(404);
        }
    
    }
    public function show(Request $request, $slug)
    {
        $data = HolidayCalendar::whereSlug($slug)->firstOrFail();
        if ($data) {
            $data->increment('views');
            $path = $request->path();
            SeoService::showSeo($data, $path);
          
        }
        $holidays=Holiday::whereIn('id',json_decode($data->holiday_ids))->orderBy('holiday_date', 'asc')->get(['id','holiday_name', 'slug','photo', 'holiday_date','holiday_note','type','dependent_on_moon']);
        $relatedHolidays = HolidayCalendar::where('id', '!=', $data->id)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->take(6)
            ->get(['id','title', 'slug','photo', 'holiday_year']);
            if($data->type=='Holiday'){
                 return view('frontend.holiday_calendar.holiday_show', compact('relatedHolidays', 'holidays'))->with('holidayCalendar', $data);
            }else{
                    return view('frontend.holiday_calendar.ramadan_show', compact('relatedHolidays', 'holidays'))->with('holidayCalendar', $data);
            }
       
       
    }

   
}
