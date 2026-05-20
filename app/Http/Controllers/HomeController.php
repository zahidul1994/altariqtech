<?php

namespace App\Http\Controllers;
use App\Helpers\Helper;
use App\Models\Gallery;
use App\Models\Review;
use App\Models\Service;
use App\Models\Slider;
use App\Service\SeoService;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index(Request $request)
    {

        $data = [
            'meta_title' => Helper::setting()->website_title,
            'meta_description' => Helper::setting()->meta_description,
            'keyword' => Helper::setting()->keyword,
            'image' => asset(Helper::setting()->logo),
        ];
        $path = $request->path();
        if ($path) {

            SeoService::indexSeo($data, $path);
            $sliders = Slider::whereStatus(1)->inRandomOrder()->get();
            $services = Service::whereStatus(1)->whereLanguage(app()->getLocale())->get();
            $latestWorks = Gallery::whereStatus(1)->whereLanguage(app()->getLocale())->latest()->take(8)->get();
            $latestReviews = Review::with('customer')->whereStatus(1)->latest()->take(6)->get();
            return view('frontend.home.index', compact('sliders', 'services', 'latestWorks', 'latestReviews'));
        } else {
            return abort(404);
        }
    }
}
