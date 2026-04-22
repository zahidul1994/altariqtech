<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\Locations\Country;




class CountryController extends Controller
{
 
   
    public function allCountry()
    {
        try {
            $country = Country::select('id', 'country')->get();
            return response()->json($country, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}