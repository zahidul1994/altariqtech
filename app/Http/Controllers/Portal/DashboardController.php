<?php
namespace App\Http\Controllers\Portal;
use App\Http\Controllers\Controller;
use App\Models\FcmToken;
use App\Models\Order;
use App\Models\User;
use App\Service\FirebaseService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Dashboard"],
            ['name' => 'Dashboard'],
        ];

        $isCustomer = Auth::user()->user_type == 'Customer';
        $orderQuery = $isCustomer ? Order::whereCustomerId(Auth::user()->id) : new Order;

        // Today's orders
        $toadyOrders = $isCustomer
            ? Order::whereDate('created_at', Carbon::today())->whereCustomerId(Auth::user()->id)->get()
            : Order::whereDate('created_at', Carbon::today())->get();

        // All orders (daily line chart)
        $allOrders = ($isCustomer ? Order::whereCustomerId(Auth::user()->id) : Order::query())
            ->groupBy('created_at')
            ->selectRaw('created_at, count(id) as total_quantity, sum(grand_total) as grand_total')
            ->get()
            ->map(fn($o) => [
                'date'     => $o->created_at,
                'quantity' => $o->total_quantity,
                'amount'   => $o->grand_total,
            ])->values();

        // Monthly revenue – last 12 months (bar chart)
        $monthlyRevenue = collect();
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $q = $isCustomer ? Order::whereCustomerId(Auth::user()->id) : Order::query();
            $total = $q->whereYear('created_at', $month->year)
                       ->whereMonth('created_at', $month->month)
                       ->sum('grand_total');
            $monthlyRevenue->push([
                'month'   => $month->format('M Y'),
                'revenue' => round($total, 2),
            ]);
        }

        // Order status breakdown (doughnut chart)
        $orderStatusData = ($isCustomer ? Order::whereCustomerId(Auth::user()->id) : Order::query())
            ->selectRaw('payment_status, count(*) as count')
            ->groupBy('payment_status')
            ->pluck('count', 'payment_status');

        // Weekly orders – last 7 days (bar chart)
        $weeklyOrders = collect();
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $q = $isCustomer ? Order::whereCustomerId(Auth::user()->id) : Order::query();
            $cnt = $q->whereDate('created_at', $day->toDateString())->count();
            $weeklyOrders->push(['day' => $day->format('D, d M'), 'count' => $cnt]);
        }

        // New users per month – last 6 months (line chart)
        $monthlyUsers = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $cnt = User::whereYear('created_at', $month->year)
                       ->whereMonth('created_at', $month->month)
                       ->count();
            $monthlyUsers->push(['month' => $month->format('M Y'), 'count' => $cnt]);
        }

        // Payment method breakdown (pie chart)
        $paymentMethods = ($isCustomer ? Order::whereCustomerId(Auth::user()->id) : Order::query())
            ->selectRaw('payment_method, count(*) as count')
            ->groupBy('payment_method')
            ->pluck('count', 'payment_method');

        // Top 5 customers by revenue
        $topCustomers = Order::with('customer')
            ->selectRaw('customer_id, sum(grand_total) as total_revenue, count(*) as order_count')
            ->groupBy('customer_id')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        // Summary stats
        $totalRevenue  = Order::sum('grand_total');
        $totalOrders   = Order::count();
        $totalCustomers = User::where('user_type', 'Customer')->count();
        $pendingOrders = Order::where('payment_status', 'Pending')->count();

        return view('backend.superadmin.dashboard', compact(
            'breadcrumbs', 'toadyOrders', 'allOrders',
            'monthlyRevenue', 'orderStatusData', 'weeklyOrders',
            'monthlyUsers', 'paymentMethods', 'topCustomers',
            'totalRevenue', 'totalOrders', 'totalCustomers', 'pendingOrders'
        ));
    }



    
    public function orderAlertMessage($id)
    {

        if ($id) {
            $checkOrders = Order::find($id);
            if ($checkOrders->delivery_status == 'Pending') {
                $authInfo = User::whereNotNull('admin_id')->whereStatus(1)->get();
                if ($authInfo) {
                    foreach ($authInfo as $info) {
                        foreach ($info->getPermissionsViaRoles() as $in) {
                            if ($in->name === 'accessory-order-list') {
                                foreach (FcmToken::whereUserId($info->id)->get() as $token) {
                                    $title = 'New Order Alert';
                                    $body = ' You have a new accessory order with amount ' . $checkOrders->grand_total . ' BDT.';
                                    $link = url('/portal/accessory-order');
                                    FirebaseService::sendMessageNewOrder($token->fcm_token, $title, $body, $link);
                                }
                            }
                        }
                    }
                }
            }
            return response()->json(['status' => 'success', 'message' => 'Order Alert Received']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'No Order Alert Received']);
        }
    }
}
