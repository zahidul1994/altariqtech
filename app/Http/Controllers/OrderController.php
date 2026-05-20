<?php

namespace App\Http\Controllers;
use App\Models\FcmToken;
use App\Models\Order;
use App\Models\Profile;
use App\Models\Service;
use App\Models\User;
use App\Service\FirebaseService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Haruncpi\LaravelIdGenerator\IdGenerator;
class OrderController extends Controller
{
   
    public function store(Request $request)
    {
    
        $validator = Validator::make($request->all(), [
            'service_id'   => 'required|exists:services,id',
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:30',
            'email'        => 'nullable|email|max:255',
            'budget'       => 'nullable|numeric|digits_between:1,15',
            'location'     => 'nullable|string|max:255',
            'message'      => 'required|string|max:3000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();
            $authUserId = Auth::check();
            if($authUserId){
                $customer = Auth::user();
            }else{
                $customer = User::firstOrCreate(
                    ['phone' => $request->phone],
                    ['name' => $request->name, 'email' => $request->email ?: 'noemail_' . time() . '@example.com', 'password' => bcrypt('password'),'user_type' => 'Customer','username' => 'customer_' . time() . rand(1000, 9999), 'country_code' => '971','id_number' => 'customer_' . time() . rand(1000, 9999),'address' => $request->location]
                );
              $profile=  new Profile();
                $profile->user_id = $customer->id;
                $profile->gender = 'Male';
                $profile->save();
               $customer->assignRole('Customer');
        
            }
            Auth::login($customer);

           $order= Order::create([
                'date'          => date('Y-m-d'),
                'invoice_no'          => IdGenerator::generate(['table' => 'orders', 'field' => 'invoice_no', 'length' => 10, 'prefix' => 'INV-']),
                'customer_id'          => Auth::id(),
                'service_id'       => $request->service_id,
                'customer_name'       => $request->name,
                'customer_phone'      => $request->phone,
                'customer_email'      => $request->email,
                'grand_total'              => $request->budget,
                'payment_details'          => json_encode([
                    'transaction_id' => '123456789',
                    'bank_name' => 'No Bank',
                ]),
                'working_address' => json_encode([
                    'working_address' => $request->location,
                    'city' => 'Dubai',
                ]),
                'note' => $request->message,
                'status'      => 0,
                'seen'    => false,
            ]);
            $service= Service::find($request->service_id);
            $service->increment('total_orders');

            DB::commit();
        $this->orderAlertMessage($order->id);
           return redirect()->back()->with('success', 'Your order has been placed successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('OrderController@store: ' . $e->getMessage());

            return redirect()->back()->with('error', 'An error occurred while placing your order. Please try again later.');
        }
    }


 public function orderAlertMessage($id)
    {

       
            $checkOrders = Order::find($id);

                $authInfo = User::whereNotNull('is_notify')->whereStatus(1)->get();
                if ($authInfo) {
                    foreach ($authInfo as $info) {
                        foreach ($info->getPermissionsViaRoles() as $in) {
                            if ($in->name === 'order-list') {
                                foreach (FcmToken::whereUserId($info->id)->get() as $token) {
                                    $title = 'New Order Alert';
                                    $body = ' You have a new order with amount ' . $checkOrders->grand_total . ' RS.';
                                    $link = url('/portal/order');
                                    FirebaseService::sendMessageNewOrder($token->fcm_token, $title, $body, $link);
                                }
                            }
                        }
                    }
                }
            
          
    }

}
