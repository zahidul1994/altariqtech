<?php

namespace App\Http\Controllers\Portal;

use Exception;
use App\Models\Brand;
use App\Service\AuthService;
use Illuminate\Http\Request;
use Sohibd\Laravelslug\Generate;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class BrandController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:brand-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:brand-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:brand-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:brand-delete', ['only' => ['destroy']]);
        $this->middleware('permission:brand-order-sequence', ['only' => ['brandOrderSequence','brandOrderSequenceUpdate']]);
    }
    public function index(Request $request)
    {


        try {
            $User = $this->User;
           $query = Brand::with('user');
           $data= AuthService::authFilter($query);
            if ($request->ajax()) {

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('brand-edit')) {
                            $btn = '<a href=' . url('brand', $data->slug) . ' class="btn btn-info btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-eye"></i></a>  <a target="_blank" href=' . route(request()->segment(1) . '.brand.edit', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-edit"></i></a>'
                            ;
                        }
                        $btn .= '</span>';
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
                        return '<a title="Click for View" data-lightbox="roadtrip" href="' . ($data->image) . '"><img id="demo-test-gallery" class="border-radius-lg shadow demo-gallery" src="' . ($data->image) . '" height="40px" width="40px"  />';
                    })
                    ->rawColumns(['image', 'action', 'status'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.brand.index'), 'name' => "Brand"],
                ['name' => 'List'],
            ];

            return view('backend.common.brands.index', compact('breadcrumbs'));
        } catch (Exception $e) {

            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function create()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.brand.index'), 'name' => "Brand"],
            ['name' => 'Create'],
        ];
        return view('backend.common.brands.create', compact('breadcrumbs'));
    }


    public function store(Request $request)
    {


        $this->validate($request, [

            'brand_name' => 'required|max:198|unique:brands,brand_name',
            'slug' => 'required|min:1|max:198|unique:brands,slug',
            'address' => 'required|min:1|max:290',
            'company_name' => 'required|min:1|max:40',
            'status' => 'required',
            'available' => 'required',
            'brand_type' => 'required',
            'image' => 'required',


        ]);


        try {

            DB::beginTransaction();
            $brand = new Brand();
            $brand->brand_name = $request->brand_name;
            $brand->slug = Generate::Bnslug($request->slug);
            $brand->image = $request->image;
            $brand->cover_image = $request->cover_image;
            $brand->company_name = $request->company_name;
             $brand->order_sequence = $request->order_sequence;
             $brand->ev_sequence = $request->ev_sequence;
             $brand->available = $request->available;
            $brand->brand_type = $request->brand_type;
            $brand->address = $request->address;
            $brand->meta_title = $request->meta_title;
            $brand->meta_description = $request->meta_description;
            $brand->keyword = $request->keyword;
            $brand->json_schema = $request->json_schema;
            $brand->introduction = $request->introduction;
            $brand->description = $request->description;
            $brand->user_id = $this->User->id;
            $brand->created_user_id = $this->User->id;
            $brand->updated_user_id = $this->User->id;
            $brand->status = $request->status;
            $brand->save();
            DB::commit();
            Toastr::success("Brand Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.brand.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    
    public function show($id)
    {
       
    }

    public function edit($id)
    {

        try {
            $User = $this->User;
            if ($User->user_type == 'Staff') {
                $data = Brand::wheruser_id($User->id)->findOrFail(decrypt($id));
            } else {
                $data = Brand::findOrFail(decrypt($id));
            }
            return view('backend.common.brands.edit')->with('brand', $data);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
       
    }


    public function update(Request $request, $id)
    {


        $this->validate($request, [
            'brand_name' => 'required|max:198|unique:brands,brand_name,' . $id,
            'slug' => 'required|min:1|max:198|unique:brands,slug,' . $id,
            'address' => 'required|min:1|max:290',
            'company_name' => 'required|min:1|max:40',
            'status' => 'required',
            'available' => 'required',
            'brand_type' => 'required',
            'image' => 'required',


        ]);


        try {

            DB::beginTransaction();
            $brand = Brand::findOrFail($id);
            $brand->brand_name = $request->brand_name;
            $brand->slug = Generate::Bnslug($request->slug);
            $brand->image = $request->image;
            $brand->cover_image = $request->cover_image;
            $brand->company_name = $request->company_name;
             $brand->order_sequence = $request->order_sequence;
             $brand->ev_sequence = $request->ev_sequence;
             $brand->available = $request->available;
            $brand->brand_type = $request->brand_type;
            $brand->address = $request->address;
            $brand->meta_title = $request->meta_title;
            $brand->meta_description = $request->meta_description;
            $brand->keyword = $request->keyword;
            $brand->json_schema = $request->json_schema;
            $brand->introduction = $request->introduction;
            $brand->description = $request->description;
            $brand->updated_user_id = $this->User->id;
            $brand->status = $request->status;
            $brand->save();
            DB::commit();
            Toastr::success("Brand Updated Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.brand.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }
   
    public function destroy(Brand  $category)
    {
        //
    }
    public function updateStatus(Request $request)
    {
        $category = Brand::findOrFail($request->id);
        $category->status = $request->status;
        $category->updated_user_id = Auth::id();
        if ($category->save()) {
            return 1;
        }
        return 0;
    }


public function brandOrderSequence(){
     try {
            $data = Brand::whereBrand_type('All')->orderBy('order_sequence','ASC')->get();
            return view('backend.common.brands.brand_sequence')->with('brands', $data);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
}


 public function brandOrderSequenceUpdate(Request $request)
    {
        $brands = Brand::whereBrand_type('All')->get();

        foreach ($brands as $brand) {

            foreach ($request->order as $order) {

                if ($order['id'] == $brand->id) {
                $brand->order_sequence = $order['order_sequence'];
                $brand->updated_user_id = Auth::id();
                $brand->save();
                }
            }
        }

        return response(['message' => 'Update Successfully'], 200);
    
}




public function evBrandOrderSequence(){
     try {
            $data = Brand::whereBrand_type('Ev')->orderBy('ev_sequence','ASC')->get();
            return view('backend.common.brands.ev_sequence')->with('brands', $data);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
}

 public function evBrandOrderSequenceUpdate(Request $request)
    {
        $brands = Brand::whereBrand_type('Ev')->get();

        foreach ($brands as $brand) {

            foreach ($request->order as $order) {

                if ($order['id'] == $brand->id) {
                $brand->ev_sequence = $order['ev_sequence'];
                $brand->updated_user_id = Auth::id();
                $brand->save();
                }
            }
        }

        return response(['message' => 'Update Successfully'], 200);
    
}


}
