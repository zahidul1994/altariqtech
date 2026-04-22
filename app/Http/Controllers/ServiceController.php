<?php

namespace App\Http\Controllers;
use App\Models\Page;
use App\Helpers\Helper;
use App\Models\Holiday;
use App\Service\SeoService;
use Illuminate\Http\Request;
use App\Models\HolidayCalendar;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
       $data = Page::whereSlug('services')->firstOrFail();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            return view('frontend.service.index')->with('service', $data);
        } else {
            abort(404);
        }
    
    }
    public function show(Request $request, $slug)
    {
        $data = Service::whereSlug($slug)->whereLanguage(app()->getLocale())->firstOrFail();
        if ($data) {
            $data->increment('views');
            $path = $request->path();
            SeoService::showSeo($data, $path);
        }

        $relatedServices = Service::whereStatus(1)
            ->whereLanguage(app()->getLocale())
            ->where('id', '!=', $data->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('frontend.service.show', compact('data', 'relatedServices'))
            ->with('service', $data);
    }


   
}
