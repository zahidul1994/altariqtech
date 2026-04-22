<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\Locations\District;

class DistrictController extends Controller
{
 
   
    public function allDistrict()
    {
        try {
            $district = District::whereStatus(1)->select('id', 'bndistrict')->get();
            return response()->json($district, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
    public function getDistrictByDivision($divisionId)
    {
        try {
            $district = District::where('division_id', $divisionId)->select('id', 'bndistrict')->get();
            return response()->json($district, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}