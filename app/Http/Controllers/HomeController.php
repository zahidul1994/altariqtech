<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Subscriber;
use App\Service\SeoService;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index(Request $request)
    {
        
        $data = [
            'meta_title' =>Helper::setting()->website_title,
            'meta_description' => Helper::setting()->meta_description,
            'keyword' => Helper::setting()->keyword,
            'image' => asset(Helper::setting()->logo),
        ];
        $path = $request->path();
        if ($path) {
            
            SeoService::indexSeo($data, $path);
            $sliders = Slider::whereStatus(1)->inRandomOrder()->get();
            $services = Service::whereStatus(1)->whereLanguage(app()->getLocale())->get();
             return view('frontend.home.index', compact('sliders', 'services'));
        } else {
            return abort(404);
        }
    }

    

   
  
}
