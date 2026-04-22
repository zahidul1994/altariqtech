<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Disease;
use App\Models\Event;
use App\Models\Medicine;
use App\Models\News;
use App\Models\Page;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {

        $search = $request->q;
        $type = $request->category?:null;


        $blogs = [];
        $news = [];
        $disease = [];
        $medicine = [];
        $event = [];
        $tools = [];
        if ($type === 'blog') {
            $blogs = $this->blogSearch($search);
        }
         elseif ($type === 'disease') {
            $disease = $this->diseaseSearch($search);
        } 
         elseif ($type === 'news') {
            $news = $this->newsSearch($search);
        } 
         elseif ($type === 'medicine') {
            $medicine = $this->medicineSearch($search);
        } 
         elseif ($type === 'event') {
            $event = $this->eventSearch($search);
        } 
        elseif ($type === 'tool') {
            $tools = $this->toolSearch($search);
        } else {
            $blogs = $this->blogSearch($search);
            $news = $this->newsSearch($search);
            $tools = $this->toolSearch($search);
            $disease = $this->diseaseSearch($search);
            $medicine = $this->medicineSearch($search);
            $event = $this->eventSearch($search);

        }
        $data['blogs'] = $blogs;
        $data['news'] = $news;
        $data['disease'] = $disease;
        $data['medicine'] = $medicine;
        $data['event'] = $event;
        $data['tools'] = $tools;
        return response()->json([
            'results' => $data
        ]);
    }


    private function blogSearch($query)
    {
        $data = Blog::whereStatus(1);
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('title', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
       $blogs= $data->take(10)->get(['title', 'slug', 'introduction', 'created_at', 'photo']);
        return $blogs;
    }
    private function newsSearch($query)
    {
        $data = News::whereStatus(1);
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('title', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
        $news = $data->take(10)->get(['title', 'slug', 'introduction', 'created_at', 'photo']);
        return $news;
    }
    private function toolSearch($query)
    {
        $data = Page::whereStatus(1)->whereType('tool');
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('page_name', 'like', '%' . $query . '%')
                    ->orWhere('meta_title', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
        $tools = $data->take(10)->get(['page_name', 'slug', 'introduction', 'created_at', 'photo']);
        return $tools;
    }

        private function diseaseSearch($query)
        {
            
        $data=Disease::whereStatus(1);
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('diseases_name', 'like', '%' . $query . '%')
                    ->orWhere('en_diseases_name', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
        $disease = $data->take(10)->get(['diseases_name', 'slug', 'introduction', 'en_diseases_name', 'created_at', 'photo']);
        return $disease;
    }
    private function medicineSearch($query)
    {
        $data = Medicine::whereStatus(1);
        if ($query) {
            $data->where(function ($q) use ($query) {
                $q->where('medicine_name', 'like', '%' . $query . '%')
                    ->orWhere('introduction', 'like', '%' . $query . '%');
            });
        }
        $medicine = $data->take(10)->get(['medicine_name', 'slug', 'introduction', 'created_at', 'photo']);
        return $medicine;

    }
        private function eventSearch($query)
        {
            $data = Event::whereStatus(1);
            if ($query) {
                $data->where(function ($q) use ($query) {
                    $q->where('title', 'like', '%' . $query . '%')
                        ->orWhere('introduction', 'like', '%' . $query . '%');
                });
            }
            $event = $data->take(10)->get(['title', 'slug', 'introduction', 'created_at', 'photo']);
            return $event;
        }
}
