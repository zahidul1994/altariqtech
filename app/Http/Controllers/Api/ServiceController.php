<?php
namespace App\Http\Controllers\Api;
use App\Models\Service;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
       $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');

        $query = Service::whereStatus(1)->latest();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('service_name', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
        }

        $services = $query->paginate($perPage);
        return response()->json($services);
    }

public function show($id)
{
    $news = News::Where('slug', $id)
        ->firstOrFail();
        $news->increment('views');
     $Next = News::whereStatus(1)->where('id', '>', $news->id)->first();
     if($Next){
        $news= $Next;
       
    }else{
        $Prev = News::whereStatus(1)->where('id', '<', $news->id)->orderBy('id','desc')->first();
        if($Prev){
            $news= $Prev;
        }
    }
    return response()->json([
        'success' => true,
        'data' => $news
    ]);
}

public function latestBySlug($slug)
{
    $service= Service::where('slug', $slug)->whereStatus(1)->firstOrFail();
    $services = Service::WhereNot('id', $service->id)->whereStatus(1)
            ->latest()
            ->take(18)
            ->get(['id', 'service_name', 'en_service_name','introduction', 'slug', 'photo','type','minimum_price']);

       $services['service'] =  $service;
       $services['reviews'] = ServiceOrder::where('service_id', $service->id)->get();


        return response()->json($services);
}
}