<?php

namespace App\Http\Controllers;
use App\Models\Page;
use App\Service\SeoService;
use Illuminate\Http\Request;


class SearchController extends Controller
{
    public function index(Request $request)
    {
        
     
        $data = Page::whereSlug('search')->first();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::indexSeo($data, $path);


            return view('frontend.search.index');
        
        } else {
            abort(404);
        }
    }

  

   
  
}
