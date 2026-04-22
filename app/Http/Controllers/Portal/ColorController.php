<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Color;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Helpers\ErrorTryCatch;
use Illuminate\Validation\Rule;
use Sohibd\Laravelslug\Generate;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class ColorController extends Controller
{
     private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:color-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:color-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:color-edit', ['only' => ['edit', 'update','updateStatus']]);
        $this->middleware('permission:color-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {


        try {
            $User = $this->User;

            if ($User->user_type == 'Superadmin') {
                $data = Color::with('user')->latest();
            } elseif($User->user_type == 'Admin') {
                $data = Color::with('user')->wheresuperadmin_id($this->User->id)->latest();
            } else {
                $data = Color::with('user')->wheresuperadmin_id($this->User->user_id)->latest();

            }
            if ($request->ajax()) {

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('color-edit')) {
                            $btn = '<a href=' . route(request()->segment(1) . '.color.edit', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-edit"></i></a>';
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
                    
                   ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.color.index'), 'name' => "Color"],
                ['name' => 'List'],
            ];

            return view('backend.common.colors.index',compact('breadcrumbs'));
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.color.index'), 'name' => "Color"],
            ['name' => 'Create'],
        ];
        return view('backend.common.colors.create',compact('breadcrumbs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($this->User->user_type=='Admin'){
        $this->validate($request,
            [
               'color_name' => ['required','min:1',
                'max:198', Rule::unique('colors')->where(function ($query){
                        return $query->where('user_id', Auth::user()->id);
                    })
                ]
                ],
            [
                'color_name.unique' => "The Color name field need to be unique",
                'color_name.required' => "The Color name field is required",
                'color_name.min' => "The Color Minimum field length 1",
                'color_name.max' => "The Color Maximum field length 100",

            ]);
        }
        else{
            $this->validate($request,
            [
              'status' => 'required|min:0|max:100',
                'color_name' => ['required','min:1',
                'max:198', Rule::unique('colors')->where(function ($query) {
                        return $query->where('superadmin_id', Auth::user()->user_id);
                    })
                ]
                ],
            [
                'color_name.unique' => "The Color name field need to be unique",
                'color_name.required' => "The Color name field is required",
                'color_name.min' => "The Color Minimum field length 1",
                'color_name.max' => "The Color Maximum field length 10",




            ]
        );
        }

        try {
            DB::beginTransaction();
            $color = new Color();
            $color->color_name = $request->color_name;
           $color->superadmin_id = $this->User->id;
           $color->save();
            DB::commit();
            if ($request->has('saveandback')) {
                Toastr::success("Color Created Successfully  Done. Add  Another Color", "Success");
                return redirect()->back();
            } else {
                Toastr::success("Color Created Successfully", "Success");
                return redirect()->route(request()->segment(1) . '.color.index');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category   $category
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $User = $this->User;
            if ($User->user_type == 'Admin') {
                $data = Color::whereuser_id($User->id)->findOrFail($id);
            } else {
                $data = Color::findOrFail($id);
            }
            return view('backend.common.colors.show')->with('slider', $data);
        } catch (\Exception $e) {
            DB::rollBack();
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category   $category
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        try {
            $User = $this->User;
            if ($User->user_type == 'Superadmin') {
                $data = Color::findOrFail(decrypt($id));
            }
            elseif ($User->user_type == 'Admin') {
                $data = Color::wheresuperadmin_id($User->id)->findOrFail(decrypt($id));
            }
             else {
                $data = Color::wheresuperadmin_id($User->user_id)->findOrFail(decrypt($id));
            }
            return view('backend.common.colors.edit')->with('color', $data);
        } catch (\Exception $e) {
            DB::rollBack();
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }


    public function update(Request $request, $id)
    { if($this->User->user_type=='Admin'){
        $this->validate($request,
            [

               'status' => 'required|min:0|max:100',
                'color_name' => ['required','min:1',
                'max:198', Rule::unique('colors')->ignore($id, 'id')->where(function ($query){
                        return $query->where('user_id', Auth::user()->id);
                    })
                ]
                ],
            [
                'color_name.unique' => "The Color name field need to be unique",
                'color_name.required' => "The Color name field is required",
                'color_name.min' => "The Color Minimum field length 1",
                'color_name.max' => "The Color Maximum field length 10",




            ]);
        }
        else{
            $this->validate($request,
            [

                'color_name' => ['required','min:1',
                'max:198', Rule::unique('colors')->ignore($id, 'id')->where(function ($query) {
                        return $query->where('superadmin_id', Auth::user()->user_id);
                    })
                ]
                ],
            [
                  'color_name.unique' => "The Color name field need to be unique",
                'color_name.required' => "The Color name field is required",
                'color_name.min' => "The Color Minimum field length 1",
                'color_name.max' => "The Color Maximum field length 10",

            ]
        );
        }

        try {
            DB::beginTransaction();
            $color = Color::find($id);
            $color->color_name = $request->color_name;
           $color->superadmin_id = $this->User->id;
           $color->status = $request->status;
           $color->save();
            DB::commit();
           Toastr::success("Color Update Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.color.index');
        } catch (\Exception $e) {
            DB::rollBack();
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }





    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category   $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Color  $category)
    {
        //
    }
    public function updateStatus(Request $request)
    {
        $data = Color::findOrFail($request->id);
        $data->status = $request->status;
        $data->superadmin_id = Auth::id();
        if ($data->save()) {
            return 1;
        }
        return 0;
    }
}
