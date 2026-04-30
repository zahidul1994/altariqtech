<?php

namespace App\Http\Controllers;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Service;
use App\Service\SeoService;
use Illuminate\Http\Request;


class SearchController extends Controller
{
    public function index(Request $request)
    {
        
     
        $view = Page::whereSlug('search')->first();
        $path = $request->path();
        if ($view) {
            $view->increment('views');
            SeoService::indexSeo($view, $path);
          $search = $request->q;
        $type = $request->category?:null;


        $services = [];
        $works = [];
        if ($type === 'servive') {
            $services = $this->serviceSearch($search);
        }
         elseif ($type === 'work') {
            $works = $this->workSearch($search);
        
        } else {
            $services = $this->serviveSearch($search);
             $works = $this->workSearch($search);

        }

            return view('frontend.search.index')->with('services',$services)->with('works',$works);
        
        } else {
            abort(404);
        }
    }

  
 private function serviveSearch($query)
    {
        $data = Service::whereStatus(1)->whereLanguage(app()->getLocale());
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('service_name', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
       $services= $data->take(10)->get(['service_name', 'slug', 'introduction', 'created_at', 'photo']);
        return $services;
    }
    private function workSearch($query)
    {
        $data = Gallery::whereStatus(1)->whereLanguage(app()->getLocale());
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('title', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
        $news = $data->take(10)->get(['title', 'slug', 'introduction', 'created_at', 'photo']);
        return $news;
    }
   
  
}
