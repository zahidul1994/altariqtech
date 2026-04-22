<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Car;
use App\Models\TrendingCar;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Helpers\ErrorTryCatch;
use App\Models\ProductDiscount;
use App\Models\ShopCurrentStock;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Shared\Trend\Trend;

class TrendingCarController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:trending-car-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:trending-car-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:trending-car-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:trending-car-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

    try {
        $User = $this->User;
       $query = TrendingCar::join('cars','cars.id','trending_cars.car_id')->orderBy('trending_cars.order_sequence','ASC')
                ->select('trending_cars.user_id','trending_cars.id','trending_cars.status','cars.car_title','cars.slug','cars.image');
          $data=AuthService::authFilter($query);
          if ($request->ajax()) {
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('trending-car-edit')) {
                            $btn .= '<a href="' . route(request()->segment(1) . '.trending-car.edit', encrypt($data->id)) . '" class="btn btn-primary btn-sm m-1"><i class="fa fa-edit"></i></a>';
                            $btn .= '<form action="' . route(request()->segment(1) . '.trending-car.destroy', encrypt($data->id)) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="submit" class="btn btn-danger btn-sm m-1" onclick="return confirm(\'Are you sure you want to delete this item?\')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>';
                        }
                        
                        return $btn;
                    })
                   ->addColumn('status', function ($data) {
                        if ($data->status == 0) {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        } else {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" checked="" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        }
                    })
                    ->addColumn('image', function ($data) {
                        return '<a title="Click for Image Player"><img id="demo-test-gallery" class="border-radius-lg shadow " src="' . ($data->image) . '" height="40px" width="40px"  /></a>';
                    })
                    ->addColumn('link', function ($data) {
                        return '<a target="_blank" href=' . url('price', $data->slug) . ' class="btn btn-info btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-eye"></i></a>';
                    })
                    ->rawColumns(['action', 'status', 'image','link'])
                    ->make(true);
            }

            return view('backend.common.trending_cars.index');
        } catch (Exception $e) {
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
       
    }


    public function create()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.trending-car.index'), 'name' => "Trending Cars"],
            ['name' => 'Create'],
        ];
         $cars=Car::whereStatus(1)->pluck('car_title','id');
        return view('backend.common.trending_cars.create', compact('breadcrumbs','cars'));
    }

   
    public function store(Request $request)
    {
         $this->validate($request, [
                'car_id' => 'required|unique:trending_cars,car_id',
                'status' => 'required',
            ]
        );

         try {
            DB::beginTransaction();
            $trendingCar = new TrendingCar();
            $trendingCar->car_id = $request->car_id;
            $trendingCar->status = $request->status;
            $trendingCar->user_id = $this->User->id;
            $trendingCar->created_user_id = $this->User->id;
            $trendingCar->updated_user_id = $this->User->id;
            $trendingCar->save();
            DB::commit();
            Toastr::success("Trending Car Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.trending-car.index');

        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

public function edit($id)
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.trending-car.index'), 'name' => "Trending Cars"],
            ['name' => 'Edit'],
        ];
        $trendingCar = TrendingCar::findOrFail(decrypt($id));
        $cars = Car::whereStatus(1)->pluck('car_title', 'id');
        return view('backend.common.trending_cars.edit', compact('breadcrumbs', 'cars', 'trendingCar'));
    }

    
    public function update(Request $request, $id)
    {
         $this->validate($request, [
                'car_id' => 'required|unique:trending_cars,car_id,' . $id,
                'status' => 'required',
            ]
        );

         try {
            DB::beginTransaction();
            $trendingCar = TrendingCar::findOrFail($id);
            $trendingCar->car_id = $request->car_id;
            $trendingCar->status = $request->status;
           $trendingCar->updated_user_id = $this->User->id;
            $trendingCar->save();
            DB::commit();
            Toastr::success("Trending Car Updated Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.trending-car.index');

        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    
  
 public function updateStatus(Request $request)
    {
        $status = TrendingCar::findOrFail($request->id);
        $status->status = $request->status;
        $status->updated_user_id = Auth::id();
        if ($status->save()) {
            return 1;
        }
        return 0;
    }

    public function destroy($id)
    {
        TrendingCar::destroy(decrypt($id));
        Toastr::success("Trending Car Deleted Successfully", "Success");
        return back();
    }
public function trendingCarOrderSequence(){
     try {
            $data = TrendingCar::join('cars','cars.id','trending_cars.car_id')->where('trending_cars.status',1)->orderBy('trending_cars.order_sequence','ASC')->select('trending_cars.order_sequence','trending_cars.id','trending_cars.status','cars.car_name','cars.slug','cars.image','cars.regular_price')->get();
            return view('backend.common.trending_cars.trending_car_sequence')->with('trendingCars', $data);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
}

 public function trendingCarOrderSequenceUpdate(Request $request)
    {
        $trendingCars = TrendingCar::where('status', 1)->get();

        foreach ($trendingCars as $trendingCar) {

            foreach ($request->order as $order) {

                if ($order['id'] == $trendingCar->id) {
                $trendingCar->order_sequence = $order['order_sequence'];
                $trendingCar->updated_user_id = Auth::id();
                $trendingCar->save();
                }
            }
        }

        return response(['message' => 'Update Successfully'], 200);
    
}


  
}
