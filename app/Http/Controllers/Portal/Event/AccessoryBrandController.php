<?php

namespace App\Http\Controllers\Portal\Motorcycle;
use Exception;
use App\Models\Partsbrand;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;


class AccessoryBrandController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:motorcycle-accessory-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:motorcycle-accessory-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:motorcycle-accessory-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:motorcycle-accessory-delete', ['only' => ['destroy']]);
    }
   
    public function allBrand()
    {
        
        try {
            $data=Partsbrand::select('id','partsbrandname')->get();
            return response()->json($data);
        } catch (Exception $e) {
           return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }




   
}