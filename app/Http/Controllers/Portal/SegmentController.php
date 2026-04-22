<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Segment;
use App\Service\AuthService;
use Illuminate\Http\Request;
use Sohibd\Laravelslug\Generate;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;


class SegmentController extends Controller
{
    private $User;
    function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:segment-list', ['only' => ['index', 'store']]);
        $this->middleware('permission:segment-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:segment-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:segment-delete', ['only' => ['destroy']]);
    }

  
    public function index(Request $request)
    {

        try {
            $User = $this->User;
           
            if ($request->ajax()) {
                $query=Segment::with('user');
                 $data= AuthService::authFilter($query);
                return Datatables::of($data)->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('segment-edit')) {
                            $btn = '<a href=' . route(request()->segment(1) . '.segment.edit', encrypt($data->id)) . ' class="btn btn-info btn-sm waves-effect" style="margin-left: 5px"><i class="fa fa-edit"></i></a>';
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
                ['link' => route(request()->segment(1) . '.segment.index'), 'name' => "Segment"],
                ['name' => 'List'],
            ];
            return view('backend.common.segments.index', compact('breadcrumbs'));
        } catch (Exception $e) {
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

   
    public function create()
    {

        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.segment.index'), 'name' => "Segment List"],
            ['name' => 'Create']
        ];
      return view('backend.common.segments.create', compact('breadcrumbs'));
    }

    public function store(Request $request)
    {
        
        $this->validate($request, [
            'segment_name' => 'required|min:1|max:100|unique:segments',
            'slug' => 'required|min:1|max:100|unique:segments',
            'image' => 'nullable',
            'order_sequence' => 'nullable|integer',
            'status' => 'required',
        ]);
        try {
         DB::beginTransaction();
            $saveData=new Segment();
            $saveData->user_id=Auth::id();
            $saveData->segment_name=$request->segment_name;
            $saveData->slug=Generate::Bnslug($request->slug);
            $saveData->image = $request->image?:'no image';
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
        Toastr::success('Segment Created Successfully ');
        return redirect()->route(request()->segment(1) . '.segment.index');
      } catch (Exception $e) {
        DB::rollBack();
       Toastr::error($e->getMessage(), "Error");
        return back();
    }
    }

    public function edit($id)
    { 
         $data = Segment::find(decrypt($id));
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.segment.index'), 'name' => "Segment List"],
            ['name' => 'Edit']
        ];

        return view('backend.common.segments.edit', compact('data', 'breadcrumbs'));
    }

     public function update(Request $request, $id)
    {
        
       $this->validate($request, [
            'segment_name' => 'required|min:1|max:100|unique:segments,segment_name,' . $id,
            'slug' => 'required|min:1|max:100|unique:segments,slug,' . $id,
            'image' => 'nullable',
            'order_sequence' => 'nullable|integer',
            'status' => 'required',
        ]);
        try {
         DB::beginTransaction();
            $saveData=Segment::find($id);
            $saveData->segment_name=$request->segment_name;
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
        Toastr::success('Segment Updated Successfully ');
        return redirect()->route(request()->segment(1) . '.segment.index');
      } catch (Exception $e) {
        DB::rollBack();
       Toastr::error($e->getMessage(), "Error");
        return back();
    }
    }
     public function updateStatus(Request $request)
    {
        $status = Segment::findOrFail($request->id);
        $status->status = $request->status;
        if ($status->save()) {
            return 1;
        }
        return 0;
    }
    public function destroy($id)
    {
        Segment::destroy($id);
         return back();
    }
}