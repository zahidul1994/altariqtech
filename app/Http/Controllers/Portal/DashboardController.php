<?php
namespace App\Http\Controllers\Portal;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use App\Models\FcmToken;
use Illuminate\Http\Request;
use App\Service\FirebaseService;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {

        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Dashboard"],
            ['name' => 'Dashboard'],
        ];
        $toadyOrders = User::whereDate('created_at', Carbon::today())->get();
        $toadyDelayOrders = User::whereDate('created_at', Carbon::today())->get(['name', 'phone', 'created_at', 'email', 'username', 'id_number']);

        $allOrders = User::groupBy('created_at')
            ->selectRaw('created_at, count(id) as total_quantity')
            ->get()
            ->map(function ($orders) {
                return [
                    'date' => $orders->created_at,
                    'quantity' => $orders->total_quantity,
                    'amount' => 0,

                ];
            })
            ->values();

        return view('backend.superadmin.dashboard', compact('breadcrumbs', 'toadyOrders', 'allOrders', 'toadyDelayOrders'));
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
