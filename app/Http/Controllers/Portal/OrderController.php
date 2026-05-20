<?php

namespace App\Http\Controllers\Portal;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Service\AuthService;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    private $User;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:order-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:order-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:order-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:order-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
       
        try {
            if ($request->ajax()) {
                $query = Order::with('customer', 'user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('invoice_no', 'like', '%' . $keyword . '%')
                          ->orWhere('date', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->latest()->paginate($limit);
            }

            return view('backend.common.orders.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.orders.create');
    }

    public function duplicate()
    {
        return view('backend.common.orders.duplicate');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            
            'customer_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'date' => 'required',
            'payment_status' => 'required',
            'payment_method' => 'required',
            'sub_total' => 'required|numeric',
            'grand_total' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();
            $order = new Order();
            $order->invoice_no =  IdGenerator::generate(['table' => 'orders', 'field' => 'invoice_no', 'length' => 10, 'prefix' => 'INV-']);
            $order->customer_id = $request->customer_id;
            $order->service_id = $request->service_id;
            $order->date = $request->date;
            $order->payment_status = $request->payment_status;
            $order->note = $request->note;
            $order->discount = $request->discount ?? 0;
            $order->sub_total = $request->sub_total ?? 0;
            $order->payment_method = $request->payment_method;
            $order->payment_details = $request->payment_details;
            $order->working_address = $request->working_address; 
            $order->is_seen = 1;
            $order->paid = $request->paid ?? 0;
            $order->due = $request->due ?? 0;
            $order->total_days = $request->total_days ?? 0;
            $order->grand_total = $request->grand_total ?? 0;
            $order->is_seen = $request->is_seen ?? 0;
            $order->created_user_id = Auth::id();
            $order->updated_user_id = Auth::id();
            $order->save();
            Service::find($request->service_id)->increment('total_orders');

            DB::commit();
            return response()->json(['success' => true], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Order::with('customer', 'user','service')->findOrFail($id);
            $data->is_seen = 1;
            $data->save();
            return response()->json($data);
        }

        return view('backend.common.orders.edit');
    }
    public function show(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Order::with('customer', 'user','service')->findOrFail($id);
            $data->is_seen = 1;
            $data->save();
            return response()->json($data);
        }

        return view('backend.common.orders.show');
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'service_id' => 'required|exists:services,id',
            'date' => 'required',
            'payment_status' => 'required',
            'payment_method' => 'required',
            'sub_total' => 'required|numeric',
            'grand_total' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();
            $order = Order::findOrFail($id);
            if ($order->service_id != $request->service_id) {
                Service::find($order->service_id)->decrement('total_orders');
                Service::find($request->service_id)->increment('total_orders');
            }
            $order->service_id = $request->service_id;
            $order->date = $request->date;
            $order->payment_status = $request->payment_status;
            $order->note = $request->note;
            $order->discount = $request->discount ?? 0;
            $order->sub_total = $request->sub_total ?? 0;
            $order->payment_method = $request->payment_method;
            $order->payment_details = $request->payment_details;
            $order->working_address = $request->working_address;
            $order->paid = $request->paid ?? 0;
            $order->is_seen = 1;
            $order->due = $request->due ?? 0;
            $order->total_days = $request->total_days ?? 0;
            $order->grand_total = $request->grand_total ?? 0;
            $order->is_seen = $request->is_seen ?? 0;
            $order->updated_user_id = Auth::id();
            $order->save();

            DB::commit();
            return response()->json(['success' => true], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $this->validate($request, [
            'payment_status' => 'sometimes|in:Paid,Due,Partial,Pending,Cancelled',
            'status'         => 'sometimes|in:0,1,2,3',
        ]);

        try {
            $order = Order::findOrFail($id);

            if ($request->has('payment_status')) {
                $order->payment_status = $request->payment_status;
            }
            if ($request->has('status')) {
                $order->status = $request->status;
            }

            $order->updated_user_id = Auth::id();
            $order->save();

            return response()->json([
                'success'        => true,
                'payment_status' => $order->payment_status,
                'status'         => $order->status,
            ]);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();
            return response()->json(['success' => true], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function allCustomer()
    {
        try {
            $customers = User::whereStatus(1)->whereUserType('Customer')->select('id', 'name')->get();
            return response()->json($customers, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
