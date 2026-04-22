<?php

namespace App\Http\Controllers\Api;
use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
         $perPage = $request->get('per_page', 9);
        $search = $request->get('search', '');
        $query = Medicine::with('user')->where('status', 1)
            ->latest();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('medicine_name', 'like', "%{$search}%")
                  ->orWhere('en_medicine_name', 'like', "%{$search}%")
                 ->orWhere('introduction', 'like', "%{$search}%");
            });
         }

        $medicines = $query->paginate($perPage);
        return response()->json($medicines);
       
    }

    public function latest()
    {
        
        $medicines = Medicine::whereStatus(1)
            ->latest()
            ->take(18)
            ->get(['id', 'medicine_name', 'introduction', 'slug', 'photo','type','medicine_type']);


        return response()->json($medicines);
    }


}