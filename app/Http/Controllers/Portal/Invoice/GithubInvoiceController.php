<?php

namespace App\Http\Controllers\Portal\Invoice;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Service\AuthService;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;


class GithubInvoiceController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:github-invoice-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:github-invoice-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:github-invoice-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:github-invoice-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = Invoice::with('user')->where('invoice_for', 'Github');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('invoice_number', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'invoice_number', 'due_date', 'total_amount',  'status')->latest()->paginate($limit);
            }

            return view('backend.common.invoices.github.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.invoices.github.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            // Invoice Info
            'invoice_no'            => 'required|string|max:100|unique:invoices,invoice_number',
            'invoice_date'          => 'required|date',
            'due_date'              => 'nullable|date|after_or_equal:invoice_date',
            'terms'                 => 'nullable|string|max:100',
            'currency'              => 'required|string|in:USD,BDT,EUR,GBP',

            // Bill To
            'bill_to_name'          => 'required|string|max:255',
            'bill_to_address'       => 'nullable|string|max:255',
            'bill_to_city'          => 'nullable|string|max:100',
            'bill_to_state'         => 'nullable|string|max:100',
            'bill_to_zip'           => 'nullable|string|max:20',
            'bill_to_country'       => 'nullable|string|max:100',
            'bill_to_vat_id'        => 'nullable|string|max:100',

            // Line Items
            'items'                         => 'required|array|min:1',
            'items.*.quantity'              => 'required|numeric|min:0',
            'items.*.description'           => 'required|string|max:255',
            'items.*.period'                => 'nullable|string|max:100',
            'items.*.rate'                  => 'required|numeric|min:0',
            'items.*.amount'                => 'required|numeric',

            // Totals
            'subtotal'              => 'required|numeric',
            'tax'                   => 'nullable|numeric|min:0',
            'invoice_total'         => 'required|numeric',

            // Applied Transactions
            'applied_transactions'                      => 'nullable|array',
            'applied_transactions.*.transaction_id'     => 'nullable|string|max:100',
            'applied_transactions.*.transaction_date'   => 'nullable|date',
            'applied_transactions.*.amount'             => 'nullable|numeric',

            // Balance & Notes
            'balance_due'           => 'required|numeric',
            'notes'                 => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();
            $invoiceDetails = [
                // Bill To
                'bill_to' => [
                    'name'      => $request->bill_to_name,
                    'address'   => $request->bill_to_address,
                    'city'      => $request->bill_to_city,
                    'state'     => $request->bill_to_state,
                    'zip'       => $request->bill_to_zip,
                    'country'   => $request->bill_to_country,
                    'vat_id'    => $request->bill_to_vat_id,
                ],

                // Line Items
                'items' => collect($request->items)->map(fn($item) => [
                    'quantity'      => (float) $item['quantity'],
                    'description'   => $item['description'],
                    'period'        => $item['period'] ?? null,
                    'rate'          => (float) $item['rate'],
                    'amount'        => (float) $item['amount'],
                ])->toArray(),

                // Totals
                'subtotal'      => (float) $request->subtotal,
                'tax'           => (float) ($request->tax ?? 0),
                'invoice_total' => (float) $request->invoice_total,

                // Applied Transactions
                'applied_transactions' => collect($request->applied_transactions ?? [])->map(fn($txn) => [
                    'transaction_id'    => $txn['transaction_id'] ?? null,
                    'transaction_date'  => $txn['transaction_date'] ?? null,
                    'amount'            => (float) ($txn['amount'] ?? 0),
                ])->toArray(),

                'balance_due'   => (float) $request->balance_due,
                'notes'         => $request->notes,
            ];

            $invoice = new Invoice();
            $invoice->invoice_for       = 'Github';
            $invoice->invoice_number    = $request->invoice_no;
            $invoice->invoice_date      = $request->invoice_date;
            $invoice->due_date          = $request->due_date;
            $invoice->terms             = $request->terms ?? 'Due Upon Receipt';
            $invoice->currency          = $request->currency ?? 'USD';
            $invoice->total_amount      = $request->balance_due ?? 0;
            $invoice->invoice_details   = json_encode($invoiceDetails);
            $invoice->created_user_id   = Auth::id();
            $invoice->updated_user_id   = Auth::id();
            $invoice->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'GitHub Invoice created successfully.',
                'data'    => $invoice,
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }



    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Invoice::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.invoices.github.edit');
    }

    public function show(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Invoice::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.invoices.github.show');
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            // Invoice Info
            'invoice_no'            => 'required|string|max:100|unique:invoices,invoice_number,' . $id,
            'invoice_date'          => 'required|date',
            'due_date'              => 'nullable|date|after_or_equal:invoice_date',
            'terms'                 => 'nullable|string|max:100',
            'currency'              => 'required|string|in:USD,BDT,EUR,GBP',

            // Bill To
            'bill_to_name'          => 'required|string|max:255',
            'bill_to_address'       => 'nullable|string|max:255',
            'bill_to_city'          => 'nullable|string|max:100',
            'bill_to_state'         => 'nullable|string|max:100',
            'bill_to_zip'           => 'nullable|string|max:20',
            'bill_to_country'       => 'nullable|string|max:100',
            'bill_to_vat_id'        => 'nullable|string|max:100',

            // Line Items
            'items'                         => 'required|array|min:1',
            'items.*.quantity'              => 'required|numeric|min:0',
            'items.*.description'           => 'required|string|max:255',
            'items.*.period'                => 'nullable|string|max:100',
            'items.*.rate'                  => 'required|numeric|min:0',
            'items.*.amount'                => 'required|numeric',

            // Totals
            'subtotal'              => 'required|numeric',
            'tax'                   => 'nullable|numeric|min:0',
            'invoice_total'         => 'required|numeric',

            // Applied Transactions
            'applied_transactions'                      => 'nullable|array',
            'applied_transactions.*.transaction_id'     => 'nullable|string|max:100',
            'applied_transactions.*.transaction_date'   => 'nullable|date',
            'applied_transactions.*.amount'             => 'nullable|numeric',

            // Balance & Notes
            'balance_due'           => 'required|numeric',
            'notes'                 => 'nullable|string|max:1000',
        ]);


        $invoiceDetails = [
            // Bill To
            'bill_to' => [
                'name'      => $request->bill_to_name,
                'address'   => $request->bill_to_address,
                'city'      => $request->bill_to_city,
                'state'     => $request->bill_to_state,
                'zip'       => $request->bill_to_zip,
                'country'   => $request->bill_to_country,
                'vat_id'    => $request->bill_to_vat_id,
            ],

            // Line Items
            'items' => collect($request->items)->map(fn($item) => [
                'quantity'      => (float) $item['quantity'],
                'description'   => $item['description'],
                'period'        => $item['period'] ?? null,
                'rate'          => (float) $item['rate'],
                'amount'        => (float) $item['amount'],
            ])->toArray(),

            // Totals
            'subtotal'      => (float) $request->subtotal,
            'tax'           => (float) ($request->tax ?? 0),
            'invoice_total' => (float) $request->invoice_total,

            // Applied Transactions
            'applied_transactions' => collect($request->applied_transactions ?? [])->map(fn($txn) => [
                'transaction_id'    => $txn['transaction_id'] ?? null,
                'transaction_date'  => $txn['transaction_date'] ?? null,
                'amount'            => (float) ($txn['amount'] ?? 0),
            ])->toArray(),

            'balance_due'   => (float) $request->balance_due,
            'notes'         => $request->notes,
        ];




        try {
            DB::beginTransaction();
            $invoice = Invoice::findOrFail($id);


            $invoice->invoice_for       = 'Github';
            $invoice->invoice_number    = $request->invoice_no;
            $invoice->invoice_date      = $request->invoice_date;
            $invoice->due_date          = $request->due_date;
            $invoice->terms             = $request->terms ?? 'Due Upon Receipt';
            $invoice->currency          = $request->currency ?? 'USD';
            $invoice->total_amount      = $request->balance_due ?? 0;
            $invoice->invoice_details   = json_encode($invoiceDetails);
            $invoice->created_user_id   = Auth::id();
            $invoice->updated_user_id   = Auth::id();
            $invoice->save();

            $invoice->updated_user_id = Auth::id();
            $invoice->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'GitHub Invoice updated successfully.',
                'data'    => $invoice,
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
