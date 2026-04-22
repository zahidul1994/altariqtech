<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\Locations\Thana;

class ThanaController extends Controller
{
 
   
    public function allThana()
    {
        try {
            $thana = Thana::whereStatus(1)->select('id', 'bnthana')->get();
            return response()->json($thana, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function getThanaByDistrict($districtId)
    {
        try {
            $thana = Thana::where('district_id', $districtId)->select('id', 'bnthana')->get();
            return response()->json($thana, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}