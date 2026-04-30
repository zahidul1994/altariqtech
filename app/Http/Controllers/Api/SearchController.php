<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {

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
        $data['servives'] = $services;
        $data['works'] = $works;
        return response()->json([
            'results' => $data
        ]);
    }


    private function serviveSearch($query)
    {
        $data = Service::whereStatus(1);
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('service_name', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
       $services= $data->take(10)->get(['service_name', 'slug', 'short_description', 'created_at', 'photo']);
        return $services;
    }
    private function workSearch($query)
    {
        $data = Gallery::whereStatus(1);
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
