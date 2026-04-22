<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\ModelYear;
use App\Service\AuthService;
use Illuminate\Http\Request;
use Sohibd\Laravelslug\Generate;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;


class ModelYearController extends Controller
{
    private $User;
    function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:model-year-list', ['only' => ['index', 'store']]);
        $this->middleware('permission:model-year-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:model-year-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:model-year-delete', ['only' => ['destroy']]);
    }

  
    public function index(Request $request)
    {

        try {
            $User = $this->User;
           
            if ($request->ajax()) {
                $query=ModelYear::with('user');
                 $data= AuthService::authFilter($query);
                return Datatables::of($data)->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('model-year-edit')) {
                            $btn = '<a href=' . route(request()->segment(1) . '.model-year.edit', encrypt($data->id)) . ' class="btn btn-info btn-sm waves-effect" style="margin-left: 5px"><i class="fa fa-edit"></i></a>';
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
                        if ($data->image) {
                            return '<img src="' . ($data->image) . '" alt="Image" style="width: 50px; height: 50px;">';
                        } else {
                            return '<span class="text-danger">No Image</span>';
                        }
                    })
                    ->rawColumns(['action',  'status', 'image'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.model-year.index'), 'name' => "Model Year"],
                ['name' => 'List'],
            ];
            return view('backend.common.model_years.index', compact('breadcrumbs'));
        } catch (Exception $e) {
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

   
    public function create()
    {

        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.model-year.index'), 'name' => "Model Year List"],
            ['name' => 'Create']
        ];
      return view('backend.common.model_years.create', compact('breadcrumbs'));
    }

    public function store(Request $request)
    {
        
        $this->validate($request, [
            'model_year_name' => 'required|integer|unique:model_years',
            'slug' => 'required|min:1|max:100|unique:model_years',
             'order_sequence' => 'nullable|integer',
            'status' => 'required',
        ]);
        try {
         DB::beginTransaction();
            $saveData=new ModelYear();
            $saveData->user_id=Auth::id();
            $saveData->model_year_name=$request->model_year_name;
            $saveData->slug=Generate::Bnslug($request->slug);
            $saveData->image = $request->image?:'no photo';
            $saveData->meta_title = $request->meta_title;
            $saveData->meta_description = $request->meta_description;
            $saveData->keyword = $request->keyword;
            $saveData->json_schema = $request->json_schema;
            $saveData->introduction = $request->introduction;
            $saveData->description = $request->description;
            $saveData->status = $request->status;
            $saveData->created_user_id=Auth::id();
            $saveData->updated_user_id=Auth::id();
            $saveData->save();
        
        DB::commit();
        Toastr::success('Model Year Created Successfully ');
        return redirect()->route(request()->segment(1) . '.model-year.index');
      } catch (Exception $e) {
        DB::rollBack();
       Toastr::error($e->getMessage(), "Error");
        return back();
    }
    }

    public function edit($id)
    { 
         $data = ModelYear::find(decrypt($id));
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.model-year.index'), 'name' => "Model Year"],
            ['name' => 'Edit']
        ];

        return view('backend.common.model_years.edit', compact('data', 'breadcrumbs'));
    }

     public function update(Request $request, $id)
    {
        
       $this->validate($request, [
            'model_year_name' => 'required|integer|unique:model_years,model_year_name,' . $id,
            'slug' => 'required|min:1|max:100|unique:model_years,slug,' . $id,
            'order_sequence' => 'nullable|integer',
            'status' => 'required',
        ]);
        try {
         DB::beginTransaction();
            $saveData=ModelYear::find($id);
            $saveData->model_year_name=$request->model_year_name;
            $saveData->slug=Generate::Bnslug($request->slug);
            $saveData->image = $request->image;
            $saveData->meta_title = $request->meta_title;
            $saveData->meta_description = $request->meta_description;
            $saveData->keyword = $request->keyword;
            $saveData->json_schema = $request->json_schema;
            $saveData->introduction = $request->introduction;
            $saveData->description = $request->description;
            $saveData->status = $request->status;
            $saveData->updated_user_id=Auth::id();
            $saveData->save();
        
        DB::commit();
        Toastr::success('Model Year Updated Successfully ');
        return redirect()->route(request()->segment(1) . '.model-year.index');
      } catch (Exception $e) {
        DB::rollBack();
       Toastr::error($e->getMessage(), "Error");
        return back();
    }
    }
     public function updateStatus(Request $request)
    {
        $status = ModelYear::findOrFail($request->id);
        $status->status = $request->status;
        if ($status->save()) {
            return 1;
        }
        return 0;
    }
    public function destroy($id)
    {
        ModelYear::destroy($id);
        return redirect()->route('model-year.index')
            ->with('success', 'Role deleted successfully');
    }
}