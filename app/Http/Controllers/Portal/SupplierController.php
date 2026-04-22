<?php

namespace App\Http\Controllers\Portal;
use PDF;
use Exception;
use App\Models\User;
use App\Models\Profile;
use App\Models\SupplierDue;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Helpers\ErrorTryCatch;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class SupplierController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:supplier-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:supplier-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:supplier-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:supplier-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            $User = $this->User;
                $query = User::whereUser_type('Supplier')->latest();
                   $data= AuthService::authFilter($query);
            if ($request->ajax()) {
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                            $btn = '<a href=' . route(request()->segment(1) . '.supplier.show', (encrypt($data->id))) . ' class="btn btn-info btn-sm waves-effect" style="width:30px; padding: 5px"><i class="fa fa-eye"></i></a>';
                        $btn .= '<a href=' . route(request()->segment(1) . '.supplierPdf', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:30px; padding: 5px;  margin-left:2px"><i class="fas fa-file-pdf"></i></a>';
                        if ($User->can('supplier-edit')) {
                        $btn .= '<a href=' . route(request()->segment(1) . '.supplier.edit', (encrypt($data->id))) . ' class="btn btn-warning btn-sm waves-effect" style="width:30px; padding: 5px;  margin-left:2px"><i class="fa fa-edit"></i></a>';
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
                ['link' => route(request()->segment(1) . '.supplier.index'), 'name' => "Supplier"],
                ['name' => 'List'],
            ];

            return view('backend.common.suppliers.index', compact('breadcrumbs'));
        } catch (Exception $e) {
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }



    public function create()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.supplier.index'), 'name' => "Supplier"],
            ['name' => 'Create'],
        ];
        return view('backend.common.suppliers.create', compact('breadcrumbs'));
    }


    public function store(Request $request)
    {
       $this->validate($request, [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|numeric|digits:11|unique:users,phone',
            'password' => 'required|min:6|max:40',
            'image' => 'required',
            'gender' => 'required',
            'address' => 'required',

        ]);


        try {
            DB::beginTransaction();
         $referId = IdGenerator::generate(['table' => 'users', 'field' => 'id_number', 'length' => 8, 'prefix' => 'Sup', 'reset_on_prefix_change' => true]);
        $name = $request->name;
        $password = Hash::make($request->password);
        $paid = $request->paid?:0;
        $due = $request->due?:0;
        $user = new User();
        $user->name = $name;
        $user->user_type = "Supplier";
        $user->email = $request->email;
        $user->id_number = $referId;
        $user->email_verified_at = now();
        $user->total_due = $due;
        $user->total_paid = $paid;
        $user->total_balance =$due-$paid;
        $user->phone = $request->phone;
        $user->status = $request->status;
        $user->address = $request->address;
        $user->image = $request->image;
        $user->ip_address = $request->ip();
        $user->password = $password;
        $user->user_id = Auth::id();
        $user->created_user_id = Auth::id();
        $user->updated_user_id = Auth::id();
        if ($user->save()) {
             $user->assignRole($request->input('Supplier'));
            $profile = new Profile();
            $profile->user_id = $user->id;
            $profile->gender = $request->gender;
            $profile->save();

        }


            if(filled($paid) || filled($due)){
            $supplierdue = new SupplierDue();
            $supplierdue->invoice_no = IdGenerator::generate(['table' => 'supplier_dues', 'field' => 'invoice_no', 'length' => 8, 'prefix' => 'Sup', 'reset_on_prefix_change' => true]);
            $supplierdue->supplier_id = $user->id;
            $supplierdue->payment_method = 'Cash';
            $supplierdue->paid = $paid;
            $supplierdue->due = $due;
            $supplierdue->note = 'Supplier Previous Summations';
            $supplierdue->user_id = $this->User->user_id;
            $supplierdue->created_user_id = $this->User->id;
            $supplierdue->updated_user_id = $this->User->id;
            $supplierdue->save();
           }
            DB::commit();
            Toastr::success("Supplier Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.supplier.index');
        } catch (Exception $e) {
            DB::rollBack();
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function show($id)
    {
        try {

                $supplier = User::with('supplierdue')->findOrFail(decrypt($id));
            return view('backend.common.suppliers.show', compact('supplier'));
    } catch (Exception $e) {
        $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
        Toastr::error($response['message'], "Error");
        return back();
    }
    }

    public function edit($id)
    {

        try {

            $data = User::findOrFail(decrypt($id));
            return view('backend.common.suppliers.edit')->with('supplier', $data);
        } catch (Exception $e) {
            DB::rollBack();
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required|min:3|max:100',   'email' => [
                    'required','email',
                    Rule::unique('users')->ignore($id)->where(function ($query) {
                        return $query->where('user_id', Auth::id());
                    }),
                ],
             'phone' => [
                    'required','numeric','digits:11',
                    Rule::unique('users')->ignore($id)->where(function ($query) {
                        return $query->where('user_id', Auth::id());
                    }),
                ],
            'image' => 'required',
            'gender' => 'required',
            'address' => 'required',

        ]);


        try {

            DB::beginTransaction();
            $password = Hash::make($request->password);
            $user = user::find($id);
            $user->name = $request->name;
            $user->user_type = "Supplier";
            $user->email = $request->email;
            $user->email_verified_at = now();
            $user->phone = $request->phone;
            $user->status = $request->status;
            $user->address = $request->address;
            $user->image = $request->image;
            $user->ip_address = $request->ip();
            $user->password = $password;
            $user->user_id = Auth::id();
            $user->created_user_id = Auth::id();
            $user->updated_user_id = Auth::id();
            $user->save();

            DB::commit();
            Toastr::success("Supplier Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.supplier.index');
        } catch (Exception $e) {
            DB::rollBack();
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }






    public function destroy(User  $category)
    {
        //
    }
    public function updateStatus(Request $request)
    {
        $category = user::findOrFail($request->id);
        $category->status = $request->status;
        $category->updated_user_id = Auth::id();
        if ($category->save()) {
            return 1;
        }
        return 0;
    }

    public function supplierPdf($id)
    {
        try {

            $User = $this->User;
            $supplier = User::with('supplierdue')->findOrFail(decrypt($id));
            $pdf = PDF::loadView('backend.common.suppliers.pdf', compact('supplier'));
            return $pdf->stream('supplier_' . now() . '.pdf');

    } catch (Exception $e) {
        $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
        Toastr::error($response['message'], "Error");
        return back();
    }
    }





}
