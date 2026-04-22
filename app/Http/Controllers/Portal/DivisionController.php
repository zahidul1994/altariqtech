<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\Locations\Division;

class DivisionController extends Controller
{
 
   
    public function allDivision()
    {
        try {
            $division = Division::whereStatus(1)->select('id', 'bndivision')->get();
            return response()->json($division, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
    public function getDivisionByCountry($countryId)
    {
        try {
            $division = Division::whereStatus(1)->where('country_id', $countryId)->select('id', 'bndivision')->get();
            return response()->json($division, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}