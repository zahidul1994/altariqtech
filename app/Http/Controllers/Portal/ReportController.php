<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Order;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\SaleReturn;
use App\Models\SaleDetails;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\DamageProduct;
use App\Models\StockTransfer;
use App\Helpers\ErrorTryCatch;
use App\Models\PurchaseReturn;
use App\Models\PurchaseDetails;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\DamageProductDetails;

use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;


class ReportController extends Controller
{
    private $User;
    function __construct()
    {

       
    }

    public function findReportingProduct(Request $request)
    {
        if ($request->has('q')) {

            if (Auth::user()->user_type == 'Superadmin') {
                $data = Product::wherestatus(1)->where(function ($query) use ($request) {
                    $query->where('product_full_name', 'like', '%' . $request->q . '%')->orWhere('barcode', 'like', '%' . $request->q . '%');
                })->select('id', 'product_full_name', 'barcode', 'product_name')->take(20)->get();
            } elseif (Auth::user()->user_type == 'Admin') {

                $data = Product::whereadmin_id(Auth::id())->wherestatus(1)->where(function ($query) use ($request) {
                    $query->where('product_full_name', 'like', '%' . $request->q . '%')->orWhere('barcode', 'like', '%' . $request->q . '%');
                })->select('id', 'product_full_name', 'barcode', 'product_name')->take(20)->get();
            } else {

                $data = Product::whereadmin_id(Auth::user()->user_id)->wherestatus(1)->where(function ($query) use ($request) {
                    $query->where('product_full_name', 'like', '%' . $request->q . '%')->orWhere('barcode', 'like', '%' . $request->q . '%');
                })->select('id', 'product_full_name', 'barcode', 'product_name')->take(20)->get();
            }

            return response()->json($data);
        }
    }
    public function findReportingCustomer(Request $request)
    {
        if ($request->has('q')) {

            if (Auth::user()->user_type == 'Superadmin') {
                $data = Customer::wherestatus(1)->where(function ($query) use ($request) {
                    $query->where('customer_name', 'like', '%' . $request->quotemeta . '%')->orWhere('customer_phone', 'like', '%' . $request->q . '%');
                })->select('id', 'customer_name', 'customer_phone', 'discount')->take(20)->get();
            } elseif (Auth::user()->user_type == 'Admin') {

                $data = Customer::whereadmin_id(Auth::id())->wherestatus(1)->where(function ($query) use ($request) {
                    $query->where('customer_name', 'like', '%' . $request->q . '%')->orWhere('customer_phone', 'like', '%' . $request->q . '%');
                })->select('id', 'customer_name', 'customer_phone', 'discount')->take(20)->get();
            } else {

                $data = Customer::whereadmin_id(Auth::user()->user_id)->wherestatus(1)->where(function ($query) use ($request) {
                    $query->where('customer_name', 'like', '%' . $request->q . '%')->orWhere('customer_phone', 'like', '%' . $request->q . '%');
                })->select('id', 'customer_name', 'customer_phone', 'discount')->take(20)->get();
            }

            return response()->json($data);
        }
    }



