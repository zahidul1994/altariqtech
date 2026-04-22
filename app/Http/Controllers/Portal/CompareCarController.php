<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Car;
use App\Models\CompareCar;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class CompareCarController extends Controller
{
     private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:compare-car-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:compare-car-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:compare-car-edit', ['only' => ['edit', 'update','updateStatus']]);
        $this->middleware('permission:compare-car-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
                     
         $cars=Car::whereStatus(1)->pluck('car_title','id');
         $compareCar= CompareCar::firstOrFail();
        
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.compare-car.index'), 'name' => "Car Compare"],
                ['name' => 'List'],
            ];

            return view('backend.common.compare_cars.index',compact('breadcrumbs','cars','compareCar'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
          'car_ids.*' => 'required',
        ], [
            'car_ids.*.required' => 'Please select at least two cars to compare.',
        ]);

        try {
            $compareCar = CompareCar::first();
             $compareCar->home_compare_car_ids = json_encode($request->car_ids);
            $compareCar->save();

            Toastr::success('Compare cars updated successfully', 'Success');
            return redirect()->route(request()->segment(1) . '.compare-car.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), 'Error');
            return redirect()->back();
        }

    }
    }

