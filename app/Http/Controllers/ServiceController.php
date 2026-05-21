<?php

namespace App\Http\Controllers;
use App\Models\Page;
use App\Models\Review;
use App\Models\Service;
use App\Service\SeoService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
       $data = Page::whereSlug('services')->firstOrFail();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            $services= Service::whereStatus(1)->whereLanguage(app()->getLocale())->orderBy('created_at', 'desc')->get(['id', 'service_name', 'slug', 'minimum_price']);
            return view('frontend.service.index', compact('services'))->with('service', $data);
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
        $latestReviews = Review::with('customer')->whereStatus(1)->whereServiceId($data->id)->latest()->take(6)->get();
        return view('frontend.service.show', compact('data', 'relatedServices', 'latestReviews'))
            ->with('service', $data);
    }


   
}
