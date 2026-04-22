<?php

namespace App\Http\Controllers\Api;
use App\Models\Disease;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DiseaseController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');
        $query = Disease::with('user')->where('status', 1)
            ->latest();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('diseases_name', 'like', "%{$search}%")
                  ->orWhere('en_diseases_name', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
         }

        $diseases = $query->paginate($perPage);
        return response()->json($diseases);
    }

    public function latest()
    {
        
        $disease = Disease::whereStatus(1)
            ->latest()
            ->take(18)
            ->get(['id', 'diseases_name', 'introduction', 'slug', 'photo','type']);


        return response()->json($disease);
    }


}