    public function accessoryOrderIndex()
    {
        try {
            return view('backend.common.reports.accessory_order_report.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function accessoryOrderShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $deliveryStatus = $request->delivery_status;
            $query=Order::with('customer','orderDetail')->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            if($deliveryStatus){
                $query->where('delivery_status',$deliveryStatus);
            }
            $orders = $query->latest()->get();
                return view('backend.common.reports.accessory_order_report.show', compact('orders', 'from', 'to', 'deliveryStatus'));
            

           
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }
    public function activityLogReportIndex()
    {
        try {
            return view('backend.common.reports.activity_log_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function activityLogReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $adminId = $request->user_id;

            $activityLogs = Activity::wherecauser_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"))->latest()->get();

            return view('backend.common.reports.activity_log_report.show', compact('activityLogs', 'from', 'to', 'adminId'));
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }


    public function purchaseReportIndex()
    {
        try {
            return view('backend.common.reports.purchase_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function purchaseReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $shop_id = $request->shop_id;
            $supplier_id = $request->supplier_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
                $data = Purchase::with('user', 'shop', 'supplier')->whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            } else {
                $adminId = Auth::user()->user_id;
                $data = Purchase::with('user', 'shop', 'supplier')->whereadmin_id($adminId)->whereshop_id(Auth::user()->shop_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            }
            if ($shop_id) {
                $data->where('shop_id', $shop_id);
            }
            if ($supplier_id) {
                $data->where('supplier_id', $supplier_id);
            }
            $purchases = $data->latest()->get();

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.purchase_report.show', compact('purchases', 'from', 'to', 'shop_id', 'supplier_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.purchase_report.pdf', compact('purchases'));
                return $pdf->stream('purchase_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function purchaseProductReportIndex()
    {
        try {
            return view('backend.common.reports.purchase_product_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function purchaseProductReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $product_id = $request->product_id;
            $previewtype = $request->previewtype;
            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
            } else {
                $adminId = Auth::user()->user_id;
            }
            if ($product_id) {
                $purchaseProducts = PurchaseDetails::whereadmin_id($adminId)->where('product_id', $product_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"))->latest()->get();
            } else {
                $purchaseProducts = PurchaseDetails::whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"))->latest()->get();
            }

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.purchase_product_report.show', compact(
                    'purchaseProducts',
                    'from',
                    'to',
                    'product_id',
                    'previewtype'
                ));
            } else {
                $pdf = PDF::loadView('backend.common.reports.purchase_product_report.pdf', compact('purchaseProducts'));
                return $pdf->stream('purchase_product_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }



    public function saleReportIndex()
    {
        try {
            return view('backend.common.reports.sale_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function saleReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $shop_id = $request->shop_id;
            $customer_id = $request->customer_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
                $data = Sale::with('user', 'shop', 'customer')->whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            } else {
                $adminId = Auth::user()->user_id;
                $data = Sale::with('user', 'shop', 'customer')->whereadmin_id($adminId)->whereshop_id(Auth::user()->shop_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            }

            if ($shop_id) {
                $data->where('shop_id', $shop_id);
            }

            if ($customer_id) {
                $data->where('customer_id', $customer_id);
            }
            $sales = $data->latest()->get();

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.sale_report.show', compact('sales', 'from', 'to', 'shop_id', 'customer_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.sale_report.pdf', compact('sales'));
                return $pdf->stream('sale_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function saleReturnReportIndex()
    {
        try {
            return view('backend.common.reports.sale_return_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function saleReturnReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $shop_id = $request->shop_id;
            $customer_id = $request->customer_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
                $data = SaleReturn::with('user', 'shop', 'customer')->whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            } else {
                $adminId = Auth::user()->user_id;
                $data = SaleReturn::with('user', 'shop', 'customer')->whereadmin_id($adminId)->whereshop_id(Auth::user()->shop_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            }

            if ($shop_id) {
                $data->where('shop_id', $shop_id);
            }

            if ($customer_id) {
                $data->where('customer_id', $customer_id);
            }
            $sales = $data->latest()->get();

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.sale_return_report.show', compact('sales', 'from', 'to', 'shop_id', 'customer_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.sale_return_report.pdf', compact('sales'));
                return $pdf->stream('sale_return_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }
    public function saleProductReportIndex()
    {
        try {
            return view('backend.common.reports.sale_product_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function saleProductReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $product_id = $request->product_id;
            $previewtype = $request->previewtype;
            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
            } else {
                $adminId = Auth::user()->user_id;
            }
            if ($product_id) {
                $saleProducts = SaleDetails::whereadmin_id($adminId)->where('product_id', $product_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"))->latest()->get();
            } else {
                $saleProducts = SaleDetails::whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"))->latest()->get();
            }

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.sale_product_report.show', compact(
                    'saleProducts',
                    'from',
                    'to',
                    'product_id',
                    'previewtype'
                ));
            } else {
                $pdf = PDF::loadView('backend.common.reports.sale_product_report.pdf', compact('saleProducts'));
                return $pdf->stream('sale_product_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function purchaseReturnReportIndex()
    {
        try {
            return view('backend.common.reports.purchase_return_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function purchaseReturnReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $shop_id = $request->shop_id;
            $supplier_id = $request->supplier_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
                $data = PurchaseReturn::with('user', 'shop', 'supplier')->whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            } else {
                $adminId = Auth::user()->user_id;
                $data = PurchaseReturn::with('user', 'shop', 'supplier')->whereadmin_id($adminId)->whereshop_id(Auth::user()->shop_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            }
            if ($shop_id) {
                $data->where('shop_id', $shop_id);
            }

            if ($supplier_id) {
                $data->where('supplier_id', $supplier_id);
            }
            $purchases = $data->latest()->get();

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.purchase_return_report.show', compact('purchases', 'from', 'to', 'shop_id', 'supplier_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.purchase_return_report.pdf', compact('purchases'));
                return $pdf->stream('purchase_return_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function damageReportIndex()
    {
        try {
            return view('backend.common.reports.damage_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }


    public function damageReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $shop_id = $request->shop_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
                $data = DamageProduct::with('user', 'shop')->whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            } else {
                $adminId = Auth::user()->user_id;
                $data = DamageProduct::with('user', 'shop')->whereadmin_id($adminId)->whereshop_id(Auth::user()->shop_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            }
            if ($shop_id) {
                $data->where('shop_id', $shop_id);
            }
            $damages = $data->latest()->get();
            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.damage_report.show', compact('damages', 'from', 'to', 'shop_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.damage_report.pdf', compact('damages'));
                return $pdf->stream('damage_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }
    public function damageProductIndex()
    {
        try {
            return view('backend.common.reports.damage_product_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function damageProductReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $product_id = $request->product_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
            } else {
                $adminId = Auth::user()->user_id;
            }

            $data = DamageProductDetails::whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            if ($product_id) {
                $data->where('product_id', $product_id);
            }


            $damageProducts = $data->latest()->get();

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.damage_product_report.show', compact('damageProducts', 'from', 'to', 'product_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.damage_product_report.pdf', compact('damageProducts'));
                return $pdf->stream('damage_product_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }




    public function expenseReportIndex()
    {
        try {
            return view('backend.common.reports.expense_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }
    public function expenseReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $shop_id = $request->shop_id;
            $expense_head_id = $request->expense_head_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
                $data = Expense::with('user', 'shop', 'expensehead')->whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            } else {
                $adminId = Auth::user()->user_id;
                $data = Expense::with('user', 'shop', 'expensehead')->whereadmin_id($adminId)->whereshop_id(Auth::user()->shop_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            }

            if ($shop_id) {
                $data->where('shop_id', $shop_id);
            }

            if ($expense_head_id) {
                $data->where('expense_head_id', $expense_head_id);
            }
            $expenses = $data->latest()->get();

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.expense_report.show', compact('expenses', 'from', 'to', 'shop_id', 'expense_head_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.expense_report.pdf', compact('expenses'));
                return $pdf->stream('expense_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function lossProfitReportIndex()
    {
        try {
            return view('backend.common.reports.loss_profit_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }


    public function lossProfitReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $shop_id = $request->shop_id;
            $customer_id = $request->customer_id;
            $previewtype = $request->previewtype;

            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
                $data = Sale::with('shop', 'customer')->whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            } else {
                $adminId = Auth::user()->user_id;
                $data = Sale::with('shop', 'customer')->whereadmin_id($adminId)->whereshop_id(Auth::user()->shop_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"));
            }

            if ($shop_id) {
                $data->where('shop_id', $shop_id);
            }

            if ($customer_id) {
                $data->where('customer_id', $customer_id);
            }
            $sales = $data->latest()->get();

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.loss_profit_report.show', compact('sales', 'from', 'to', 'shop_id', 'customer_id', 'previewtype'));
            } else {
                $pdf = PDF::loadView('backend.common.reports.loss_profit_report.pdf', compact('sales'));
                return $pdf->stream('loss_profit_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }


    public function productLossProfitReportIndex()
    {
        try {
            return view('backend.common.reports.product_loss_profit_report.index');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function productLossProfitReportShow(Request $request)
    {
        try {
            $User = $this->User;
            $from = date('Y-m-d', strtotime($request->start_date));
            $to = date('Y-m-d', strtotime($request->end_date));
            $product_id = $request->product_id;
            $previewtype = $request->previewtype;
            if ($User->user_type == 'Admin') {
                $adminId = Auth::id();
            } else {
                $adminId = Auth::user()->user_id;
            }
            if ($product_id) {
                $saleProducts = SaleDetails::whereadmin_id($adminId)->where('product_id', $product_id)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"))->latest()->get();
            } else {
                $saleProducts = SaleDetails::whereadmin_id($adminId)->whereBetween('created_at', array($from . " 00:00:00", $to . " 23:59:59"))->latest()->get();
            }

            if ($previewtype == 'htmlview') {
                return view('backend.common.reports.product_loss_profit_report.show', compact(
                    'saleProducts',
                    'from',
                    'to',
                    'product_id',
                    'previewtype'
                ));
            } else {
                $pdf = PDF::loadView('backend.common.reports.product_loss_profit_report.pdf', compact('saleProducts'));
                return $pdf->stream('product_loss_profit_report_' . now() . '.pdf');
            }
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }
}
