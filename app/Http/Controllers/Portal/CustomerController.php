<?php

namespace App\Http\Controllers\Portal;

use PDF;
use Exception;
use App\Models\User;
use App\Helpers\Helper;
use App\Models\Profile;
use App\Models\CustomerDue;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Helpers\ErrorTryCatch;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class CustomerController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:customer-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:customer-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customer-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:customer-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            $User = $this->User;

            $query = User::whereUser_type('Customer')->latest();
            $data = AuthService::authFilter($query);
            if ($request->ajax()) {

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        $btn = '<a href=' . route(request()->segment(1) . '.customer.show', (encrypt($data->id))) . ' class="btn btn-info btn-sm waves-effect" style="width:30px; padding: 5px"><i class="fa fa-eye"></i></a>';

                        $btn .= '<a href=' . route(request()->segment(1) . '.customerPdf', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:30px; padding: 5px;  margin-left:2px"><i class="fas fa-file-pdf"></i></a>';
                        if ($User->can('supplier-edit')) {
                            $btn .= '<a href=' . route(request()->segment(1) . '.customer.edit', (encrypt($data->id))) . ' class="btn btn-warning btn-sm waves-effect" style="width:30px; padding: 5px;  margin-left:2px"><i class="fa fa-edit"></i></a>';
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
                ['link' => route(request()->segment(1) . '.customer.index'), 'name' => "Customer"],
                ['name' => 'List'],
            ];

            return view('backend.common.customers.index', compact('breadcrumbs'));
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
            ['link' => route(request()->segment(1) . '.customer.index'), 'name' => "Customer"],
            ['name' => 'Create'],
        ];
        return view('backend.common.customers.create', compact('breadcrumbs'));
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
            $referId = IdGenerator::generate(['table' => 'users', 'field' => 'id_number', 'length' => 8, 'prefix' => 'Cus', 'reset_on_prefix_change' => true]);
            $name = $request->name;
            $password = Hash::make($request->password);
            $paid = $request->paid ?: 0;
            $due = $request->due ?: 0;
            $user = new User();
            $user->name = $name;
            $user->user_type = "Customer";
            $user->email = $request->email;
            $user->id_number = $referId;
            $user->email_verified_at = now();
            $user->total_due = $due;
            $user->total_paid = $paid;
            $user->total_balance = $due - $paid;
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
                $user->assignRole($request->input('Customer'));
                $profile = new Profile();
                $profile->user_id = $user->id;
                $profile->gender = $request->gender;
                $profile->save();
            }


            if (filled($paid) || filled($due)) {
                $customerdue = new CustomerDue();
                $customerdue->invoice_no = IdGenerator::generate(['table' => 'customer_dues', 'field' => 'invoice_no', 'length' => 8, 'prefix' => 'Sup', 'reset_on_prefix_change' => true]);
                $customerdue->customer_id = $user->id;
                $customerdue->payment_method = 'Cash';
                $customerdue->paid = $paid;
                $customerdue->due = $due;
                $customerdue->note = 'Customer Previous Summations';
                $customerdue->user_id = $this->User->user_id;
                $customerdue->created_user_id = $this->User->id;
                $customerdue->updated_user_id = $this->User->id;
                $customerdue->save();
            }
            DB::commit();
            Toastr::success("Customer Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.customer.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function show($id)
    {
        try {
            $User = $this->User;
            if ($User->user_type == 'Admin') {
                $data = User::with('customerdue')->whereadmin_id($User->id)->findOrFail(decrypt($id));
            } else {
                $data = User::with('customerdue')->findOrFail(decrypt($id));
            }
            return view('backend.common.customers.show')->with('customer', $data);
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
                $data = User::findOrFail(decrypt($id));
            } elseif ($User->user_type == 'Admin') {
                $data = User::whereadmin_id($User->id)->findOrFail(decrypt($id));
            } else {
                $data = User::whereadmin_id($User->user_id)->findOrFail(decrypt($id));
            }
            return view('backend.common.customers.edit')->with('customer', $data);
        } catch (\Exception $e) {
            DB::rollBack();
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }


    public function update(Request $request, $id)
    {
        if ($this->User->user_type == 'Admin') {
            $adminId = Auth::id();
        } else {
            $adminId = Auth::user()->user_id;
        }

        $this->validate($request, [
            'name' => 'required|min:3|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($id)->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                }),
            ],
            'phone' => [
                'required',
                'numeric',
                'digits:11',
                Rule::unique('users')->ignore($id)->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                }),
            ],
            'image' => 'required',
            'gender' => 'required',
            'address' => 'required',

        ]);

        try {
            $password = Hash::make($request->password);
            DB::beginTransaction();
            $user = User::find($id);
            $user->name = $request->name;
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
            if ($user->save()) {
                $user->assignRole($request->input('Customer'));
                $profile = new Profile();
                $profile->user_id = $user->id;
                $profile->gender = $request->gender;
                $profile->save();
            }


            DB::commit();
            Toastr::success("Customer Update Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.customer.index');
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
    public function destroy(Customer  $customer)
    {
        //
    }
    public function updateStatus(Request $request)
    {
        $category = Customer::findOrFail($request->id);
        $category->status = $request->status;
        $category->updated_user_id = Auth::id();
        if ($category->save()) {
            return 1;
        }
        return 0;
    }

    public function customerPdf($id)
    {
        try {
            $User = $this->User;
            if ($User->user_type == 'Admin') {
                $customer = Customer::with('customerdue')->whereadmin_id($User->id)->findOrFail(decrypt($id));
            } else {
                $customer = Customer::with('customerdue')->findOrFail(decrypt($id));
            }
            $pdf = PDF::loadView('backend.common.customers.pdf', compact('customer'));
            return $pdf->stream('customer_' . now() . '.pdf');
        } catch (\Exception $e) {
            DB::rollBack();
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }
}
