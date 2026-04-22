<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Size;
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

class SizeController extends Controller
{
     private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:size-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:size-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:size-edit', ['only' => ['edit', 'update','updateStatus']]);
        $this->middleware('permission:size-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {


        try {
            $User = $this->User;

            if ($User->user_type == 'Superadmin') {
                $data = Size::with('user')->latest();
            } elseif($User->user_type == 'Admin') {
                $data = Size::with('user')->wheresuperadmin_id($this->User->id)->latest();
            } else {
                $data = Size::with('user')->wheresuperadmin_id($this->User->user_id)->latest();

            }
            if ($request->ajax()) {

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('size-edit')) {
                            $btn = '<a href=' . route(request()->segment(1) . '.size.edit', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-edit"></i></a>';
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
                    ->addColumn('products', function ($data) {
                        $products = Product::where('sizes',$data->id)->count();
                            return '<div class="form-check form-switch">'.'<a href=' . url(request()->segment(1) . '/brand-products', (encrypt($data->id))) . ' class="btn btn-primary btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-eye"> ('.$products.')'.'</i></a> </div>';

                    })
                   ->rawColumns(['products','action', 'status'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.size.index'), 'name' => "Size"],
                ['name' => 'List'],
            ];

            return view('backend.common.sizes.index',compact('breadcrumbs'));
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
            ['link' => route(request()->segment(1) . '.size.index'), 'name' => "Size"],
            ['name' => 'Create'],
        ];
        return view('backend.common.sizes.create',compact('breadcrumbs'));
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
               'size' => ['required','min:1',
                'max:198', Rule::unique('sizes')->where(function ($query){
                        return $query->where('user_id', Auth::user()->id);
                    })
                ]
                ],
            [
                'size.unique' => "The Size name field need to be unique",
                'size.required' => "The Size name field is required",
                'size.min' => "The Size Minimum field length 1",
                'size.max' => "The Size Maximum field length 100",

            ]);
        }
        else{
            $this->validate($request,
            [
              'status' => 'required|min:0|max:100',
                'size' => ['required','min:1',
                'max:198', Rule::unique('sizes')->where(function ($query) {
                        return $query->where('superadmin_id', Auth::user()->user_id);
                    })
                ]
                ],
            [
                'size.unique' => "The Size name field need to be unique",
                'size.required' => "The Size name field is required",
                'size.min' => "The Size Minimum field length 1",
                'size.max' => "The Size Maximum field length 10",




            ]
        );
        }

        try {
            DB::beginTransaction();
            $size = new Size();
            $size->size = $request->size;
           $size->superadmin_id = $this->User->id;
           $size->save();
            DB::commit();
            if ($request->has('saveandback')) {
                Toastr::success("Size Created Successfully  Done. Add  Another Size", "Success");
                return redirect()->back();
            } else {
                Toastr::success("Size Created Successfully", "Success");
                return redirect()->route(request()->segment(1) . '.size.index');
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
                $data = Size::whereuser_id($User->id)->findOrFail($id);
            } else {
                $data = Size::findOrFail($id);
            }
            return view('backend.common.sizes.show')->with('slider', $data);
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
                $data = Size::findOrFail(decrypt($id));
            }
            elseif ($User->user_type == 'Admin') {
                $data = Size::wheresuperadmin_id($User->id)->findOrFail(decrypt($id));
            }
             else {
                $data = Size::wheresuperadmin_id($User->user_id)->findOrFail(decrypt($id));
            }
            return view('backend.common.sizes.edit')->with('size', $data);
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
                'size' => ['required','min:1',
                'max:198', Rule::unique('sizes')->ignore($id, 'id')->where(function ($query){
                        return $query->where('user_id', Auth::user()->id);
                    })
                ]
                ],
            [
                'size.unique' => "The Size name field need to be unique",
                'size.required' => "The Size name field is required",
                'size.min' => "The Size Minimum field length 1",
                'size.max' => "The Size Maximum field length 10",




            ]);
        }
        else{
            $this->validate($request,
            [

                'size' => ['required','min:1',
                'max:198', Rule::unique('sizes')->ignore($id, 'id')->where(function ($query) {
                        return $query->where('superadmin_id', Auth::user()->user_id);
                    })
                ]
                ],
            [
                  'size.unique' => "The Size name field need to be unique",
                'size.required' => "The Size name field is required",
                'size.min' => "The Size Minimum field length 1",
                'size.max' => "The Size Maximum field length 10",

            ]
        );
        }

        try {
            DB::beginTransaction();
            $size = Size::find($id);
            $size->size = $request->size;
           $size->superadmin_id = $this->User->id;
           $size->status = $request->status;
           $size->save();
            DB::commit();
           Toastr::success("Size Update Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.size.index');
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
    public function destroy(Size  $category)
    {
        //
    }
    public function updateStatus(Request $request)
    {
        $category = Size::findOrFail($request->id);
        $category->status = $request->status;
        $category->superadmin_id = Auth::id();
        if ($category->save()) {
            return 1;
        }
        return 0;
    }
}
