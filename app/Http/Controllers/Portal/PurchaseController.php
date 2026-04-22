<?php

namespace App\Http\Controllers\Portal;
use PDF;
use Exception;

use App\Models\User;
use App\Models\Color;
use App\Helpers\Helper;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\SupplierDue;
use App\Service\SizeService;
use Illuminate\Http\Request;
use App\Service\ColorService;
use App\Helpers\ErrorTryCatch;
use App\Models\PurchaseDetails;
use App\Models\ShopCurrentStock;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use App\Models\WarehouseCurrentStock;
use App\Notifications\Usernotification;
use Haruncpi\LaravelIdGenerator\IdGenerator;

class PurchaseController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:purchase-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:purchase-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:purchase-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            $User = $this->User;
              $data = Purchase::with('user', 'supplier')->latest();

            if ($request->ajax()) {
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '<a href=' . route(request()->segment(1) . '.purchase.show', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:30px; padding: 5px"><i class="fa fa-eye"></i></a>';
                        $btn .= '<a href=' . route(request()->segment(1) . '.purchasePdf', (encrypt($data->id))) . ' class="btn btn-info btn-sm waves-effect" style="width:30px; padding: 5px;  margin-left:2px"><i class="fas fa-file-pdf"></i></a>';
                        $btn .= '<a href=' . route(request()->segment(1) . '.purchaseChalan', (encrypt($data->id))) . ' class="btn btn-primary btn-sm waves-effect" style="width:30px; padding: 5px;  margin-left:2px"><i class="fa fa-receipt"></i></a>';
                        $btn .= '<a href=' . route(request()->segment(1) . '.purchase.edit', (encrypt($data->id))) . ' class="btn btn-warning btn-sm waves-effect" style="width:30px; padding: 5px;  margin-left:2px"><i class="fa fa-edit"></i></a>';
                        return $btn;
                    })


                    ->rawColumns(['action'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.purchase.index'), 'name' => "Purchase"],
                ['name' => 'List'],
            ];
            return view('backend.common.purchases.index', compact('breadcrumbs'));
        } catch (Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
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
            ['link' => route(request()->segment(1) . '.purchase.index'), 'name' => "Purchase"],
            ['name' => 'Create'],
        ];
        return view('backend.common.purchases.create', compact('breadcrumbs'));
    }



    public function store(Request $request)
    {



        $this->validate(
            $request,
            [
                'warehouse_id' => 'required',
                'supplier_id' => 'required|min:1|max:198',
                'payment_method' => 'required|min:1|max:300',
                'paid' => 'max:99999999',
                'total_amount' => 'required|numeric|between:1,99999999999999',
                'product_id.*' => 'required',
                'size_id.*' => 'required',
                'color_id.*' => 'required',
                'product_quantity.*' => 'required',
                'product_price.*' => 'required|numeric|between:1,99999999999999',
                'product_total_price' => 'required',

            ],

            [

                'warehouse_id.required' => "The Shop name field is required",
                'supplier_id.required' => "The Supplier name field is required",
                'payment_method.required' => "The Payment Method name field is required",
                'paid.max' => "The Purchase name Maximum Length 190",
                'total_amount.required' => "The Total amount name field is required",
                'total_amount.min' => "The Total amount Minimum Length 1",
                'total_amount.max' => "The Total amount Maximum Length 99999999",
                'product_id.required' => "The  Product name field is required",
                'product_price.required' => "The  Product Price name field is required",
                'product_price.min' => "The Product Price Minimum Length 1",
                'product_price.max' => "The Product Price  Maximum Length 99999999",
                'product_quantity.required' => "The Product  Quantity name field is required",
                'product_total_price.required' => "The Product  Quantity name field is required",
            ]
        );

        try {
            DB::beginTransaction();
            $purchase = new Purchase();

            $purchase->invoice_no = IdGenerator::generate(['table' => 'purchases', 'field' => 'invoice_no', 'length' => 8, 'prefix' => "PUR", 'reset_on_prefix_change' => true]);
            $warehouse = $request->warehouse_id;
            $supplier = $request->supplier_id;
            $date = date('Y-m-d');
            $purchase->warehouse_id = $warehouse;
            $purchase->supplier_id = $supplier;
            $purchase->date = $request->date ?: $date;
            $purchase->total_vat = $request->total_vat;
            $purchase->total_quantity = $request->total_quantity ?: 0;
            $purchase->extra_discount_percent = $request->extra_discount_percent ?: 0;
            $purchase->total_discount = $request->total_discount ?: 0;
            $purchase->sub_total = ($request->total_amount) - (($purchase->total_vat) + ($request->total_discount));
            $purchase->payment_method = $request->payment_method;
            $purchase->paid = $request->paid ?: 0;
            $purchase->due = ($request->total_amount) - ($purchase->paid);
            $purchase->grand_total = $request->total_amount;
            $purchase->note = $request->note;
            $purchase->user_id = $this->User->id;
            $purchase->created_user_id = $this->User->id;
            $purchase->updated_user_id = $this->User->id;
            $purchase->save();
            if ($purchase) {
                $purchaseProducts = $request->product_id;

                for ($i = 0; $i < count($purchaseProducts); $i++) {
                    $productId = $request->product_id[$i];
                    $price = $request->product_price[$i];
                    $name = $request->product_name[$i];
                    $qty = $request->product_quantity[$i];
                    $total = $request->product_total_price[$i];
                    $productVat = $request->product_vat[$i];
                    $productVatAmount = $request->product_vat_amount[$i];
                    $productColor = $request->color_id[$i];
                    $productSize = $request->size_id[$i];

                    $product = Product::find($productId);
                    $purchaseDetail = new PurchaseDetails();
                    $purchaseDetail->warehouse_id = $warehouse;
                    $purchaseDetail->purchase_id = $purchase->id;
                    $purchaseDetail->product_id = $productId;
                    $purchaseDetail->product_name = $name;
                    $purchaseDetail->qty =  $qty;
                    $purchaseDetail->average_purchase_price = $product->average_price;
                    $purchaseDetail->purchase_price = $price;
                    $purchaseDetail->vat_percent = $productVat;
                    $purchaseDetail->vat_amount = $productVatAmount;
                    $purchaseDetail->total_price = $total;
                    $purchaseDetail->size_id = $productColor;
                    $purchaseDetail->color_id = $productSize;
                    $purchaseDetail->save();
                    $checkShop = WarehouseCurrentStock::whereproduct_id($productId)->wherewarehouse_id($warehouse)->wheresize_id($productColor)->wherecolor_id($productSize)->first();
                    if ($checkShop) {
                        $checkShop->increment('stock_qty', $qty);
                        $checkShop->product_name = $product->product_name.' '.ColorService::getColorName($productColor).' Size '.SizeService::getSizeName($productSize);
                        $checkShop->sku = $product->sku;
                        $checkShop->barcode = $product->barcode;
                        $checkShop->last_purchase_price = $product->purchase_price;
                        $checkShop->last_sale_price = $product->sale_price;
                        $checkShop->last_purchase_discount = $product->discount;
                        $checkShop->discount = $product->discount;
                        $checkShop->last_purchase_vat = $product->vat;
                         $checkShop->size_id = $productColor;
                        $checkShop->color_id = $productSize;
                        $checkShop->save();
                    } else {
                        $checkShop = new WarehouseCurrentStock();
                        $checkShop->user_id =  $this->User->id;
                        $checkShop->warehouse_id = $warehouse;
                        $checkShop->product_id = $productId;
                        $checkShop->product_name =  $product->product_name.' Color '.ColorService::getColorName($productColor).' Size '.SizeService::getSizeName($productSize);
                        $checkShop->sku = $product->sku;
                        $checkShop->barcode = $product->barcode;
                        $checkShop->stock_qty = $qty;
                        $checkShop->last_purchase_price = $product->purchase_price;
                        $checkShop->last_sale_price = $product->sale_price;
                        $checkShop->last_purchase_discount = $product->discount;
                        $checkShop->discount = $product->discount;
                        $checkShop->last_purchase_vat = $product->vat;
                        $checkShop->size_id = $productColor;
                        $checkShop->color_id = $productSize;
                        $checkShop->save();
                    }
                    $average_purchase_price = 0;
                    $average_purchase_price = Helper::getAveragePrice($productId, $price, $qty, $warehouse);
                    $product->average_price = $average_purchase_price;
                    $product->save();
                }

                $supplierDue = new SupplierDue();
                $supplierDue->supplier_id =  $supplier;
                $supplierDue->purchase_id =  $purchase->id;
                $supplierDue->payment_method =  $request->payment_method;
                $supplierDue->phone_number = $request->phone_number;
                $supplierDue->transaction_number = $request->transaction_number;
                $supplierDue->bank_name = $request->bank_name;
                $supplierDue->bank_account_number = $request->bank_account_number;
                $supplierDue->paid = $request->paid ?: 0;
                $supplierDue->due = $purchase->sub_total;
                $supplierDue->note = 'Purchase Invoice';

                $supplierDue->invoice_no = IdGenerator::generate(['table' => 'supplier_dues', 'field' => 'invoice_no', 'length' => 8, 'prefix' =>"PUR", 'reset_on_prefix_change' => true]);
                $supplierDue->created_user_id = $this->User->id;
                $supplierDue->updated_user_id = $this->User->id;
                $supplierDue->save();
                if($supplierDue){
                $supplier=User::find($supplier);
                $supplier->total_due += $supplierDue->due;
                $supplier->total_paid += $supplierDue->paid;
                $supplier->total_balance += $supplierDue->due-$supplierDue->paid;
                $supplier->save();
                }
            }

            DB::commit();
            if ($request->has('purchase')) {
                Toastr::success("Purchase Created Successfully  Done. Add  Another Purchase", "Success");
                return redirect()->back();
            } else {
                Toastr::success("Purchase Created Successfully", "Success");
                return redirect()->route(request()->segment(1) . '.purchase.index');
            }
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
           $purchase = Purchase::with('warehouse', 'user', 'supplier', 'purchasedetails.product')->findOrFail(decrypt($id));
            return view('backend.common.purchases.show', compact('purchase'));
        } catch (Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

    public function edit($id)
    {


        try {
            $User = $this->User;
            $data = Purchase::with('warehouse_current_stock', 'user', 'purchasedetails.product')->findOrFail(decrypt($id));
            $paymentInfo = SupplierDue::wherepurchase_id($data->id)->first();
             if (empty($paymentInfo)) {
                $paymentInfo = [];
                }

            return view('backend.common.purchases.edit', compact('paymentInfo'))->with('purchase', $data);
        } catch (Exception $e) {
            DB::rollBack();
           Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


   public function update(Request $request, $id)
{
    $this->validate(
        $request,
        [
           
            'payment_method' => 'required|min:1|max:300',
            'paid' => 'max:99999999',
            'total_amount' => 'required|numeric|between:1,99999999999999',
            'product_id.*' => 'required',
            'size_id.*' => 'required',
            'color_id.*' => 'required',
            'product_quantity.*' => 'required',
            'product_price.*' => 'required|numeric|between:1,99999999999999',
            'product_total_price' => 'required',
        ]
    );

    try {
        DB::beginTransaction();
        $purchase = Purchase::findOrFail($id);
        $warehouse = $purchase->warehouse_id;
        $supplier = $purchase->supplier_id;
        $purchase->date = $request->date ?: now();
        $purchase->total_vat = $request->total_vat;
        $purchase->total_quantity = $request->total_quantity ?: 0;
        $purchase->extra_discount_percent = $request->extra_discount_percent ?: 0;
        $purchase->total_discount = $request->total_discount ?: 0;
        $purchase->sub_total = ($request->total_amount) - (($purchase->total_vat) + ($request->total_discount));
        $purchase->payment_method = $request->payment_method;
        $purchase->paid = $request->paid ?: 0;
        $purchase->due = ($request->total_amount) - ($purchase->paid);
        $purchase->grand_total = $request->total_amount;
        $purchase->note = $request->note;
        $purchase->updated_user_id = $this->User->id;
        $purchase->save();
        foreach ($request->product_id as $i => $productId) {
            $product = Product::find($productId);
            $price = $request->product_price[$i];
            $qty = $request->product_quantity[$i];
            $total = $request->product_total_price[$i];
            $productVat = $request->product_vat[$i];
            $productVatAmount = $request->product_vat_amount[$i];
            $productColor = $request->color_id[$i];
            $productSize = $request->size_id[$i];   
             $name=$product->product_name.' '.ColorService::getColorName($productColor).' Size '.SizeService::getSizeName($productSize);
            $checkWarehouse = WarehouseCurrentStock::whereproduct_id($productId)
                ->wherewarehouse_id($warehouse)
                ->wheresize_id($productSize)
                ->wherecolor_id($productColor)
                ->first();
            if ($checkWarehouse) {
                  if ($checkWarehouse->qty > $qty) {
                            $newQty = $checkWarehouse->qty - $qty;
                            $stock = $checkWarehouse;
                            $stock->product_name = $name;
                            $stock->sku = $product->sku;
                            $stock->barcode = $product->barcode;
                            $stock->last_purchase_price = $product->purchase_price;
                            $stock->last_sale_price = $product->sale_price;
                            $stock->last_purchase_discount = $product->discount;
                            $stock->last_purchase_vat = $product->vat;
                            $stock->stock_qty -= $newQty;
                            $stock->save();
                        }
                        if ($checkWarehouse->qty < $qty) {
                            $newQty = $qty - $checkWarehouse->qty;
                            $stock = $checkWarehouse;
                            $stock->product_name =  $name;
                            $stock->sku = $product->sku;
                            $stock->barcode = $product->barcode;
                            $stock->last_purchase_price = $product->purchase_price;
                            $stock->last_sale_price = $product->sale_price;
                            $stock->last_purchase_discount = $product->discount;
                            $stock->discount = $product->discount;
                            $stock->last_purchase_vat = $product->vat;
                           
                            $stock->stock_qty += $newQty;
                            $stock->save();
                        }
                    

                
            } else {
                $checkShop = new WarehouseCurrentStock();
                $checkShop->user_id =  $this->User->id;
                $checkShop->warehouse_id = $warehouse;
                $checkShop->product_id = $productId;
                $checkShop->product_name =  $product->product_name.' Color '.ColorService::getColorName($request->color_id[$i]).' Size '.SizeService::getSizeName($request->size_id[$i]);
                $checkShop->sku = $product->sku;
                $checkShop->barcode = $product->barcode;
                $checkShop->stock_qty = $request->product_quantity[$i];
                $checkShop->last_purchase_price = $product->purchase_price;
                $checkShop->last_sale_price = $product->sale_price;
                $checkShop->last_purchase_discount = $product->discount;
                $checkShop->discount = $product->discount;
                $checkShop->last_purchase_vat = $product->vat;
                $checkShop->size_id = $request->color_id[$i];
                $checkShop->color_id = $request->size_id[$i];
                $checkShop->save();
           
        }
               $purchaseCheck = PurchaseDetails::wherepurchase_id($id)->whereproduct_id($productId)->wheresize_id($productSize)
                ->wherecolor_id($productColor)->first();
                if($purchaseCheck){
                $purchaseDetail =  $purchaseCheck;
                }else{
                     $purchaseDetail = new PurchaseDetails();
                }
                 
                    $purchaseDetail->warehouse_id = $warehouse;
                    $purchaseDetail->purchase_id = $purchase->id;
                    $purchaseDetail->product_id = $productId;
                    $purchaseDetail->product_name = $name;
                    $purchaseDetail->qty =  $qty;
                    $purchaseDetail->average_purchase_price = $product->average_price;
                    $purchaseDetail->purchase_price = $price;
                    $purchaseDetail->vat_percent = $productVat;
                    $purchaseDetail->vat_amount = $productVatAmount;
                    $purchaseDetail->total_price = $total;
                    $purchaseDetail->size_id = $productColor;
                    $purchaseDetail->color_id = $productSize;
                    $purchaseDetail->save();
  }
        // Update or recreate SupplierDue
        $supplierDue = SupplierDue::where('purchase_id', $id)->first();
        if ($supplierDue) {
             $oldDue= $supplierDue->due;
                $oldPaid= $supplierDue->paid;
                $oldBalance= $oldDue-$oldPaid;
            $supplierDue->payment_method =  $request->payment_method;
            $supplierDue->phone_number = $request->phone_number;
            $supplierDue->transaction_number = $request->transaction_number;
            $supplierDue->bank_name = $request->bank_name;
            $supplierDue->bank_account_number = $request->bank_account_number;
            $supplierDue->paid = $request->paid ?: 0;
            $supplierDue->due = $purchase->sub_total;
            $supplierDue->note = 'Purchase Invoice Updated';
            $supplierDue->updated_user_id = $this->User->id;
            $supplierDue->save();
      
        }
              if($supplierDue){
                           $supplier=User::find($supplier);
                            $supplier->total_due -= $oldDue;
                            $supplier->total_paid -= $oldPaid;
                            $supplier->total_balance -=  $oldBalance;
                            $supplier->save();

                           if($supplier){
                            $supplierNewDue=User::find($supplier);
                            $supplierNewDue->total_due += $purchase->sub_total;
                            $supplierNewDue->total_paid +=$purchase->paid;
                            $supplierNewDue->total_balance += $purchase->sub_total-$purchase->paid;
                            $supplierNewDue->save();

                           }


                    }

        DB::commit();
        Toastr::success("Purchase Updated Successfully", "Success");
        return redirect()->route(request()->segment(1) . '.purchase.index');
    } catch (Exception $e) {
        DB::rollBack();
        Toastr::error($e->getMessage(), "Error");
        return back();
    }
}
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category   $purchase
     * @return \Illuminate\Http\Response
     */
    public function destroy(Purchase  $purchase)
    {
        //
    }
    public function updateStatus(Request $request)
    {
        $purchase = Purchase::findOrFail($request->id);
        $purchase->status = $request->status;
        if ($purchase->save()) {
            return 1;
        }
        return 0;
    }
    public function checkProductName($id)
    {
        if (Auth::user()->user_type == "Admin") {
            $purchase = Purchase::whereadmin_id(Auth::id())->whereproduct_name($id)->first();
        } else {
            $purchase = Purchase::whereadmin_id(Auth::user()->user_id)->whereproduct_name($id)->first();
        }
        if ($purchase) {
            return response()->json(['success' => false, 'message' => 'duplicate']);
        } else {
            return response()->json(['success' => true, 'message' => 'no duplicate']);
        }
    }
    public function checkBarcode($id)
    {
        if (Auth::user()->user_type == "Admin") {
            $purchase = Purchase::whereadmin_id(Auth::id())->wherebarcode($id)->first();
        } else {
            $purchase = Purchase::whereadmin_id(Auth::user()->user_id)->wherebarcode($id)->first();
        }
        if ($purchase) {
            return response()->json(['success' => false, 'message' => 'duplicate']);
        } else {
            return response()->json(['success' => true, 'message' => 'no duplicate']);
        }
    }

    public function purchasePdf($id)
    {

         try {
            $User = $this->User;
            if ($User->user_type == 'Superadmin') {
                $purchase = Purchase::with('warehouse', 'user', 'supplier', 'purchasedetails')->findOrFail(decrypt($id));
            } elseif ($User->user_type == 'Admin') {
                $purchase = Purchase::with('warehouse', 'user', 'supplier', 'purchasedetails')->whereadmin_id($this->User->id)->findOrFail(decrypt($id));
            } else {
                $purchase = Purchase::with('warehouse', 'user', 'supplier', 'purchasedetails')->whereadmin_id($this->User->user_id)->findOrFail(decrypt($id));
            }

            $pdf = PDF::loadView('backend.common.purchases.pdf', compact('purchase'));
            return $pdf->stream('purchase_invoice_' . now() . '.pdf');
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }
    public function purchaseChalan($id)
    {

        try {
            $User = $this->User;
            if ($User->user_type == 'Superadmin') {
                $purchase = Purchase::with('warehouse', 'user', 'supplier', 'purchasedetails')->findOrFail(decrypt($id));
            } elseif ($User->user_type == 'Admin') {
                $purchase = Purchase::with('warehouse', 'user', 'supplier', 'purchasedetails')->whereadmin_id($this->User->id)->findOrFail(decrypt($id));
            } else {
                $purchase = Purchase::with('warehouse', 'user', 'supplier', 'purchasedetails')->whereadmin_id($this->User->user_id)->findOrFail(decrypt($id));
            }

            return view('backend.common.purchases.chalan', compact('purchase'));
        } catch (\Exception $e) {
            $response = ErrorTryCatch::createResponse(false, 500, 'Internal Server Error.', null);
            Toastr::error($response['message'], "Error");
            return back();
        }
    }

}
